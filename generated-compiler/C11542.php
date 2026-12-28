<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11542 {
public static function f11542($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = 0 + 1280608; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = 0 + 1280608; $t2 = 1; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255);
$l4 = 13 << (32 & 63);
do {
do {
$t3 = $l3;
if ($t3) { break 1; }
$t4 = $l2 + 12; $t5 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l2 + 16; $t7 = $l4 | ((($l2 + 12) & 0xFFFFFFFF)); if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
C11548::f11548(($l2 + 4) & 0xFFFFFFFF, ($l2 + 31) & 0xFFFFFFFF, 1078794, ($l2 + 16) & 0xFFFFFFFF);
C9493::f9493(($l2 + 4) & 0xFFFFFFFF);
$t8 = C11545::f11545();
$l1 = $t8;
do {
do {
do {
do {
$t9 = C11583::f11583();
$t10 = $t9 & 255;
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 2; } elseif ($t10 === 2) { break 3; } else { break 4; }
} while (false);
C11546::f11546(($l2 + 16) & 0xFFFFFFFF, ($l2 + 31) & 0xFFFFFFFF, 379, 0);
C9493::f9493(($l2 + 16) & 0xFFFFFFFF);
break 3;
} while (false);
C11546::f11546(($l2 + 16) & 0xFFFFFFFF, ($l2 + 31) & 0xFFFFFFFF, 379, 1);
C9493::f9493(($l2 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
C11548::f11548(($l2 + 16) & 0xFFFFFFFF, ($l2 + 31) & 0xFFFFFFFF, 1234444, 157);
C9493::f9493(($l2 + 16) & 0xFFFFFFFF);
} while (false);
$t11 = $l1; $t12 = 0; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
break 2;
} while (false);
$t13 = $l2 + 12; $t14 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 16; $t16 = $l4 | ((($l2 + 12) & 0xFFFFFFFF)); if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
C11548::f11548(($l2 + 4) & 0xFFFFFFFF, ($l2 + 31) & 0xFFFFFFFF, 1078630, ($l2 + 16) & 0xFFFFFFFF);
C9493::f9493(($l2 + 4) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
