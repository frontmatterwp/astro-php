<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4586 {
public static function f4586($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l3 = (((unpack('P', $__astroCompiler_M, $t0)[1]) & 0xFFFFFFFF)) & 255;
$t1 = ($l3 + 4294967189) & 0xFFFFFFFF;
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 4; } else { break 1; }
} while (false);
$t2 = ($l3 === 160);
if ($t2) { break 4; }
} while (false);
C3531::f3531(($l2 + 8) & 0xFFFFFFFF, $l1);
$t3 = $l2 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l4 = ord($__astroCompiler_M[$t4]);
break 7;
} while (false);
C4111::f4111(($l2 + 24) & 0xFFFFFFFF, $l1);
$t5 = $l2 + 28; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l3 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l2 + 24; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) + 4294967264) & 0xFFFFFFFF;
if ($t7 === 0) { break 4; } elseif ($t7 === 1) { break 5; } else { break 3; }
} while (false);
$t8 = $l1 + 288; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$l5 = unpack('P', $__astroCompiler_M, $t8)[1];
C3604::f3604($l1);
$l4 = 1;
$t9 = C4595::f4595($l1, ($l5 & 0xFFFFFFFF), 0);
$l3 = $t9;
break 5;
} while (false);
C3646::f3646(($l2 + 32) & 0xFFFFFFFF, $l1);
$t10 = C3648::f3648($l1, ($l2 + 32) & 0xFFFFFFFF);
$l3 = $t10;
$l4 = 0;
break 4;
} while (false);
C3531::f3531(($l2 + 16) & 0xFFFFFFFF, $l1);
$t11 = $l2 + 20; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l3 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l2 + 16; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l4 = ord($__astroCompiler_M[$t12]);
break 3;
} while (false);
$l4 = 2;
break 2;
} while (false);
$l4 = 3;
} while (false);
$t13 = $l0; $t14 = $l4; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255);
$t15 = $l0 + 4; $t16 = $l3; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$__astroCompiler_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
