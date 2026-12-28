<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3089 {
public static function f3089($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l5 = ($__astroCompiler_G0 - 96) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$l6 = 255;
do {
do {
do {
do {
do {
do {
$t0 = $l2 & 255;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 4; } elseif ($t0 === 2) { break 2; } elseif ($t0 === 3) { break 5; } elseif ($t0 === 4) { break 3; } elseif ($t0 === 5) { break 3; } elseif ($t0 === 6) { break 3; } elseif ($t0 === 7) { break 3; } else { break 1; }
} while (false);
$t1 = $l3 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l7 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l3 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l8 = unpack('V', $__astroCompiler_M, $t2)[1];
$l9 = 0;
$t3 = $l5 + 56; $t4 = 0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l5 + 76; $t6 = 0; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l5 + 92; $t8 = 0; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l5 + 88; $t10 = ($l8 + $l7) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l5 + 84; $t12 = $l8; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$l10 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l1 = 1;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C2752::f2752(($l5 + 24) & 0xFFFFFFFF, ($l5 + 84) & 0xFFFFFFFF);
do {
do {
$t13 = $l5 + 28; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l6 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = ($l6 === 4294967295);
if ($t14) { break 1; }
$t15 = $l5 + 24; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l2 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = C7077::f7077($l6);
$t17 = $t16;
if ($t17) { break 2; }
$t18 = C7076::f7076($l6);
$t19 = $t18;
if ($t19) { continue 3; }
$l9 = 1;
$l11 = 1;
do {
$t20 = ($l6 < 128);
if ($t20) { break 1; }
$l11 = 2;
$t21 = ($l6 < 2048);
if ($t21) { break 1; }
$l11 = (($l6 < 65536)) ? 3 : 4;
} while (false);
$l10 = ($l1) ? $l10 : $l2;
$l11 = ($l11 + $l2) & 0xFFFFFFFF;
continue 5;
} while (false);
do {
$t22 = ($l1 !== 1);
if ($t22) { break 1; }
C1123::f1123(($l5 + 8) & 0xFFFFFFFF, $l8, $l7, $l10, 1106540);
$t23 = $l5 + 8; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l5 + 12; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
C3090::f3090(unpack('V', $__astroCompiler_M, $t23)[1], unpack('V', $__astroCompiler_M, $t24)[1], ($l5 + 56) & 0xFFFFFFFF, ($l5 + 76) & 0xFFFFFFFF, $l7, $l4);
} while (false);
$t25 = $l5 + 56; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l6 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l5 + 76; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l2 = ($l6) ? $l6 : (unpack('V', $__astroCompiler_M, $t26)[1]);
$t27 = $l2;
if ($t27) { break 3; }
$l6 = 255;
break 9;
} while (false);
$l6 = $l9 & $l1;
$l1 = 0;
$t28 = (($l6 & 1) === 0);
if ($t28) { continue 1; }
C3087::f3087(($l5 + 16) & 0xFFFFFFFF, $l8, $l7, $l10, $l11, 1106556);
$t29 = $l5 + 16; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l5 + 20; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
C3090::f3090(unpack('V', $__astroCompiler_M, $t29)[1], unpack('V', $__astroCompiler_M, $t30)[1], ($l5 + 56) & 0xFFFFFFFF, ($l5 + 76) & 0xFFFFFFFF, $l7, $l4);
$l9 = 1;
$l1 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
break;
}
$t31 = $l4 + 352; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = $l3; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l3 + 4; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$t34 = $l5 + 60; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = $l5 + 80; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
C1105::f1105($l5, unpack('V', $__astroCompiler_M, $t31)[1], unpack('V', $__astroCompiler_M, $t32)[1], unpack('V', $__astroCompiler_M, $t33)[1], $l2, ($l6) ? (((unpack('V', $__astroCompiler_M, $t34)[1]) - $l6) & 0xFFFFFFFF) : (unpack('V', $__astroCompiler_M, $t35)[1]));
$l6 = 5;
$t36 = $l5 + 4; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l2 = unpack('V', $__astroCompiler_M, $t36)[1];
break 5;
} while (false);
$t37 = $l3 + 4; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l6 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l3; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l2 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l3 + 28; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
$t40 = $l5 + 64; $t41 = unpack('P', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
__st64($__astroCompiler_M, $t40, $t41);
$t42 = $l3 + 20; if ($t42 < 0 || $t42 + 8 > $__astroCompiler_N) __oob($t42);
$t43 = $l5 + 56; $t44 = unpack('P', $__astroCompiler_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
__st64($__astroCompiler_M, $t43, $t44);
C3078::f3078(($l5 + 40) & 0xFFFFFFFF, $l1, $l2, $l6, 0, ($l5 + 56) & 0xFFFFFFFF, $l4);
$t45 = $l5 + 44; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l2 = unpack('V', $__astroCompiler_M, $t45)[1];
$l6 = 15;
break 4;
} while (false);
C11753::f11753(1094512, 40, 1106520);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C3091::f3091(($l5 + 32) & 0xFFFFFFFF, $l1, $l3, $l4);
$l6 = 15;
$t46 = $l5 + 36; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$l2 = unpack('V', $__astroCompiler_M, $t46)[1];
break 2;
} while (false);
$l2 = 0;
$t47 = $l3 + 8; if ($t47 < 0 || $t47 + 1 > $__astroCompiler_N) __oob($t47);
$l4 = ord($__astroCompiler_M[$t47]);
$t48 = ($l4 === 64);
if ($t48) { break 1; }
$t49 = $l5 + 56; $t50 = $l4; if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255);
$t51 = $l3 + 9; if ($t51 < 0 || $t51 + 8 > $__astroCompiler_N) __oob($t51);
$t52 = $l5 + 57; $t53 = unpack('P', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroCompiler_N) __oob($t52);
__st64($__astroCompiler_M, $t52, $t53);
$t54 = $l3 + 16; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
$t55 = $l5 + 64; $t56 = unpack('P', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
C3092::f3092(($l5 + 48) & 0xFFFFFFFF, ($l5 + 56) & 0xFFFFFFFF);
$t57 = $l5 + 52; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l2 = unpack('V', $__astroCompiler_M, $t57)[1];
$t58 = $l5 + 48; if ($t58 < 0 || $t58 + 1 > $__astroCompiler_N) __oob($t58);
$l6 = ord($__astroCompiler_M[$t58]);
} while (false);
$t59 = $l0 + 4; $t60 = $l2; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l0; $t62 = $l6; if ($t61 < 0 || $t61 + 1 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255);
$__astroCompiler_G0 = ($l5 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
