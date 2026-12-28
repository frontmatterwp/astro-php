<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2751 {
public static function f2751($l0, $l1, $l2) {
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
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l3 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l3 + 56; $t3 = 0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l3 + 52; $t5 = ($l5 + $l4) & 0xFFFFFFFF; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l3 + 48; $t7 = $l5; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l3 + 44; $t9 = $l4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$__astroCompiler_M[$t8] = chr($t9 & 255); $__astroCompiler_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroCompiler_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroCompiler_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l3 + 40; $t11 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l3 + 32; $t13 = 395136991279; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$l6 = ($l3 + 48) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C2752::f2752(($l3 + 24) & 0xFFFFFFFF, $l6);
$t14 = $l3 + 28; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l7 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = ($l7 === 4294967295);
if ($t15) { break 2; }
$l8 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t16 = ($l8 === 8);
if ($t16) { continue 2; }
$l9 = ((($l3 + 32) & 0xFFFFFFFF) + $l8) & 0xFFFFFFFF;
$l8 = ($l8 + 4) & 0xFFFFFFFF;
$t17 = $l9; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = ((unpack('V', $__astroCompiler_M, $t17)[1]) !== $l7);
if ($t18) { continue 1; }
break;
}
break;
}
C1011::f1011(($l3 + 32) & 0xFFFFFFFF, $l5, $l4);
$t19 = $l3 + 36; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l10 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l3 + 44; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l9 = unpack('V', $__astroCompiler_M, $t20)[1];
$l11 = ($l10 + $l9) & 0xFFFFFFFF;
$l12 = ($l3 + 52) & 0xFFFFFFFF;
$t21 = $l3 + 56; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$l13 = ord($__astroCompiler_M[$t21]);
$l7 = ($l13 + 4294967295) & 0xFFFFFFFF;
$l14 = ($l12 + $l7) & 0xFFFFFFFF;
$t22 = $l3 + 48; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l8 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l3 + 40; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l6 = unpack('V', $__astroCompiler_M, $t23)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t24 = ($l8 < $l9);
if ($t24) { break 2; }
$t25 = ($l8 > $l6);
if ($t25) { break 2; }
$t26 = $l14; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
C11818::f11818(($l3 + 16) & 0xFFFFFFFF, ord($__astroCompiler_M[$t26]), $l11, ($l8 - $l9) & 0xFFFFFFFF);
$t27 = $l3 + 16; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = ((unpack('V', $__astroCompiler_M, $t27)[1]) !== 1);
if ($t28) { break 2; }
do {
$t29 = $l3 + 20; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l8 = ((unpack('V', $__astroCompiler_M, $t29)[1]) + $l9) & 0xFFFFFFFF;
$t30 = ($l8 < $l7);
if ($t30) { break 1; }
$l15 = ($l8 - $l7) & 0xFFFFFFFF;
$l16 = ($l15 + $l13) & 0xFFFFFFFF;
$t31 = ($l16 < $l15);
if ($t31) { break 1; }
$t32 = ($l16 > $l6);
if ($t32) { break 1; }
$t33 = C11702::f11702(($l10 + $l15) & 0xFFFFFFFF, $l12, $l13);
$t34 = $t33;
if ($t34) { break 1; }
$l7 = 4;
do {
do {
$l8 = ($l5 + $l16) & 0xFFFFFFFF;
$l9 = ($l4 - $l16) & 0xFFFFFFFF;
$t35 = C716::f716($l8, $l9, 1097416, 3);
$t36 = ($t35 === 0);
if ($t36) { break 1; }
$l6 = 1097434;
break 2;
} while (false);
do {
$t37 = C716::f716($l8, $l9, 1097419, 3);
$t38 = ($t37 === 0);
if ($t38) { break 1; }
$l6 = 1097430;
break 2;
} while (false);
$l6 = 1097427;
do {
$t39 = C716::f716($l8, $l9, 1097422, 2);
$t40 = ($t39 === 0);
if ($t40) { break 1; }
$l7 = 3;
break 2;
} while (false);
$l7 = 3;
$t41 = C716::f716($l8, $l9, 1097424, 3);
$t42 = ($t41 === 0);
if ($t42) { break 4; }
} while (false);
do {
$t43 = $l0; if ($t43 < 0 || $t43 + 1 > $__astroCompiler_N) __oob($t43);
$t44 = ord($__astroCompiler_M[$t43]);
if ($t44) { break 1; }
$t45 = $l2 + 352; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l8 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = $l3 + 44; $t47 = $l7; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l3 + 40; $t49 = $l6; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l3 + 36; $t51 = $l15; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l3 + 32; $t53 = $l5; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
C1148::f1148(($l3 + 8) & 0xFFFFFFFF, $l8, ($l3 + 32) & 0xFFFFFFFF);
$t54 = $l3 + 12; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$l15 = unpack('V', $__astroCompiler_M, $t54)[1];
$t55 = $l3 + 8; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$l5 = unpack('V', $__astroCompiler_M, $t55)[1];
} while (false);
$t56 = $l1 + 16; $t57 = 0; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l1 + 8; $t59 = $l5; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l1 + 12; $t61 = $l15; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
break 3;
} while (false);
$t62 = $l3 + 48; $t63 = $l8; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
