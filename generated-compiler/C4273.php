<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4273 {
public static function f4273($l0, $l1) {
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
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l2 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = 0;
do {
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$l12 = unpack('P', $__astroCompiler_M, $t0)[1];
$l4 = ($l12 & 0xFFFFFFFF);
$l5 = $l4 & 255;
$t1 = ($l5 === 38);
if ($t1) { break 1; }
$t2 = ($l5 !== 52);
if ($t2) { break 2; }
$l3 = 1;
$t3 = (($l12 & 256) !== 0);
if ($t3) { break 2; }
} while (false);
C3564::f3564($l1, $l4);
$t4 = $l1 + 288; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
$l12 = unpack('P', $__astroCompiler_M, $t4)[1];
C3552::f3552($l1, 109);
$t5 = $l1 + 553; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l5 = ord($__astroCompiler_M[$t5]);
$t6 = $l1 + 553; $t7 = 0; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255);
$l6 = ($l12 & 0xFFFFFFFF);
C3584::f3584(($l2 + 40) & 0xFFFFFFFF, $l1, 132, 100, $l6, ((__shru64($l12, 32)) & 0xFFFFFFFF));
$t8 = $l1 + 553; $t9 = $l5; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255);
$t10 = $l2 + 48; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$t11 = $l2 + 32; $t12 = unpack('P', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
__st64($__astroCompiler_M, $t11, $t12);
$t13 = $l2 + 40; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l2 + 24; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
C3552::f3552($l1, 132);
$t16 = 0 + 1113872; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
$t17 = $l2 + 48; $t18 = unpack('P', $__astroCompiler_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
__st64($__astroCompiler_M, $t17, $t18);
$t19 = 0 + 1113864; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
$t20 = $l2 + 40; $t21 = unpack('P', $__astroCompiler_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
__st64($__astroCompiler_M, $t20, $t21);
$l7 = ($l1 + 320) & 0xFFFFFFFF;
C5931::f5931(($l2 + 16) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
$t22 = $l2 + 20; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l5 = __mul32((unpack('V', $__astroCompiler_M, $t22)[1]), 80);
$t23 = $l2 + 16; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l4 = unpack('V', $__astroCompiler_M, $t23)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t24 = ($l5 === 0);
if ($t24) { break 2; }
$l8 = ($l4 + 8) & 0xFFFFFFFF;
C6162::f6162(($l2 + 8) & 0xFFFFFFFF, $l8);
$t25 = $l2 + 12; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l9 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l2 + 8; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l10 = unpack('V', $__astroCompiler_M, $t26)[1];
C3367::f3367($l2, $l8);
$t27 = $l2; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l8 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l2 + 4; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l11 = unpack('V', $__astroCompiler_M, $t28)[1];
C4274::f4274(($l2 + 68) & 0xFFFFFFFF, ($l2 + 40) & 0xFFFFFFFF, $l10, $l9, $l8, $l11);
do {
$t29 = $l2 + 68; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = ((unpack('V', $__astroCompiler_M, $t29)[1]) === 0);
if ($t30) { break 1; }
$t31 = $l2 + 72; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = $l2 + 76; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = C4275::f4275($l10, $l9, unpack('V', $__astroCompiler_M, $t31)[1], unpack('V', $__astroCompiler_M, $t32)[1], $l8, $l11);
C3573::f3573($l7, $t33);
} while (false);
$l4 = ($l4 + 80) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967216) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t34 = $l2 + 24; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$t35 = $l0 + 8; $t36 = unpack('P', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
$t37 = $l2 + 32; if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
$t38 = $l0 + 16; $t39 = unpack('P', $__astroCompiler_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroCompiler_N) __oob($t38);
__st64($__astroCompiler_M, $t38, $t39);
$t40 = $l0 + 28; $t41 = $l3; if ($t40 < 0 || $t40 + 1 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255);
$t42 = $l0 + 24; $t43 = 4294967295; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l0; $t45 = $l6; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l1 + 548; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = $l0 + 4; $t48 = unpack('V', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
C4276::f4276(($l2 + 40) & 0xFFFFFFFF);
break 2;
} while (false);
$t49 = $l0 + 28; $t50 = 2; if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
