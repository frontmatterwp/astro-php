<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C40 {
public static function f40($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2 + 16; $t2 = $l3; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$l5 = ($l3 + (__mul32($l4, 24))) & 0xFFFFFFFF;
$t4 = $l2 + 20; $t5 = $l5; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
C5189::f5189(($l2 + 8) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
$t6 = $l2 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l2 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l7 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C11382::f11382(unpack('V', $__astroCompiler_M, $t8)[1], 1079011, 1);
$t9 = $l2 + 24; $t10 = 255; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255);
do {
$t11 = C8::f8(($l2 + 24) & 0xFFFFFFFF);
$l1 = $t11;
$t12 = $l1;
if ($t12) { break 1; }
do {
$l8 = $l7 & ((int)(($l6 === 0)));
$t13 = ($l8 !== 1);
if ($t13) { break 1; }
C57::f57(($l2 + 24) & 0xFFFFFFFF, $l0);
$t14 = C8::f8(($l2 + 24) & 0xFFFFFFFF);
$l1 = $t14;
$t15 = $l1;
if ($t15) { break 2; }
} while (false);
$l6 = __mul32($l4, 24);
$l7 = $l8 ^ 1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t16 = ($l6 === 0);
if ($t16) { break 2; }
do {
$t17 = $l7 & 1;
if ($t17) { break 1; }
$t18 = $l0; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C11382::f11382(unpack('V', $__astroCompiler_M, $t18)[1], 1079013, 1);
} while (false);
$t19 = $l2 + 24; $t20 = 255; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255);
$t21 = C8::f8(($l2 + 24) & 0xFFFFFFFF);
$l1 = $t21;
$t22 = $l1;
if ($t22) { break 3; }
$t23 = C37::f37($l3, $l0);
$l1 = $t23;
$t24 = $l1;
if ($t24) { break 3; }
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$t25 = $l2 + 24; $t26 = 255; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255);
$l6 = ($l6 + 4294967272) & 0xFFFFFFFF;
$l7 = 0;
$l8 = 0;
$t27 = C8::f8(($l2 + 24) & 0xFFFFFFFF);
$l1 = $t27;
$t28 = ($l1 === 0);
if ($t28) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t29 = $l2 + 16; $t30 = $l5; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$l1 = 0;
$t31 = $l8 & 1;
if ($t31) { break 1; }
C57::f57(($l2 + 24) & 0xFFFFFFFF, $l0);
$t32 = C8::f8(($l2 + 24) & 0xFFFFFFFF);
$l1 = $t32;
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
