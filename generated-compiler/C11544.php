<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11544 {
public static function f11544($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = C11545::f11545();
$l4 = $t0;
$t1 = $l0; if ($t1 < 0 || $t1 + 8 > $__astroCompiler_N) __oob($t1);
$l6 = unpack('P', $__astroCompiler_M, $t1)[1];
$t2 = $l3 + 24; $t3 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l3 + 20; $t5 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l3 + 12; $t7 = $l6; if ($t6 < 0 || $t6 + 8 > $__astroCompiler_N) __oob($t6);
__st64($__astroCompiler_M, $t6, $t7);
do {
do {
$t8 = 0 + 1280584; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l5 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = ($l5 > 2);
if ($t9) { break 1; }
C11540::f11540(($l3 + 12) & 0xFFFFFFFF, 0);
break 2;
} while (false);
$t10 = $l3 + 28; $t11 = ($l5 + 4294967288) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
C11540::f11540(($l3 + 12) & 0xFFFFFFFF, ($l3 + 28) & 0xFFFFFFFF);
} while (false);
do {
do {
do {
do {
$t12 = $l0 + 8; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = (unpack('V', $__astroCompiler_M, $t12)[1]); if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = ord($__astroCompiler_M[$t13]);
if ($t14 === 0) { break 1; } elseif ($t14 === 1) { break 2; } elseif ($t14 === 2) { break 3; } else { break 4; }
} while (false);
$t15 = $l2 + 36; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C11546::f11546(($l3 + 12) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t15)[1], 0);
C9493::f9493(($l3 + 12) & 0xFFFFFFFF);
break 3;
} while (false);
$t16 = $l2 + 36; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
C11546::f11546(($l3 + 12) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t16)[1], 1);
C9493::f9493(($l3 + 12) & 0xFFFFFFFF);
break 2;
} while (false);
$t17 = 0 + 1280448; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l0 = ord($__astroCompiler_M[$t17]);
$t18 = 0 + 1280448; $t19 = 0; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255);
$t20 = ($l0 === 0);
if ($t20) { break 1; }
$t21 = $l2 + 36; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
(__indirect(unpack('V', $__astroCompiler_M, $t21)[1], 'I32,I32,I32,I32->'))(($l3 + 12) & 0xFFFFFFFF, $l1, 1234444, 157);
C9493::f9493(($l3 + 12) & 0xFFFFFFFF);
} while (false);
$t22 = $l4; $t23 = 0; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
