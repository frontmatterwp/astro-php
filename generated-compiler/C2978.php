<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2978 {
public static function f2978($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l6 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$t0 = $l6 + 56; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 52; $t3 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$l7 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
$t4 = $l3; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l8 = ((ord($__astroCompiler_M[$t4])) + 4294967289) & 0xFFFFFFFF;
$t5 = ((($l8 << (6 & 31)) & 0xFFFFFFFF) | (($l8 & 252) >> (2 & 31))) & 255;
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 5; } elseif ($t5 === 3) { break 3; } else { break 8; }
} while (false);
$t6 = $l3 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l3 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l3 + 12; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ((unpack('V', $__astroCompiler_M, $t7)[1]) === 0);
if ($t8) { break 7; }
$t9 = $l3 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = (unpack('V', $__astroCompiler_M, $t9)[1]); if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l7 = (int)((((((ord($__astroCompiler_M[$t10])) + 4294967231) & 0xFFFFFFFF) & 255) < 26));
break 7;
} while (false);
$t11 = $l3 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = C6167::f6167(unpack('V', $__astroCompiler_M, $t11)[1]);
$l7 = $t12;
$t13 = $l7;
if ($t13) { break 2; }
} while (false);
$t14 = ($l4 === 0);
if ($t14) { break 3; }
break 4;
} while (false);
$t15 = $l7; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$l8 = ord($__astroCompiler_M[$t15]);
$l7 = (int)(($l8 !== 11));
$t16 = $l4;
if ($t16) { break 4; }
$t17 = ($l8 !== 11);
if ($t17) { break 2; }
break 4;
} while (false);
do {
$t18 = $l3 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l8 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l8 + 8; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$l9 = ord($__astroCompiler_M[$t19]);
$t20 = ((($l9 + 4294967248) & 0xFFFFFFFF) < 2);
if ($t20) { break 1; }
$t21 = ($l9 !== 7);
if ($t21) { break 4; }
} while (false);
C6306::f6306(($l6 + 40) & 0xFFFFFFFF, ($l8 + 8) & 0xFFFFFFFF);
$t22 = $l8 + 24; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$t23 = ((unpack('V', $__astroCompiler_M, $t22)[1]) === 0);
if ($t23) { break 3; }
$t24 = $l8 + 20; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l8 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l8; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$t26 = ((ord($__astroCompiler_M[$t25])) === 64);
if ($t26) { break 3; }
$t27 = $l6 + 40; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = $l6 + 44; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = $l5 + 96; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l5 + 100; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
C7106::f7106(($l6 + 32) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t27)[1], unpack('V', $__astroCompiler_M, $t28)[1], unpack('V', $__astroCompiler_M, $t29)[1], unpack('V', $__astroCompiler_M, $t30)[1]);
$t31 = $l6 + 32; if ($t31 < 0 || $t31 + 8 > $__astroCompiler_N) __oob($t31);
$t32 = $l6 + 72; $t33 = unpack('P', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
__st64($__astroCompiler_M, $t32, $t33);
$t34 = $l6 + 92; $t35 = 10; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l6 + 84; $t37 = 10; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l6 + 88; $t39 = ($l6 + 72) & 0xFFFFFFFF; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l6 + 80; $t41 = ($l6 + 52) & 0xFFFFFFFF; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
C1066::f1066(($l6 + 60) & 0xFFFFFFFF, 1048818, ($l6 + 80) & 0xFFFFFFFF);
$t42 = $l6 + 64; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = $l6 + 68; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = C2978::f2978($l0, unpack('V', $__astroCompiler_M, $t42)[1], unpack('V', $__astroCompiler_M, $t43)[1], $l8, 0, $l5);
$l7 = $t44;
C20::f20(($l6 + 60) & 0xFFFFFFFF);
$t45 = $l4;
if ($t45) { break 3; }
$t46 = ($l7 === 0);
if ($t46) { break 3; }
} while (false);
$t47 = $l5 + 352; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l7 = unpack('V', $__astroCompiler_M, $t47)[1];
C2474::f2474(($l6 + 24) & 0xFFFFFFFF, $l1, $l2, $l7);
$t48 = $l6 + 24; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = $l6 + 28; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = C2977::f2977($l0, unpack('V', $__astroCompiler_M, $t48)[1], unpack('V', $__astroCompiler_M, $t49)[1], $l5);
$l2 = $t50;
$t51 = $l5 + 352; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
C2616::f2616(($l6 + 16) & 0xFFFFFFFF, $l3, unpack('V', $__astroCompiler_M, $t51)[1]);
$t52 = $l6 + 16; if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
$t53 = $l6 + 20; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
C1394::f1394(($l6 + 8) & 0xFFFFFFFF, $l7, 0, 0, 0, $l2, ord($__astroCompiler_M[$t52]), unpack('V', $__astroCompiler_M, $t53)[1]);
$t54 = $l6 + 12; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = $l3 + 4; $t56 = unpack('V', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l3; $t58 = 12; if ($t57 < 0 || $t57 + 1 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255);
} while (false);
$l7 = 1;
} while (false);
$__astroCompiler_G0 = ($l6 + 96) & 0xFFFFFFFF;
return $l7;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
