<?php
declare(strict_types=1);

header('Content-Type: application/json');
echo json_encode([
    'app' => 'k8s-cost-optimizer-symfony-blade-v2026-b51',
    'category' => 'Kubernetes Multi-Cloud Cost Optimization Engine',
    'tech' => 'PHP / Symfony 7 & Twig/Blade Templates',
    'status' => 'OPERATIONAL',
    'timestamp' => time()
]);
