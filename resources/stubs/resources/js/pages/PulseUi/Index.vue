<script setup lang="ts">
import PulseSetupCard from '@/components/pulse-ui/PulseSetupCard.vue'

defineProps<{
    branding: Record<string, string>
    health: Record<string, unknown> | null
    stats: Record<string, unknown> | null
    error: string | null
    proxyBaseUrl: string
    steps: Array<Record<string, string>>
    sections: Array<Record<string, string>>
}>()
</script>

<template>
    <main class="pulse-ui-shell">
        <section class="pulse-ui-hero">
            <div class="pulse-ui-hero__copy">
                <img :src="branding.logo_path" :alt="branding.app_name" class="pulse-ui-logo">
                <span class="pulse-ui-kicker">Pulse Laravel UI</span>
                <h1>{{ branding.app_name }}</h1>
                <p>
                    Uma camada opcional de onboarding para projetos Laravel + Inertia que precisam ligar token,
                    proxy local, emails, automacoes e WhatsApp sem montar telas do zero.
                </p>
                <div class="pulse-ui-links">
                    <a :href="branding.docs_url" target="_blank" rel="noreferrer">Quickstart</a>
                    <a :href="branding.openapi_url" target="_blank" rel="noreferrer">OpenAPI</a>
                    <a :href="`mailto:${branding.support_email}`">Suporte</a>
                </div>
            </div>

            <div class="pulse-ui-status">
                <div class="pulse-ui-panel">
                    <span>Status da integracao</span>
                    <strong>{{ health?.status ?? 'indisponivel' }}</strong>
                    <p v-if="error">{{ error }}</p>
                    <p v-else>Token, tenant e conectividade resumidos em uma tela publica do integrador.</p>
                </div>
                <div class="pulse-ui-panel">
                    <span>Fila e entrega</span>
                    <strong>{{ stats ? 'pronto para diagnostico' : 'sem estatisticas' }}</strong>
                    <p>Use a rota local do proxy para validar envios sem espalhar chamadas HTTP pelo app.</p>
                </div>
            </div>
        </section>

        <section class="pulse-ui-grid">
            <PulseSetupCard
                v-for="step in steps"
                :key="step.key"
                :title="step.title"
                :description="step.description"
                :endpoint="step.endpoint"
                :method="step.method"
                :proxy-base-url="proxyBaseUrl"
            />
        </section>

        <section class="pulse-ui-sections">
            <article v-for="section in sections" :key="section.key" class="pulse-ui-section">
                <h2>{{ section.title }}</h2>
                <p>{{ section.description }}</p>
                <code>{{ proxyBaseUrl }}/{{ section.endpoint }}</code>
            </article>
        </section>
    </main>
</template>

<style scoped>
.pulse-ui-shell {
    min-height: 100vh;
    padding: 2rem;
    background:
        radial-gradient(circle at top left, rgba(124, 58, 237, 0.16), transparent 28%),
        radial-gradient(circle at bottom right, rgba(59, 130, 246, 0.14), transparent 26%),
        linear-gradient(180deg, #f8fafc 0%, #eef2ff 100%);
}

.pulse-ui-hero {
    display: grid;
    gap: 1.5rem;
    grid-template-columns: minmax(0, 1.5fr) minmax(280px, 0.9fr);
    align-items: stretch;
    margin-bottom: 2rem;
}

.pulse-ui-hero__copy,
.pulse-ui-status,
.pulse-ui-section {
    border: 1px solid rgba(15, 23, 42, 0.12);
    border-radius: 1.5rem;
    background: rgba(255, 255, 255, 0.88);
    box-shadow: 0 18px 48px rgba(15, 23, 42, 0.08);
}

.pulse-ui-hero__copy {
    padding: 2rem;
}

.pulse-ui-logo {
    width: 64px;
    height: 64px;
}

.pulse-ui-kicker {
    display: inline-block;
    margin-top: 0.75rem;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #6d28d9;
}

h1 {
    margin: 0.8rem 0 0.9rem;
    font-size: clamp(2rem, 4vw, 3.6rem);
    line-height: 0.95;
    color: #0f172a;
}

.pulse-ui-hero__copy p,
.pulse-ui-panel p,
.pulse-ui-section p {
    margin: 0;
    color: #334155;
    line-height: 1.6;
}

.pulse-ui-links {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
    margin-top: 1.25rem;
}

.pulse-ui-links a {
    color: #4c1d95;
    font-weight: 700;
    text-decoration: none;
}

.pulse-ui-status {
    display: grid;
    gap: 1rem;
    padding: 1rem;
}

.pulse-ui-panel {
    display: grid;
    gap: 0.55rem;
    padding: 1rem;
    border-radius: 1.1rem;
    background: linear-gradient(180deg, rgba(237, 233, 254, 0.72), rgba(255, 255, 255, 0.9));
}

.pulse-ui-panel span {
    font-size: 0.78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #7c3aed;
}

.pulse-ui-panel strong {
    font-size: 1.3rem;
    color: #111827;
}

.pulse-ui-grid,
.pulse-ui-sections {
    display: grid;
    gap: 1rem;
}

.pulse-ui-grid {
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    margin-bottom: 1rem;
}

.pulse-ui-sections {
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
}

.pulse-ui-section {
    padding: 1.25rem;
}

.pulse-ui-section h2 {
    margin: 0 0 0.6rem;
    color: #0f172a;
}

.pulse-ui-section code {
    display: inline-block;
    margin-top: 0.9rem;
    padding: 0.55rem 0.7rem;
    border-radius: 0.8rem;
    background: rgba(124, 58, 237, 0.08);
    color: #4c1d95;
    overflow-wrap: anywhere;
}

@media (max-width: 900px) {
    .pulse-ui-shell {
        padding: 1rem;
    }

    .pulse-ui-hero {
        grid-template-columns: 1fr;
    }
}
</style>
