<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\User;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function project(array $changes = []): array
    {
        return array_merge([
            'title' => 'Proyecto nuevo', 'slug' => 'proyecto-nuevo', 'category' => 'Web', 'illustration' => 'website',
            'published' => true, 'summary' => 'Resumen', 'problem' => 'Problema', 'role' => 'Todo', 'url' => '', 'url_note' => '',
            'technologies' => ['Vue 3'], 'screenshots' => [],
            'sections' => [['El reto', 'Texto', []], ['Qué incluye', 'Lista', [['Punto', 'Detalle']]]],
        ], $changes);
    }

    #[DataProvider('privateRoutes')]
    public function test_the_panel_api_requires_a_session(string $method, string $path): void
    {
        $this->seed(PortfolioSeeder::class);
        $message = ContactMessage::create(['name' => 'Ana', 'email' => 'ana@example.test', 'message' => 'Hola']);

        $this->json($method, '/admin/api/'.str_replace('{message}', $message->id, $path))->assertUnauthorized();

        $this->assertDatabaseCount('projects', 3);
        $this->assertDatabaseCount('contact_messages', 1);
    }

    public static function privateRoutes(): array
    {
        return [
            ['GET', 'projects'], ['POST', 'projects'], ['PUT', 'projects/web-corporativa'], ['DELETE', 'projects/web-corporativa'],
            ['PUT', 'project-order'], ['POST', 'images'], ['GET', 'home'], ['PUT', 'home'], ['POST', 'cv'], ['GET', 'messages'], ['DELETE', 'messages/{message}'], ['DELETE', 'session'],
        ];
    }

    public function test_login_and_logout(): void
    {
        $user = User::factory()->create(['password' => 'una-clave-de-prueba']);

        $this->get('/admin')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->postJson('/admin/api/session', ['email' => $user->email, 'password' => 'incorrecta'])->assertUnprocessable();
        $this->assertGuest();

        $this->postJson('/admin/api/session', ['email' => $user->email, 'password' => 'una-clave-de-prueba'])->assertOk();
        $this->assertAuthenticatedAs($user);

        $this->deleteJson('/admin/api/session')->assertOk();
        $this->assertGuest();
    }

    public function test_login_attempts_are_limited(): void
    {
        foreach (range(1, 5) as $attempt) {
            $this->postJson('/admin/api/session', ['email' => 'a@example.test', 'password' => 'x'])->assertUnprocessable();
        }

        $this->postJson('/admin/api/session', ['email' => 'a@example.test', 'password' => 'x'])->assertTooManyRequests();
    }

    public function test_the_command_creates_the_user_and_rejects_short_passwords(): void
    {
        $first = 'Contraseña (mínimo 12 caracteres; no se ve al escribir)';

        $this->artisan('admin:user', ['email' => 'a@example.test'])
            ->expectsQuestion($first, 'corta')->expectsQuestion('Repite la contraseña', 'corta')->assertFailed();
        $this->assertDatabaseCount('users', 0);

        $this->artisan('admin:user', ['email' => 'a@example.test'])
            ->expectsQuestion($first, 'una-clave-de-prueba')->expectsQuestion('Repite la contraseña', 'una-clave-de-prueba')->assertSuccessful();
        $this->assertTrue(auth()->validate(['email' => 'a@example.test', 'password' => 'una-clave-de-prueba']));
    }

    public function test_projects_can_be_created_edited_hidden_and_deleted(): void
    {
        $this->actingAs(User::factory()->create());

        $this->postJson('/admin/api/projects', $this->project())->assertCreated();
        $this->getJson('/api/projects/proyecto-nuevo')->assertOk()
            ->assertJsonPath('project.sections', [['El reto', 'Texto'], ['Qué incluye', 'Lista', [['Punto', 'Detalle']]]])
            ->assertJsonMissingPath('project.published');

        $this->postJson('/admin/api/projects', $this->project())->assertJsonValidationErrors('slug');
        $this->postJson('/admin/api/projects', $this->project([
            'slug' => 'Con Espacios', 'url' => 'javascript:alert(1)', 'screenshots' => [['name' => 'x', 'alt' => 'x', 'src' => 'https://example.test/x.png']],
        ]))->assertJsonValidationErrors(['slug', 'url', 'screenshots.0.src']);

        $this->putJson('/admin/api/projects/proyecto-nuevo', $this->project(['title' => 'Otro título', 'published' => false]))->assertOk();
        $this->getJson('/api/projects')->assertJsonCount(0);
        $this->getJson('/api/projects/proyecto-nuevo')->assertNotFound();
        $this->getJson('/admin/api/projects')->assertJsonPath('0.title', 'Otro título')->assertJsonPath('0.published', false);

        $this->deleteJson('/admin/api/projects/proyecto-nuevo')->assertOk();
        $this->assertDatabaseCount('projects', 0);
    }

    public function test_seeded_projects_survive_an_unchanged_save(): void
    {
        $this->seed(PortfolioSeeder::class);
        $this->actingAs(User::factory()->create());

        foreach ($this->getJson('/admin/api/projects')->json() as $project) {
            $this->putJson('/admin/api/projects/'.$project['slug'], $project)->assertOk();
            $this->getJson('/admin/api/projects')->assertJsonFragment(['slug' => $project['slug'], 'sections' => $project['sections'], 'screenshots' => $project['screenshots']]);
        }
    }

    public function test_projects_can_be_reordered(): void
    {
        $this->seed(PortfolioSeeder::class);
        $this->actingAs(User::factory()->create());
        $slugs = ['plataforma-kit-digital', 'residencia-educativa', 'web-corporativa'];

        $this->putJson('/admin/api/project-order', ['slugs' => $slugs])->assertOk();
        $this->assertSame($slugs, Project::orderBy('position')->pluck('slug')->all());

        $this->putJson('/admin/api/project-order', ['slugs' => ['web-corporativa']])->assertUnprocessable();
        $this->assertSame($slugs, Project::orderBy('position')->pluck('slug')->all());
    }

    public function test_uploaded_images_are_removed_when_no_project_uses_them(): void
    {
        $disk = Storage::fake('uploads');
        $this->actingAs(User::factory()->create());

        // Un archivo real, porque los de UploadedFile::fake() deducen el tipo del nombre y no del contenido.
        $path = tempnam(sys_get_temp_dir(), 'admin');
        file_put_contents($path, '<?php echo 1;');
        $this->postJson('/admin/api/images', ['image' => new UploadedFile($path, 'foto.png', 'image/png', null, true)])->assertUnprocessable();
        unlink($path);

        $src = $this->postJson('/admin/api/images', ['image' => UploadedFile::fake()->image('foto.png')])->assertCreated()->json('src');
        $file = basename($src);
        $disk->assertExists($file);

        $shots = ['screenshots' => [['name' => 'Inicio', 'src' => $src, 'alt' => 'Portada', 'note' => '']]];
        $this->postJson('/admin/api/projects', $this->project($shots))->assertCreated();
        $this->postJson('/admin/api/projects', $this->project($shots + ['slug' => 'copia']))->assertCreated();

        $this->putJson('/admin/api/projects/proyecto-nuevo', $this->project())->assertOk();
        $disk->assertExists($file);
        $this->deleteJson('/admin/api/projects/copia')->assertOk();
        $disk->assertMissing($file);
    }

    public function test_home_texts_can_be_edited_and_are_escaped(): void
    {
        $this->actingAs(User::factory()->create());
        $home = $this->getJson('/admin/api/home')->assertOk()->json();

        // Guardar sin cambios no altera nada.
        $this->putJson('/admin/api/home', $home)->assertOk()->assertExactJson($home);

        $home['hero']['role'] = '</script><script>alert(1)</script>';
        $home['projects']['now'] = '';
        $home['skills']['items'] = [['title' => 'Uno', 'copy' => 'Texto', 'icon' => 'code', 'tags' => []]];
        $this->putJson('/admin/api/home', $home)->assertOk()->assertJsonPath('projects.now', null)->assertJsonCount(1, 'skills.items');
        $this->get('/')->assertOk()->assertDontSee('<script>alert(1)', false)->assertSee('\\u003Cscript\\u003Ealert(1)', false);

        $home['about']['title'] = '';
        $home['contact']['github'] = 'javascript:alert(1)';
        $home['contact']['cv'] = '/../.env';
        $home['skills']['items'][0]['icon'] = 'inventado';
        array_pop($home['process']['phases']);
        $this->putJson('/admin/api/home', $home)
            ->assertJsonValidationErrors(['about.title', 'contact.github', 'contact.cv', 'skills.items.0.icon', 'process.phases']);
    }

    public function test_formatted_text_only_keeps_safe_tags(): void
    {
        $this->seed(PortfolioSeeder::class);
        $this->actingAs(User::factory()->create());
        $unsafe = '<p onclick="x()">no</p>';
        $html = '<p>Hola <strong>tú</strong><script>alert(1)</script><img src="x" onerror="alert(1)"></p><ul><li><p>Uno</p></li></ul>'
            .'<p><a href="javascript:alert(1)">malo</a> <a href="https://example.com" onclick="x()">bueno</a></p>';

        $project = $this->postJson('/admin/api/projects', $this->project(['summary' => $html, 'problem' => $unsafe, 'sections' => [['Reto', $html, [['Punto', $html]]]]]))->assertCreated()->json();
        $home = $this->getJson('/admin/api/home')->json();
        data_set($home, 'about.text', $html);
        $saved = $this->putJson('/admin/api/home', $home)->assertOk()->json();

        foreach ([$project['summary'], $project['sections'][0][1], $project['sections'][0][2][0][1], $saved['about']['text']] as $clean) {
            $this->assertStringStartsWith('<p>Hola <strong>tú</strong></p><ul><li><p>Uno</p></li></ul>', $clean);
            $this->assertStringContainsString('href="https://example.com"', $clean);
            $this->assertDoesNotMatchRegularExpression('/script|onerror|onclick|<img/i', $clean);
        }

        // Sin un bloque limpio al principio se trata como texto: la web no lo interpreta como HTML.
        $this->assertSame($unsafe, $project['problem']);
    }

    public function test_replacing_the_cv_removes_the_previous_upload(): void
    {
        $disk = Storage::fake('uploads');
        $this->actingAs(User::factory()->create());
        $home = $this->getJson('/admin/api/home')->json();

        $this->postJson('/admin/api/cv', ['cv' => UploadedFile::fake()->image('cv.png')])->assertUnprocessable();

        $files = [];
        foreach (range(1, 2) as $i) {
            $home['contact']['cv'] = $this->postJson('/admin/api/cv', ['cv' => UploadedFile::fake()->create('cv.pdf', 10, 'application/pdf')])->assertCreated()->json('src');
            $files[] = basename($home['contact']['cv']);
            $this->putJson('/admin/api/home', $home)->assertOk();
        }

        $disk->assertMissing($files[0]);
        $disk->assertExists($files[1]);
    }

    public function test_messages_can_be_read_and_deleted(): void
    {
        $this->actingAs(User::factory()->create());
        $message = ContactMessage::create(['name' => 'Ana', 'email' => 'ana@example.test', 'message' => 'Hola']);

        $this->getJson('/admin/api/messages')->assertOk()->assertJsonPath('0.message', 'Hola');
        $this->deleteJson('/admin/api/messages/'.$message->id)->assertOk();
        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_the_seeder_does_not_touch_existing_projects(): void
    {
        $this->seed(PortfolioSeeder::class);
        Project::where('slug', 'web-corporativa')->update(['title' => 'Cambiado']);
        Project::where('slug', 'residencia-educativa')->delete();

        $this->seed(PortfolioSeeder::class);

        $this->assertDatabaseCount('projects', 2);
        $this->assertDatabaseHas('projects', ['title' => 'Cambiado']);
    }
}
