<template>
    <div class="loading grid justify-items-center gap-4 py-24 text-muted text-[.86rem]" role="status">
        <span class="w-9 h-9 rounded-full border-2 border-line border-t-accent animate-spin" aria-hidden="true"></span>
        <slot />
    </div>
</template>

<style scoped>
/* Aparece con un pequeño retraso para no parpadear cuando los datos llegan enseguida. */
.loading { animation: loading-in .2s .15s both; }
@keyframes loading-in { from { opacity: 0; } }
</style>
