<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11479 {
public static function f11479($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1 + 20; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$l5 = ($l4 + 1) & 0xFFFFFFFF;
$t1 = $l1 + 20; $t2 = $l5; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l1 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = unpack('V', $__astroCompiler_M, $t4)[1];
$l8 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$l9 = ($l4 + $l8) & 0xFFFFFFFF;
$t5 = ((($l9 + 1) & 0xFFFFFFFF) >= $l7);
if ($t5) { break 1; }
$l10 = 1;
do {
do {
do {
do {
do {
do {
$t6 = C11454::f11454($l1);
$t7 = ($t6 & 255) + 1226328; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ord($__astroCompiler_M[$t7]);
if ($t8 === 0) { break 2; } elseif ($t8 === 1) { break 5; } elseif ($t8 === 2) { break 6; } elseif ($t8 === 3) { break 1; } elseif ($t8 === 4) { break 4; } elseif ($t8 === 5) { break 3; } elseif ($t8 === 6) { break 9; } else { break 2; }
} while (false);
$t9 = $l1 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C11439::f11439(($l3 + 32) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t9)[1]) + $l5) & 0xFFFFFFFF, $l8);
$l1 = 29;
$t10 = $l3 + 36; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l8 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l3 + 32; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l9 = unpack('V', $__astroCompiler_M, $t11)[1];
break 7;
} while (false);
$t12 = $l2;
if ($t12) { break 7; }
$t13 = $l1 + 20; $t14 = ($l9 + 2) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l1 + 12; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C11439::f11439($l3, ((unpack('V', $__astroCompiler_M, $t15)[1]) + $l5) & 0xFFFFFFFF, $l8);
$l1 = 6;
$t16 = $l3 + 4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l8 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l3; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l9 = unpack('V', $__astroCompiler_M, $t17)[1];
break 6;
} while (false);
$l10 = 4294967295;
} while (false);
$l6 = ($l10 + $l6) & 0xFFFFFFFF;
$t18 = $l1 + 24; $t19 = $l6; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
break 5;
} while (false);
$t20 = ($l2 === 0);
if ($t20) { break 4; }
$t21 = $l1 + 20; $t22 = ($l9 + 2) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l1 + 12; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
C11439::f11439(($l3 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t23)[1]) + $l5) & 0xFFFFFFFF, $l8);
$l1 = 6;
$t24 = $l3 + 12; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l8 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l3 + 8; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l9 = unpack('V', $__astroCompiler_M, $t25)[1];
break 3;
} while (false);
$t26 = $l1 + 12; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
C11484::f11484(($l3 + 52) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t26)[1]) + $l5) & 0xFFFFFFFF, $l8);
$l8 = ($l9 + 1) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
$t27 = ($l8 >= $l7);
if ($t27) { break 1; }
$l10 = 1;
do {
do {
do {
do {
do {
do {
do {
$t28 = C11454::f11454($l1);
$l9 = $t28;
$t29 = ($l9 & 255) + 1226584; if ($t29 < 0 || $t29 + 1 > $__astroCompiler_N) __oob($t29);
$t30 = ord($__astroCompiler_M[$t29]);
if ($t30 === 0) { break 1; } elseif ($t30 === 1) { break 7; } elseif ($t30 === 2) { break 2; } elseif ($t30 === 3) { break 9; } elseif ($t30 === 4) { break 3; } elseif ($t30 === 5) { break 5; } elseif ($t30 === 6) { break 4; } elseif ($t30 === 7) { break 6; } else { break 1; }
} while (false);
$t31 = $l3 + 60; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = $l3 + 72; $t33 = unpack('V', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l3 + 52; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$t35 = $l3 + 64; $t36 = unpack('P', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
C11485::f11485(($l3 + 16) & 0xFFFFFFFF, ($l3 + 64) & 0xFFFFFFFF);
$t37 = $l3 + 16; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l9 = unpack('V', $__astroCompiler_M, $t37)[1];
$l1 = 29;
$l8 = 4294967295;
break 13;
} while (false);
$t38 = $l1 + 20; $t39 = ($l8 + 1) & 0xFFFFFFFF; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = ($l2 === 0);
if ($t40) { break 8; }
break 6;
} while (false);
$t41 = $l1 + 20; $t42 = ($l8 + 1) & 0xFFFFFFFF; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
C11431::f11431(($l3 + 52) & 0xFFFFFFFF, 1232106, 1232109);
break 8;
} while (false);
$l10 = 4294967295;
} while (false);
$t43 = $l1 + 24; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = $l1 + 24; $t45 = ((unpack('V', $__astroCompiler_M, $t43)[1]) + $l10) & 0xFFFFFFFF; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
} while (false);
$t46 = $l1 + 20; $t47 = ($l8 + 1) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
break 4;
} while (false);
$t48 = $l1 + 20; $t49 = ($l8 + 1) & 0xFFFFFFFF; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l2;
if ($t50) { break 3; }
} while (false);
$t51 = $l3 + 60; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = $l3 + 72; $t53 = unpack('V', $__astroCompiler_M, $t51)[1]; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l3 + 52; if ($t54 < 0 || $t54 + 8 > $__astroCompiler_N) __oob($t54);
$t55 = $l3 + 64; $t56 = unpack('P', $__astroCompiler_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroCompiler_N) __oob($t55);
__st64($__astroCompiler_M, $t55, $t56);
C11485::f11485(($l3 + 24) & 0xFFFFFFFF, ($l3 + 64) & 0xFFFFFFFF);
$t57 = $l3 + 24; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$l9 = unpack('V', $__astroCompiler_M, $t57)[1];
$l1 = 6;
$l8 = 4294967295;
break 6;
} while (false);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$t58 = $l1 + 20; $t59 = $l8; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = ($l8 >= $l7);
if ($t60) { break 2; }
do {
do {
$t61 = C11454::f11454($l1);
$l8 = $t61 & 255;
$t62 = ($l8 > 13);
if ($t62) { break 1; }
$t63 = ((1 << ($l8 & 31)) & 0xFFFFFFFF) & 13312;
if ($t63) { break 2; }
} while (false);
C11486::f11486($l1, ($l3 + 52) & 0xFFFFFFFF);
break 3;
} while (false);
C11453::f11453($l1);
break 2;
} while (false);
C3077::f3077(($l3 + 52) & 0xFFFFFFFF, $l9);
} while (false);
$t64 = $l1 + 16; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$l7 = unpack('V', $__astroCompiler_M, $t64)[1];
$t65 = $l1 + 20; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$l8 = unpack('V', $__astroCompiler_M, $t65)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t66 = $l1 + 12; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
C11439::f11439(($l3 + 40) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t66)[1]) + $l5) & 0xFFFFFFFF, $l8);
$l1 = 6;
$t67 = $l3 + 44; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$l8 = unpack('V', $__astroCompiler_M, $t67)[1];
$t68 = $l3 + 40; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l9 = unpack('V', $__astroCompiler_M, $t68)[1];
} while (false);
$t69 = $l0 + 8; $t70 = $l8; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l0 + 4; $t72 = $l9; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l0; $t74 = $l1; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$__astroCompiler_M[$t73] = chr($t74 & 255); $__astroCompiler_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroCompiler_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroCompiler_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$__astroCompiler_G0 = ($l3 + 80) & 0xFFFFFFFF;
return;
} while (false);
$t75 = $l1 + 20; $t76 = ($l9 + 2) & 0xFFFFFFFF; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
