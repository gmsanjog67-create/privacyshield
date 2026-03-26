<?php
/**
 * Render the 5-step progress bar.
 * @param int $current  The active step (1–5)
 */
function renderSteps($current) {
    $steps = [
        1 => 'Privacy Notice',
        2 => 'Consent',
        3 => 'Your Data',
        4 => 'Review',
        5 => 'Audit Log',
    ];
    echo '<div class="steps-bar">';
    foreach ($steps as $num => $label) {
        $class = 'step';
        if ($num < $current)  $class .= ' step-done';
        if ($num === $current) $class .= ' step-active';
        echo "<div class=\"{$class}\">";
        echo "<div class=\"step-circle\">" . ($num < $current ? '✓' : $num) . "</div>";
        echo "<span class=\"step-label\">{$label}</span>";
        echo '</div>';
        if ($num < 5) echo '<div class="step-line' . ($num < $current ? ' step-line-done' : '') . '"></div>';
    }
    echo '</div>';
}