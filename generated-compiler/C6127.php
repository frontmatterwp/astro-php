<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6127 {
public static function f6127($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
$l7 = __mul64($l1, 24);
$t0 = ((__shru64($l7, 32)) & 0xFFFFFFFF);
if ($t0) { break 1; }
$l4 = ($l7 & 0xFFFFFFFF);
$t1 = (__s32($l4) <= __s32(4294967295));
if ($t1) { break 2; }
do {
do {
$t2 = $l4;
if ($t2) { break 1; }
$l5 = 4;
break 2;
} while (false);
$t3 = ($l4 >= 2147483645);
if ($t3) { break 4; }
do {
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l6 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l6 + 16; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l5 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = ($l4 > $l5);
if ($t6) { break 1; }
$l5 = (($l5 - $l4) & 0xFFFFFFFF) & 4294967292;
$t7 = $l6; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ($l5 < (unpack('V', $__astroCompiler_M, $t7)[1]));
if ($t8) { break 1; }
$t9 = $l6 + 16; $t10 = $l5; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
break 2;
} while (false);
$t11 = C7214::f7214($l2, 4, $l4);
$l5 = $t11;
$t12 = ($l5 === 0);
if ($t12) { break 5; }
} while (false);
$t13 = $l0 + 12; $t14 = $l2; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 8; $t16 = $l1; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0 + 4; $t18 = 0; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l5; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
C1146::f1146();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7227::f7227();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11813::f11813(1160500, 43, ($l3 + 15) & 0xFFFFFFFF, 1160484, 1160544);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7216::f7216();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
