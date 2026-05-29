<script setup lang="ts">
defineProps<{
    title: string
    description: string
    endpoint: string
    method?: string
    proxyBaseUrl: string
}>()
</script>

<template>
    <article class="pulse-ui-card">
        <div class="pulse-ui-card__meta">{{ method ?? 'GET' }}</div>
        <h3>{{ title }}</h3>
        <p>{{ description }}</p>
        <code>{{ proxyBaseUrl }}/{{ endpoint }}</code>
    </article>
</template>

<style scoped>
.pulse-ui-card {
    display: grid;
    gap: 0.75rem;
    border: 1px solid rgba(15, 23, 42, 0.12);
    border-radius: 1.25rem;
    padding: 1.25rem;
    background: linear-gradient(180deg, rgba(255,255,255,0.94), rgba(248,250,252,0.92));
    box-shadow: 0 18px 48px rgba(15, 23, 42, 0.08);
}

.pulse-ui-card__meta {
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #7c3aed;
}

h3 {
    margin: 0;
    font-size: 1.05rem;
    color: #0f172a;
}

p {
    margin: 0;
    color: #334155;
    line-height: 1.5;
}

code {
    display: inline-block;
    font-size: 0.8rem;
    padding: 0.55rem 0.7rem;
    border-radius: 0.8rem;
    color: #4c1d95;
    background: rgba(124, 58, 237, 0.08);
    overflow-wrap: anywhere;
}
</style>
