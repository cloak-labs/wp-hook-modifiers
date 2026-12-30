<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/HookModifiers.php';

use CloakWP\HookModifiers;

function add_filter($name, $callback, ...$args) { $GLOBALS['dispatch'] = $callback; }
function add_action($name, $callback, ...$args) { $GLOBALS['dispatch'] = $callback; }
function current_filter() { return 'save'; }
function apply_filters($name, $value) { return $value; }
function do_action($name, $value) { $GLOBALS['event'] = [$name, $value]; }
function apply_filters_ref_array($name, $args) { return $args[0] . $args[1]['ID']; }

$post = ['ID' => 3, 'type' => 'page'];
HookModifiers::make(['type'])->forFilter('save')->register();
if ($dispatch($post) !== $post || $dispatch(null) !== null) {
  throw new RuntimeException('A single filter value changed shape.');
}
HookModifiers::make(['type'])->forAction('save')->register();
$dispatch($post);
if ($event !== ['save/type=page', $post]) {
  throw new RuntimeException('A single action argument changed shape.');
}
HookModifiers::make(['type'])->forFilter('save')->modifiersArgPosition(1)->register();
if ($dispatch('id=', $post) !== 'id=3') {
  throw new RuntimeException('Multiple arguments were lost.');
}
echo "Hook modifier dispatch passed.\n";
