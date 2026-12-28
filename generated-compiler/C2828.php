<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2828 {
public static function f2828($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
$t0 = $l2; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 50);
if ($t1) { break 1; }
$t2 = $l2 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$l6 = ($l5 + 8) & 0xFFFFFFFF;
do {
do {
$t3 = $l5 + 44; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ord($__astroCompiler_M[$t3]);
if ($t4) { break 1; }
C2838::f2838(($l4 + 24) & 0xFFFFFFFF, $l1, $l6, $l3);
$t5 = $l4 + 28; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l6 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l4 + 24; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l7 = ord($__astroCompiler_M[$t6]);
break 2;
} while (false);
C2839::f2839(($l4 + 16) & 0xFFFFFFFF, $l1, $l6, $l3);
$t7 = $l4 + 20; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l6 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l4 + 16; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$l7 = ord($__astroCompiler_M[$t8]);
} while (false);
C2724::f2724(($l4 + 8) & 0xFFFFFFFF, $l3, 1);
do {
do {
$t9 = $l4 + 8; if ($t9 < 0 || $t9 + 2 > $__astroCompiler_N) __oob($t9);
$t10 = (((ord($__astroCompiler_M[$t9]) | (ord($__astroCompiler_M[$t9 + 1]) << 8))) === 19);
if ($t10) { break 1; }
C2837::f2837($l1, $l2, $l3);
break 2;
} while (false);
$t11 = C2832::f2832($l1, $l5, $l3);
$t12 = $l2 + 4; $t13 = $t11; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l2; $t15 = 15; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255);
} while (false);
$t16 = $l0; $t17 = $l7; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255);
$t18 = $l0 + 4; $t19 = $l6; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$__astroCompiler_G0 = ($l4 + 32) & 0xFFFFFFFF;
return;
} while (false);
C11753::f11753(1094512, 40, 1098688);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
