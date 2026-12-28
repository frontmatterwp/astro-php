<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11845 {
public static function f11845($l0, $l1, $l2) {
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
$l17 = 0;
$l3 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$l4 = 1;
do {
$t0 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l2 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l6 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l6 + 16; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l7 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = (__indirect($l7, 'I32,I32->I32'))($l5, 34);
$t4 = $t3;
if ($t4) { break 1; }
do {
do {
do {
do {
$t5 = $l1;
if ($t5) { break 1; }
$l8 = 0;
$l2 = 0;
break 2;
} while (false);
$l9 = (0 - $l1) & 0xFFFFFFFF;
$l8 = 0;
$l10 = 0;
$l11 = $l1;
$l12 = $l0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l13 = ($l12 + $l11) & 0xFFFFFFFF;
$l2 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l14 = ($l12 + $l2) & 0xFFFFFFFF;
$t6 = $l14; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l15 = ord($__astroCompiler_M[$t6]);
$t7 = (((($l15 + 4294967169) & 0xFFFFFFFF) & 255) < 161);
if ($t7) { break 2; }
$t8 = ($l15 === 34);
if ($t8) { break 2; }
$t9 = ($l15 === 92);
if ($t9) { break 2; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t10 = ($l11 !== $l2);
if ($t10) { continue 1; }
break;
}
$l2 = ($l10 + $l11) & 0xFFFFFFFF;
break 3;
} while (false);
$l12 = ($l14 + 1) & 0xFFFFFFFF;
do {
do {
$t11 = $l14; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l15 = __s8_32(ord($__astroCompiler_M[$t11]));
$t12 = (__s32($l15) <= __s32(4294967295));
if ($t12) { break 1; }
$l15 = $l15 & 255;
break 2;
} while (false);
$t13 = $l12; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l11 = (ord($__astroCompiler_M[$t13])) & 63;
$l16 = $l15 & 31;
$l12 = ($l14 + 2) & 0xFFFFFFFF;
do {
$t14 = ($l15 > 4294967263);
if ($t14) { break 1; }
$l15 = (($l16 << (6 & 31)) & 0xFFFFFFFF) | $l11;
break 2;
} while (false);
$t15 = $l12; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l11 = (($l11 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroCompiler_M[$t15])) & 63);
$l12 = ($l14 + 3) & 0xFFFFFFFF;
do {
$t16 = ($l15 >= 4294967280);
if ($t16) { break 1; }
$l15 = $l11 | (($l16 << (12 & 31)) & 0xFFFFFFFF);
break 2;
} while (false);
$t17 = $l12; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l15 = ((($l11 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroCompiler_M[$t17])) & 63)) | ((($l16 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
$l12 = ($l14 + 4) & 0xFFFFFFFF;
} while (false);
C11774::f11774($l3, $l15, 0, 1);
do {
$t18 = $l3 + 13; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$l14 = ord($__astroCompiler_M[$t18]);
$t19 = $l3 + 12; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$l16 = ord($__astroCompiler_M[$t19]);
$l17 = ($l14 - $l16) & 0xFFFFFFFF;
$t20 = (($l17 & 255) === 1);
if ($t20) { break 1; }
do {
do {
$l11 = ($l10 + $l2) & 0xFFFFFFFF;
$t21 = ($l8 > $l11);
if ($t21) { break 1; }
$t22 = ($l11 > $l1);
if ($t22) { break 1; }
do {
$t23 = ($l8 === $l1);
if ($t23) { break 1; }
do {
$t24 = ($l8 === 0);
if ($t24) { break 1; }
$t25 = (($l0 + $l8) & 0xFFFFFFFF); if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$t26 = (__s32((__s8_32(ord($__astroCompiler_M[$t25])))) <= __s32(4294967231));
if ($t26) { break 3; }
} while (false);
$t27 = ((($l11 + $l9) & 0xFFFFFFFF) === 0);
if ($t27) { break 1; }
$t28 = (((($l0 + $l10) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF); if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = (__s32((__s8_32(ord($__astroCompiler_M[$t28])))) <= __s32(4294967231));
if ($t29) { break 2; }
} while (false);
$t30 = $l6 + 12; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l11 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = (__indirect($l11, 'I32,I32,I32->I32'))($l5, ($l0 + $l8) & 0xFFFFFFFF, ((($l10 - $l8) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF);
$t32 = ($t31 === 0);
if ($t32) { break 2; }
break 8;
} while (false);
C11805::f11805($l0, $l1, $l8, $l11, 1280124);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t33 = ($l14 < 129);
if ($t33) { break 1; }
$t34 = $l3; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = (__indirect($l7, 'I32,I32->I32'))($l5, unpack('V', $__astroCompiler_M, $t34)[1]);
$t36 = $t35;
if ($t36) { break 8; }
break 2;
} while (false);
$t37 = (__indirect($l11, 'I32,I32,I32->I32'))($l5, ($l3 + $l16) & 0xFFFFFFFF, $l17);
$t38 = $t37;
if ($t38) { break 7; }
} while (false);
do {
do {
$t39 = ($l15 >= 128);
if ($t39) { break 1; }
$l14 = 1;
break 2;
} while (false);
do {
$t40 = ($l15 >= 2048);
if ($t40) { break 1; }
$l14 = 2;
break 2;
} while (false);
$l14 = (($l15 < 65536)) ? 3 : 4;
} while (false);
$l8 = ((($l14 + $l10) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF;
} while (false);
do {
do {
$t41 = ($l15 >= 128);
if ($t41) { break 1; }
$l15 = 1;
break 2;
} while (false);
do {
$t42 = ($l15 >= 2048);
if ($t42) { break 1; }
$l15 = 2;
break 2;
} while (false);
$l15 = (($l15 < 65536)) ? 3 : 4;
} while (false);
$l15 = ($l15 + $l10) & 0xFFFFFFFF;
$l10 = ($l15 + $l2) & 0xFFFFFFFF;
$l11 = ($l13 - $l12) & 0xFFFFFFFF;
$t43 = $l11;
if ($t43) { continue 1; }
break;
}
$l2 = ($l15 + $l2) & 0xFFFFFFFF;
} while (false);
$t44 = ($l8 > $l2);
if ($t44) { break 2; }
$t45 = ($l2 > $l1);
if ($t45) { break 2; }
$t46 = ($l8 === $l1);
if ($t46) { break 1; }
do {
$t47 = ($l8 === 0);
if ($t47) { break 1; }
$t48 = (($l0 + $l8) & 0xFFFFFFFF); if ($t48 < 0 || $t48 + 1 > $__astroCompiler_N) __oob($t48);
$t49 = (__s32((__s8_32(ord($__astroCompiler_M[$t48])))) <= __s32(4294967231));
if ($t49) { break 3; }
} while (false);
$t50 = ($l2 === $l1);
if ($t50) { break 1; }
$t51 = (($l0 + $l2) & 0xFFFFFFFF); if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$t52 = (__s32((__s8_32(ord($__astroCompiler_M[$t51])))) < __s32(4294967232));
if ($t52) { break 2; }
} while (false);
$t53 = $l6 + 12; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = (__indirect(unpack('V', $__astroCompiler_M, $t53)[1], 'I32,I32,I32->I32'))($l5, ($l0 + $l8) & 0xFFFFFFFF, ($l2 - $l8) & 0xFFFFFFFF);
$t55 = $t54;
if ($t55) { break 3; }
$t56 = (__indirect($l7, 'I32,I32->I32'))($l5, 34);
$l4 = $t56;
break 3;
} while (false);
C11805::f11805($l0, $l1, $l8, $l2, 1280140);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 1;
} while (false);
$__astroCompiler_G0 = ($l3 + 16) & 0xFFFFFFFF;
return $l4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
