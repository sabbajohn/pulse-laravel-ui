<?php

namespace Sabbajohn\PulseLaravelUi\Http\Controllers;

use Illuminate\Routing\Controller;
use Inertia\Inertia;
use Inertia\Response;
use Sabbajohn\PulsePhp\Exceptions\PulseException;
use Sabbajohn\PulsePhp\PulseClient;

class PulseUiPageController extends Controller
{
    public function __invoke(PulseClient $pulse): Response
    {
        $health = null;
        $stats = null;
        $error = null;

        try {
            $health = $pulse->get('health');
        } catch (PulseException $exception) {
            $error = $exception->getMessage();
        }

        try {
            $stats = $pulse->emails()->stats();
        } catch (PulseException) {
            $stats = null;
        }

        return Inertia::render((string) config('pulse-ui.inertia_page', 'PulseUi/Index'), [
            'branding' => config('pulse-ui.branding', []),
            'health' => $health,
            'stats' => $stats,
            'error' => $error,
            'proxyBaseUrl' => '/'.trim((string) config('pulse.route_prefix', 'pulse'), '/').'/api',
            'sections' => $this->sections(),
            'steps' => $this->steps(),
        ]);
    }

    private function steps(): array
    {
        return [
            [
                'key' => 'health',
                'title' => 'Validar conectividade',
                'description' => 'Confirme base URL, token e tenant antes de qualquer fluxo de envio.',
                'method' => 'GET',
                'endpoint' => 'health',
            ],
            [
                'key' => 'email',
                'title' => 'Enviar primeiro email',
                'description' => 'Execute um envio sincronizado para validar payload e SMTP.',
                'method' => 'POST',
                'endpoint' => 'emails/send-sync',
            ],
            [
                'key' => 'automation',
                'title' => 'Disparar automacao',
                'description' => 'Teste um evento externo com rastreabilidade simples no setup inicial.',
                'method' => 'POST',
                'endpoint' => 'automations/trigger',
            ],
            [
                'key' => 'whatsapp',
                'title' => 'Validar WhatsApp',
                'description' => 'Confirme status da instancia, QR e webhook apenas quando o tenant usar esse canal.',
                'method' => 'GET',
                'endpoint' => 'whatsapp/config',
            ],
        ];
    }

    private function sections(): array
    {
        return [
            [
                'key' => 'tokens',
                'title' => 'Tokens e credenciais',
                'description' => 'Centralize base URL, bearer token e rota local de proxy.',
                'endpoint' => 'health',
            ],
            [
                'key' => 'delivery',
                'title' => 'Email e SMTP',
                'description' => 'Teste envio imediato, estatisticas e verificacao SMTP.',
                'endpoint' => 'smtp/test',
            ],
            [
                'key' => 'automation',
                'title' => 'Automacoes',
                'description' => 'Teste gatilhos externos e payloads de integracao.',
                'endpoint' => 'automations/trigger',
            ],
            [
                'key' => 'whatsapp',
                'title' => 'WhatsApp e webhooks',
                'description' => 'Exiba atalhos para status, QR e webhook da instancia.',
                'endpoint' => 'whatsapp/instance/status',
            ],
        ];
    }
}
