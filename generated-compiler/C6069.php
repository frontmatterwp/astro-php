<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6069 {
public static function f6069($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
$t1 = ($l4 !== 1);
if ($t1) { break 1; }
C6102::f6102($l0, $l1);
break 2;
} while (false);
do {
do {
do {
do {
do {
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l5 = ord($__astroCompiler_M[$t2]);
$t3 = $l5;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 5; } elseif ($t3 === 2) { break 2; } else { break 1; }
} while (false);
$t4 = ($l4 === 0);
if ($t4) { break 2; }
break 3;
} while (false);
$t5 = ($l4 === 0);
if ($t5) { break 2; }
} while (false);
C6103::f6103(($l3 + 4) & 0xFFFFFFFF, $l1, $l2);
C6059::f6059($l0, $l5, ($l3 + 4) & 0xFFFFFFFF);
break 3;
} while (false);
do {
do {
do {
$t6 = C6090::f6090($l1, $l2);
$t7 = $t6 & 255;
if ($t7 === 0) { break 2; } elseif ($t7 === 1) { break 3; } else { break 1; }
} while (false);
C6104::f6104(($l3 + 4) & 0xFFFFFFFF, $l2, $l1);
C6059::f6059($l0, $l4, ($l3 + 4) & 0xFFFFFFFF);
break 4;
} while (false);
$t8 = 0 + 1154888; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 8; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = 0 + 1154880; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l0; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
break 3;
} while (false);
C6104::f6104(($l3 + 4) & 0xFFFFFFFF, $l1, $l2);
C6059::f6059($l0, $l5, ($l3 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
C6102::f6102($l0, $l2);
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
