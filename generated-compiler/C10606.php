<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10606 {
public static function f10606($l0, $l1) {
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
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l2 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l1 + 5; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l4 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l4 + 28; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l4 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l4 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = unpack('V', $__astroCompiler_M, $t4)[1];
C9176::f9176(($l2 + 96) & 0xFFFFFFFF, $l1, 1204436, 4);
do {
$t5 = $l2 + 96; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ((unpack('V', $__astroCompiler_M, $t5)[1]) === 4294967295);
if ($t6) { break 1; }
$t7 = $l1 + 5; $t8 = $l3; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255);
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l4 + 28; $t11 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l4 + 24; $t13 = $l6; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l4 + 20; $t15 = $l7; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
$t16 = $l2 + 96; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l4 = unpack('V', $__astroCompiler_M, $t16)[1];
C7422::f7422(($l2 + 96) & 0xFFFFFFFF);
do {
do {
$t17 = ($l4 === 4294967295);
if ($t17) { break 1; }
$t18 = $l2 + 8; $t19 = 4294967294; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$l8 = 1.0;
$l5 = 0;
$l3 = 1;
$l4 = 4294967294;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t20 = (($l3 & 1) === 0);
if ($t20) { break 1; }
C8556::f8556(($l2 + 20) & 0xFFFFFFFF, $l1);
$t21 = $l2 + 20; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = ((unpack('V', $__astroCompiler_M, $t21)[1]) === 4294967294);
if ($t22) { break 2; }
C7435::f7435(($l2 + 20) & 0xFFFFFFFF);
} while (false);
$t23 = ($l4 !== 4294967294);
if ($t23) { break 4; }
C9099::f9099(($l2 + 56) & 0xFFFFFFFF, $l1);
$t24 = $l2 + 56; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$t25 = ((unpack('V', $__astroCompiler_M, $t24)[1]) !== 4294967294);
if ($t25) { break 3; }
$t26 = $l2 + 60; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
$l10 = unpack('P', $__astroCompiler_M, $t26)[1];
C9306::f9306(($l2 + 8) & 0xFFFFFFFF);
$t27 = $l2 + 8; $t28 = $l10; if ($t27 < 0 || $t27 + 8 > $__astroCompiler_N) __oob($t27);
__st64($__astroCompiler_M, $t27, $t28);
$l4 = ($l10 & 0xFFFFFFFF);
continue 2;
} while (false);
$t29 = $l2 + 24; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l8 = unpack('g', $__astroCompiler_M, $t29)[1];
C8556::f8556(($l2 + 56) & 0xFFFFFFFF, $l1);
do {
do {
$t30 = $l2 + 56; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l5 = (int)(((unpack('V', $__astroCompiler_M, $t30)[1]) === 4294967294));
$t31 = ($l5 === 0);
if ($t31) { break 1; }
$t32 = $l2 + 60; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l9 = unpack('g', $__astroCompiler_M, $t32)[1];
break 2;
} while (false);
C7435::f7435(($l2 + 56) & 0xFFFFFFFF);
} while (false);
C7435::f7435(($l2 + 20) & 0xFFFFFFFF);
$l3 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7447::f7447(($l2 + 56) & 0xFFFFFFFF);
} while (false);
$t33 = $l2 + 8; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
$l10 = unpack('P', $__astroCompiler_M, $t33)[1];
$t34 = $l2 + 56; $t35 = 49; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
__st64($__astroCompiler_M, $t34, $t35);
$l9 = ($l5 & 1) ? $l9 : (1.0);
do {
do {
$t36 = ((($l10 & 0xFFFFFFFF)) === 4294967294);
if ($t36) { break 1; }
C9278::f9278(($l2 + 56) & 0xFFFFFFFF);
break 2;
} while (false);
$t37 = $l2 + 56; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
$l10 = unpack('P', $__astroCompiler_M, $t37)[1];
} while (false);
$t38 = $l0 + 16; $t39 = $l9; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
__stb($__astroCompiler_M, $t38, pack('g', $t39));
$t40 = $l0 + 12; $t41 = $l8; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
__stb($__astroCompiler_M, $t40, pack('g', $t41));
$t42 = $l0 + 4; $t43 = $l10; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
__st64($__astroCompiler_M, $t42, $t43);
$t44 = $l0; $t45 = 4294967294; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
break 2;
} while (false);
$t46 = $l0 + 12; $t47 = 0; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
__st64($__astroCompiler_M, $t46, $t47);
$t48 = $l0 + 4; $t49 = 4294967295; if ($t48 < 0 || $t48 + 8 > $__astroCompiler_N) __oob($t48);
__st64($__astroCompiler_M, $t48, $t49);
$t50 = $l0; $t51 = 4294967294; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
