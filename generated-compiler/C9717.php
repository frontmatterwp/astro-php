<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C9717 {
public static function f9717($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l6 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$t0 = $l6 + 16; $t1 = $l5; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 104; $t3 = $l3; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l6 + 100; $t5 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l6 + 96; $t7 = ($l6 + 16) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C9707::f9707(($l6 + 60) & 0xFFFFFFFF, $l4, 6, 0, ($l6 + 96) & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
do {
$t8 = $l6 + 60; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = ((unpack('V', $__astroCompiler_M, $t8)[1]) === 4294967294);
if ($t9) { break 1; }
$t10 = $l4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = (unpack('V', $__astroCompiler_M, $t10)[1]) + 20; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l5 = unpack('V', $__astroCompiler_M, $t11)[1];
C11460::f11460(($l6 + 96) & 0xFFFFFFFF, $l4);
$t12 = $l6 + 96; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = ((unpack('V', $__astroCompiler_M, $t12)[1]) === 4294967295);
if ($t13) { break 2; }
break 6;
} while (false);
C11460::f11460(($l6 + 96) & 0xFFFFFFFF, $l4);
$t14 = $l6 + 96; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = ((unpack('V', $__astroCompiler_M, $t14)[1]) !== 4294967295);
if ($t15) { break 3; }
$t16 = $l6 + 100; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = (unpack('V', $__astroCompiler_M, $t16)[1]); if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l5 = unpack('V', $__astroCompiler_M, $t17)[1];
$l5 = (($l5 > 1)) ? (($l5 + 4294967294) & 0xFFFFFFFF) : 9;
$t18 = ($l5 === 13);
if ($t18) { break 3; }
$t19 = ($l5 !== 25);
if ($t19) { break 2; }
C9718::f9718(($l6 + 20) & 0xFFFFFFFF, $l4, $l6, $l6);
$t20 = $l6 + 20; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l5 = unpack('V', $__astroCompiler_M, $t20)[1];
break 4;
} while (false);
$t21 = $l6 + 100; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = (unpack('V', $__astroCompiler_M, $t21)[1]); if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l3 = unpack('V', $__astroCompiler_M, $t22)[1];
$l3 = (($l3 > 1)) ? (($l3 + 4294967294) & 0xFFFFFFFF) : 9;
$t23 = ($l3 === 13);
if ($t23) { break 4; }
$t24 = ($l3 === 25);
if ($t24) { break 4; }
C11753::f11753(1204335, 40, 1205088);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1204335, 40, 1205072);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7511::f7511(($l6 + 8) & 0xFFFFFFFF, $l4);
$t25 = $l6 + 24; $t26 = 68719476735; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
__st64($__astroCompiler_M, $t25, $t26);
$t27 = $l6 + 8; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
$t28 = $l6 + 52; $t29 = unpack('P', $__astroCompiler_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$l5 = 1;
} while (false);
C7422::f7422(($l6 + 96) & 0xFFFFFFFF);
$l3 = ((($l6 + 20) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
do {
$t30 = ($l5 === 0);
if ($t30) { break 1; }
__copy($__astroCompiler_M, $l0, $l3, 36);
$t31 = $l4; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l4 = unpack('V', $__astroCompiler_M, $t31)[1];
$t32 = $l4 + 20; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l1; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l5 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l0 + 40; $t35 = ((unpack('V', $__astroCompiler_M, $t32)[1]) - $l5) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l4 + 12; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l0 + 36; $t38 = ($l5 + (unpack('V', $__astroCompiler_M, $t36)[1])) & 0xFFFFFFFF; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
break 3;
} while (false);
__copy($__astroCompiler_M, ($l0 + 4) & 0xFFFFFFFF, $l3, 36);
$t39 = $l0; $t40 = 4294967294; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
break 2;
} while (false);
C7422::f7422(($l6 + 96) & 0xFFFFFFFF);
$t41 = $l4; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = (unpack('V', $__astroCompiler_M, $t41)[1]) + 12; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l3 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = $l1; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l4 = unpack('V', $__astroCompiler_M, $t43)[1];
__copy($__astroCompiler_M, $l0, ($l6 + 60) & 0xFFFFFFFF, 36);
$t44 = $l0 + 40; $t45 = ($l5 - $l4) & 0xFFFFFFFF; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l0 + 36; $t47 = ($l3 + $l4) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l6 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
