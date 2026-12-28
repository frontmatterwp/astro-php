<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7290 {
public static function f7290($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l3 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = ($l1 + 8) & 0xFFFFFFFF;
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 1);
if ($t1) { break 2; }
C7315::f7315(($l3 + 24) & 0xFFFFFFFF, $l4, $l2);
$t2 = $l3 + 56; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
$l9 = unpack('P', $__astroCompiler_M, $t2)[1];
$t3 = $l3 + 48; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l10 = unpack('P', $__astroCompiler_M, $t3)[1];
$t4 = $l3 + 40; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$l11 = unpack('P', $__astroCompiler_M, $t4)[1];
$t5 = $l3 + 32; if ($t5 < 0 || $t5 + 8 > $__astroCompiler_N) __oob($t5);
$l12 = unpack('P', $__astroCompiler_M, $t5)[1];
$t6 = $l3 + 24; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l1 = unpack('V', $__astroCompiler_M, $t6)[1];
C7250::f7250(($l3 + 8) & 0xFFFFFFFF, $l4);
do {
$t7 = $l3 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l4 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = ($l1 >= $l4);
if ($t8) { break 1; }
$l5 = __add64($l12, $l5);
$l6 = __add64($l11, $l6);
$l7 = __add64($l10, $l7);
$l8 = __add64($l9, $l8);
$l2 = ($l2 - (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t9 = $l3 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = (((unpack('V', $__astroCompiler_M, $t9)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l1 = ((unpack('V', $__astroCompiler_M, $t10)[1]) + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
C11779::f11779($l1, $l4, 1197240);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7271::f7271(($l3 + 16) & 0xFFFFFFFF, $l4);
$t11 = $l3 + 16; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l1 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l3 + 20; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l4 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l0 + 32; $t14 = $l8; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l0 + 24; $t16 = $l7; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l0 + 16; $t18 = $l6; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = $l0 + 8; $t20 = $l5; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
__st64($__astroCompiler_M, $t19, $t20);
$t21 = $l0 + 4; $t22 = $l4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0; $t24 = $l1; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
