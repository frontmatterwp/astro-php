<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11603 {
public static function f11603($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
do {
do {
do {
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$l5 = ($l2 + 4) & 0xFFFFFFFF;
$l6 = ($l3 << (3 & 31)) & 0xFFFFFFFF;
$l7 = (((($l6 + 4294967288) & 0xFFFFFFFF) >> (3 & 31)) + 1) & 0xFFFFFFFF;
$l8 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t1 = $l5; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = unpack('V', $__astroCompiler_M, $t1)[1];
if ($t2) { break 2; }
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967288) & 0xFFFFFFFF;
$t3 = $l6;
if ($t3) { continue 1; }
break;
}
$l8 = $l7;
} while (false);
$t4 = ($l3 < $l8);
if ($t4) { break 3; }
$t5 = ($l3 === $l8);
if ($t5) { break 1; }
$l7 = ($l3 - $l8) & 0xFFFFFFFF;
$l9 = ($l2 + (($l8 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l10 = ((($l4 + 8) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t6 = C11641::f11641(2, $l9, (($l7 < 16)) ? $l7 : 16);
$l5 = $t6;
$t7 = ($l5 !== 4294967295);
if ($t7) { break 1; }
$t8 = 0 + 1280612; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l5 = unpack('V', $__astroCompiler_M, $t8)[1];
do {
$t9 = 0 + 1280488; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ((unpack('V', $__astroCompiler_M, $t9)[1]) === 1234680);
if ($t10) { break 1; }
C11836::f11836(1234680);
} while (false);
$t11 = $l4 + 11; $t12 = 0; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
$t13 = $l4 + 9; $t14 = 0; if ($t13 < 0 || $t13 + 2 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255);
$t15 = $l4 + 12; $t16 = $l5; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l4 + 8; $t18 = 0; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255);
$t19 = C11821::f11821();
$t20 = $t19 + 8; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = (__indirect(unpack('V', $__astroCompiler_M, $t20)[1], 'I32->I32'))($l5);
$t22 = $t21;
if ($t22) { break 2; }
$l5 = ($l4 + 8) & 0xFFFFFFFF;
break 8;
} while (false);
$t23 = $l4 + 8; $t24 = 255; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255);
$t25 = $l4 + 12; $t26 = $l5; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
do {
$t27 = $l5;
if ($t27) { break 1; }
$l5 = 1235424;
break 8;
} while (false);
$l8 = ($l9 + 4) & 0xFFFFFFFF;
$l3 = ($l7 << (3 & 31)) & 0xFFFFFFFF;
$l11 = (((($l3 + 4294967288) & 0xFFFFFFFF) >> (3 & 31)) + 1) & 0xFFFFFFFF;
$l6 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t28 = $l8; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l2 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = ($l5 < $l2);
if ($t29) { break 2; }
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l5 = ($l5 - $l2) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
$t30 = $l3;
if ($t30) { continue 1; }
break;
}
$l6 = $l11;
} while (false);
$t31 = ($l7 < $l6);
if ($t31) { break 6; }
$l9 = ($l9 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
$t32 = ($l7 !== $l6);
if ($t32) { break 1; }
$l7 = 0;
$t33 = ($l5 === 0);
if ($t33) { break 2; }
C11769::f11769(1235104, 79, 1235144);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t34 = $l9 + 4; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l8 = unpack('V', $__astroCompiler_M, $t34)[1];
$t35 = ($l8 < $l5);
if ($t35) { break 4; }
$l7 = ($l7 - $l6) & 0xFFFFFFFF;
$t36 = $l9 + 4; $t37 = ($l8 - $l5) & 0xFFFFFFFF; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l9; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = $l9; $t40 = ((unpack('V', $__astroCompiler_M, $t38)[1]) + $l5) & 0xFFFFFFFF; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
} while (false);
do {
$t41 = $l4 + 8; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$t42 = ((ord($__astroCompiler_M[$t41])) !== 3);
if ($t42) { break 1; }
C11860::f11860($l10);
} while (false);
$t43 = $l7;
if ($t43) { continue 1; }
break;
}
} while (false);
$t44 = $l0; $t45 = 255; if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255);
break 5;
} while (false);
C11769::f11769(1235052, 71, 1235088);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770($l8, $l3, $l3, 1235160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11770::f11770($l6, $l7, $l7, 1235160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t46 = $l5; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l0; $t48 = unpack('P', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
} while (false);
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
