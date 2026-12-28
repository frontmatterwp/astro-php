<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11539 {
public static function f11539($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l5 + 32; $t1 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 28; $t3 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l5 + 36; $t5 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$__astroCompiler_M[$t4] = chr($t5 & 255); $__astroCompiler_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroCompiler_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroCompiler_M[$t4 + 3] = chr(($t5 >> 24) & 255);
do {
do {
do {
do {
do {
do {
do {
do {
$t6 = C11588::f11588(1);
$t7 = $t6 & 255;
if ($t7 === 0) { break 3; } elseif ($t7 === 1) { break 2; } elseif ($t7 === 2) { break 1; } else { break 2; }
} while (false);
do {
$t8 = 0 + 1280560; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l6 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = (__s32($l6) > __s32(4294967295));
if ($t9) { break 1; }
C11548::f11548(($l5 + 56) & 0xFFFFFFFF, ($l5 + 79) & 0xFFFFFFFF, 1234845, 115);
C9493::f9493(($l5 + 56) & 0xFFFFFFFF);
break 8;
} while (false);
$l7 = ($l6 + 1) & 0xFFFFFFFF;
$t10 = (__s32($l7) < __s32($l6));
if ($t10) { break 5; }
$t11 = 0 + 1280560; $t12 = $l7; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = 0 + 1280564; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = ((unpack('V', $__astroCompiler_M, $t13)[1]) === 0);
if ($t14) { break 3; }
$t15 = $l1 + 20; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
(__indirect(unpack('V', $__astroCompiler_M, $t15)[1], 'I32,I32->'))(($l5 + 16) & 0xFFFFFFFF, $l0);
$t16 = $l5 + 69; $t17 = $l4; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255);
$t18 = $l5 + 68; $t19 = $l3; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255);
$t20 = $l5 + 64; $t21 = $l2; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l5 + 16; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = $l5 + 56; $t24 = unpack('P', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$t25 = 0 + 1280564; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = 0 + 1280568; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = (unpack('V', $__astroCompiler_M, $t26)[1]) + 20; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
(__indirect(unpack('V', $__astroCompiler_M, $t27)[1], 'I32,I32->'))(unpack('V', $__astroCompiler_M, $t25)[1], ($l5 + 56) & 0xFFFFFFFF);
break 4;
} while (false);
$t28 = $l1 + 24; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
(__indirect(unpack('V', $__astroCompiler_M, $t28)[1], 'I32,I32->'))($l5, $l0);
$t29 = $l5 + 4; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l5; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l1 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l5 + 44; $t32 = ($l1) ? (unpack('V', $__astroCompiler_M, $t29)[1]) : 0; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l5 + 40; $t34 = ($l1) ? $l1 : 1; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l5 + 64; $t36 = (375 << (32 & 63)) | ((($l5 + 40) & 0xFFFFFFFF)); if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
$t37 = $l5 + 56; $t38 = (376 << (32 & 63)) | ((($l5 + 36) & 0xFFFFFFFF)); if ($t37 < 0 || $t37 + 8 > $__astroCompiler_N) __oob($t37);
__st64($__astroCompiler_M, $t37, $t38);
C11548::f11548(($l5 + 48) & 0xFFFFFFFF, ($l5 + 79) & 0xFFFFFFFF, 1078833, ($l5 + 56) & 0xFFFFFFFF);
C9493::f9493(($l5 + 48) & 0xFFFFFFFF);
break 6;
} while (false);
$t39 = $l5 + 64; $t40 = (377 << (32 & 63)) | ((($l5 + 28) & 0xFFFFFFFF)); if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
$t41 = $l5 + 56; $t42 = (376 << (32 & 63)) | ((($l5 + 36) & 0xFFFFFFFF)); if ($t41 < 0 || $t41 + 8 > $__astroCompiler_N) __oob($t41);
__st64($__astroCompiler_M, $t41, $t42);
C11548::f11548(($l5 + 48) & 0xFFFFFFFF, ($l5 + 79) & 0xFFFFFFFF, 1078943, ($l5 + 56) & 0xFFFFFFFF);
C9493::f9493(($l5 + 48) & 0xFFFFFFFF);
break 5;
} while (false);
$t43 = $l1 + 20; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
(__indirect(unpack('V', $__astroCompiler_M, $t43)[1], 'I32,I32->'))(($l5 + 8) & 0xFFFFFFFF, $l0);
$t44 = $l5 + 69; $t45 = $l4; if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255);
$t46 = $l5 + 68; $t47 = $l3; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255);
$t48 = $l5 + 64; $t49 = $l2; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l5 + 8; if ($t50 < 0 || $t50 + 8 > $__astroCompiler_N) __oob($t50);
$t51 = $l5 + 56; $t52 = unpack('P', $__astroCompiler_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
__st64($__astroCompiler_M, $t51, $t52);
C11549::f11549(($l5 + 56) & 0xFFFFFFFF);
} while (false);
$t53 = 0 + 1280560; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$l2 = unpack('V', $__astroCompiler_M, $t53)[1];
$t54 = 0 + 1280560; $t55 = ($l2 + 4294967295) & 0xFFFFFFFF; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = (__s32($l2) <= __s32(0));
if ($t56) { break 2; }
$t57 = 0 + 1280520; $t58 = 0; if ($t57 < 0 || $t57 + 1 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255);
do {
$t59 = $l3;
if ($t59) { break 1; }
C11548::f11548(($l5 + 56) & 0xFFFFFFFF, ($l5 + 79) & 0xFFFFFFFF, 1235332, 91);
C9493::f9493(($l5 + 56) & 0xFFFFFFFF);
break 4;
} while (false);
C11550::f11550($l0, $l1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11812::f11812(1234902, 28, 1234932);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11769::f11769(1235956, 77, 1235996);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11543::f11543();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
