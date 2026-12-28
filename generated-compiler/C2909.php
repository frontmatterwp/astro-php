<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2909 {
public static function f2909($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) + 4294967288) & 0xFFFFFFFF;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } else { break 3; }
} while (false);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l5 + 12; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l5 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l4 + 72; $t6 = $l5; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 64; $t8 = 0; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 56; $t10 = 0; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 76; $t12 = ($l5 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t13 = C552::f552(($l4 + 56) & 0xFFFFFFFF);
$l5 = $t13;
$t14 = ($l5 === 0);
if ($t14) { break 3; }
C2916::f2916($l5, $l1, $l2, $l3);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t15 = $l0 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l7 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l7 + 12; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l6 = ((unpack('V', $__astroCompiler_M, $t16)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t17 = $l7 + 8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l5 = unpack('V', $__astroCompiler_M, $t17)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t18 = ($l6 === 0);
if ($t18) { break 2; }
do {
$t19 = $l5; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = ((ord($__astroCompiler_M[$t19])) === 0);
if ($t20) { break 1; }
$t21 = (($l5 + 4) & 0xFFFFFFFF); if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
C2916::f2916(((unpack('V', $__astroCompiler_M, $t21)[1]) + 16) & 0xFFFFFFFF, $l1, $l2, $l3);
} while (false);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t22 = $l7 + 24; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = ((unpack('V', $__astroCompiler_M, $t22)[1]) === 0);
if ($t23) { break 1; }
$t24 = $l3 + 308; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
C1018::f1018(($l4 + 40) & 0xFFFFFFFF, $l3, 1095500, 3, unpack('V', $__astroCompiler_M, $t24)[1], 1);
C1074::f1074(($l4 + 32) & 0xFFFFFFFF, ($l4 + 40) & 0xFFFFFFFF, $l3);
$t25 = $l4 + 36; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l5 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l4 + 64; $t27 = 0; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255);
$t28 = $l4 + 56; $t29 = 0; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l4 + 88; $t31 = 0; if ($t30 < 0 || $t30 + 2 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255);
$t32 = $l4 + 80; $t33 = -4294967296; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
$t34 = $l4 + 76; $t35 = 255; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255);
$t36 = $l4 + 72; $t37 = 0; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l4 + 68; $t39 = $l5; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
C2912::f2912($l1, ($l4 + 56) & 0xFFFFFFFF);
$t40 = $l3 + 352; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l5 = unpack('V', $__astroCompiler_M, $t40)[1];
C2619::f2619(($l4 + 24) & 0xFFFFFFFF, $l0, $l5);
$t41 = $l4 + 28; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l6 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l4 + 24; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$l1 = ord($__astroCompiler_M[$t42]);
C1075::f1075(($l4 + 16) & 0xFFFFFFFF, ($l4 + 40) & 0xFFFFFFFF, $l3);
$t43 = $l4 + 20; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
C1394::f1394(($l4 + 8) & 0xFFFFFFFF, $l5, 0, 0, $l1, $l6, 7, unpack('V', $__astroCompiler_M, $t43)[1]);
$t44 = $l4 + 12; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
C2642::f2642($l2, 12, unpack('V', $__astroCompiler_M, $t44)[1]);
C1070::f1070($l4, ($l4 + 40) & 0xFFFFFFFF, 0, 0, $l3);
$t45 = $l4 + 4; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = $l0 + 4; $t47 = unpack('V', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l0; $t49 = 0; if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255);
} while (false);
$__astroCompiler_G0 = ($l4 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
