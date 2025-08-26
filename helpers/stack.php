<?php
// stack.php

$__stacks = [];

function push($stack, $content) {
    global $__stacks;
    if (!isset($__stacks[$stack])) {
        $__stacks[$stack] = [];
    }
    $__stacks[$stack][] = $content;
}

function stack($stack) {
    global $__stacks;
    if (!empty($__stacks[$stack])) {
        echo implode("\n", $__stacks[$stack]);
    }
}
