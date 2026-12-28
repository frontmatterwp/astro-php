<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4064 {
public static function f4064($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l7 = unpack('P', $__astroCompiler_M, $t0)[1];
$l3 = ((($l7 & 0xFFFFFFFF)) + 100) & 0xFFFFFFFF;
$t1 = (($l3 & 255) < 4);
if ($t1) { break 1; }
C3532::f3532($l0, $l1);
break 2;
} while (false);
$t2 = $l1 + 304; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l1 + 288; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$l8 = unpack('P', $__astroCompiler_M, $t3)[1];
$l4 = ($l8 & 0xFFFFFFFF);
$l5 = ((unpack('V', $__astroCompiler_M, $t2)[1]) + $l4) & 0xFFFFFFFF;
$l4 = ((((__shru64($l8, 32)) & 0xFFFFFFFF)) - $l4) & 0xFFFFFFFF;
C3502::f3502(($l2 + 8) & 0xFFFFFFFF, $l5, $l4, 110);
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l6 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l6 === 0);
if ($t5) { break 2; }
$t6 = $l2 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = $l1 + 544; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C4065::f4065($l2, $l6, unpack('V', $__astroCompiler_M, $t6)[1], 2576914325 >> (((($l3 << (3 & 31)) & 0xFFFFFFFF) & 248) & 31), (int)((($l7 & 4294967296) !== 0)), unpack('V', $__astroCompiler_M, $t7)[1]);
$t8 = $l2; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$l7 = unpack('P', $__astroCompiler_M, $t8)[1];
C3604::f3604($l1);
$t9 = $l0 + 28; $t10 = $l3; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
$t11 = $l0 + 24; $t12 = 4294967295; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 20; $t14 = $l4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 16; $t16 = $l5; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0 + 8; $t18 = $l7; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = $l0; $t20 = $l8; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
__st64($__astroCompiler_M, $t19, $t20);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
C11809::f11809(1115172);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
