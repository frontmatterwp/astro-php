<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7071 {
public static function f7071($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
do {
do {
do {
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l3 = __s8_32(ord($__astroCompiler_M[$t1]));
$t2 = (__s32($l3) > __s32(4294967295));
if ($t2) { break 1; }
$t3 = $l2 + 32; $t4 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 36; $t6 = ($l0 + $l1) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = C6144::f6144(($l2 + 32) & 0xFFFFFFFF);
$l3 = $t7;
$t8 = ($l3 === 4294967295);
if ($t8) { break 2; }
$t9 = C4474::f4474($l3);
$t10 = ($t9 === 0);
if ($t10) { break 5; }
$t11 = $l2 + 32; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l2 + 24; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
break 4;
} while (false);
$l4 = 1;
$l5 = 0;
$t14 = $l3 + 1173440; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = (((ord($__astroCompiler_M[$t14])) & 1) === 0);
if ($t15) { break 5; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
$l3 = ($l1 - $l4) & 0xFFFFFFFF;
$t16 = ($l3 > 7);
if ($t16) { break 1; }
$t17 = ($l3 > 3);
if ($t17) { break 2; }
$l6 = (($l4 > $l1)) ? $l4 : $l1;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l5 = (int)(($l6 === $l4));
$t18 = $l5;
if ($t18) { break 11; }
$t19 = (($l0 + $l4) & 0xFFFFFFFF); if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$l3 = __s8_32(ord($__astroCompiler_M[$t19]));
$t20 = (__s32($l3) < __s32(0));
if ($t20) { break 8; }
$t21 = $l3 + 1173440; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$t22 = (((ord($__astroCompiler_M[$t21])) & 2) === 0);
if ($t22) { break 11; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t23 = (($l0 + $l4) & 0xFFFFFFFF); if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$l7 = unpack('P', $__astroCompiler_M, $t23)[1];
$t24 = (($l7 & -9187201950435737472) === 0);
if ($t24) { break 2; }
break 6;
} while (false);
$t25 = (($l0 + $l4) & 0xFFFFFFFF); if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l3 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l3 & 2155905152;
if ($t26) { break 5; }
$t27 = $l2 + 40; $t28 = $l3; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l2 + 32; $t30 = 17179869184; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
__st64($__astroCompiler_M, $t29, $t30);
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C7072::f7072(($l2 + 16) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF);
$t31 = $l2 + 16; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$t32 = ((ord($__astroCompiler_M[$t31])) === 0);
if ($t32) { break 2; }
$t33 = $l2 + 17; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$l6 = ord($__astroCompiler_M[$t33]);
$l3 = $l6 & 255;
$t34 = (__s32((__s8_32($l6 & 255))) <= __s32(4294967295));
if ($t34) { break 3; }
$t35 = $l3 + 1173440; if ($t35 < 0 || $t35 + 1 > $__astroCompiler_N) __oob($t35);
$t36 = (ord($__astroCompiler_M[$t35])) & 2;
if ($t36) { continue 1; }
break 11;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 4;
break 3;
} while (false);
C11779::f11779($l3, 128, 1173336);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t37 = $l2 + 40; $t38 = $l7; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
__st64($__astroCompiler_M, $t37, $t38);
$t39 = $l2 + 32; $t40 = 34359738368; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C7073::f7073($l2, ($l2 + 32) & 0xFFFFFFFF);
$t41 = $l2; if ($t41 < 0 || $t41 + 1 > $__astroCompiler_N) __oob($t41);
$t42 = ((ord($__astroCompiler_M[$t41])) === 0);
if ($t42) { break 2; }
$t43 = $l2 + 1; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$l3 = ord($__astroCompiler_M[$t43]);
$l6 = $l3 & 255;
$t44 = (__s32((__s8_32($l3 & 255))) <= __s32(4294967295));
if ($t44) { break 3; }
$t45 = $l6 + 1173440; if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$t46 = (ord($__astroCompiler_M[$t45])) & 2;
if ($t46) { continue 1; }
break 10;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 8;
break 2;
} while (false);
C11779::f11779($l6, 128, 1173352);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = ($l3 + $l4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1173320);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7074::f7074(($l2 + 8) & 0xFFFFFFFF, $l0, $l1, $l4);
$t47 = $l2 + 8; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l3 = unpack('V', $__astroCompiler_M, $t47)[1];
$t48 = $l2 + 24; $t49 = $l3; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l2 + 12; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = $l2 + 28; $t52 = ($l3 + (unpack('V', $__astroCompiler_M, $t50)[1])) & 0xFFFFFFFF; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t53 = C6144::f6144(($l2 + 24) & 0xFFFFFFFF);
$l3 = $t53;
$l5 = (int)(($l3 === 4294967295));
$t54 = $l5;
if ($t54) { break 3; }
$t55 = C7075::f7075($l3);
$t56 = $t55;
if ($t56) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 0;
} while (false);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
return $l5;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
