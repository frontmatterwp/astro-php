<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1629 {
public static function f1629($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
$t0 = $l0 + 112; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l4 = ord($__astroCompiler_M[$t0]);
$t1 = ($l4 === 0);
if ($t1) { break 1; }
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t2 = $l1; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l5 = ord($__astroCompiler_M[$t2]);
$t3 = ($l5 + 4294967287) & 0xFFFFFFFF;
if ($t3 === 0) { break 2; } elseif ($t3 === 1) { break 10; } elseif ($t3 === 2) { break 5; } elseif ($t3 === 3) { break 3; } elseif ($t3 === 4) { break 10; } elseif ($t3 === 5) { break 10; } elseif ($t3 === 6) { break 4; } else { break 1; }
} while (false);
$t4 = ((($l5 + 4294967248) & 0xFFFFFFFF) < 3);
if ($t4) { break 5; }
$t5 = ($l5 !== 27);
if ($t5) { break 9; }
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l4 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = C2887::f2887($l0, unpack('V', $__astroCompiler_M, $t7)[1], unpack('V', $__astroCompiler_M, $t8)[1], $l2);
$l5 = $t9;
$l4 = ($l5) ? 7 : 4294967295;
break 6;
} while (false);
$t10 = $l0 + 48; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = (unpack('V', $__astroCompiler_M, $t10)[1]); $t12 = 1; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255);
break 8;
} while (false);
$l4 = 255;
$l5 = 0;
$t13 = $l0 + 100; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = (unpack('V', $__astroCompiler_M, $t13)[1]); if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = ((ord($__astroCompiler_M[$t14])) !== 1);
if ($t15) { break 4; }
$t16 = $l1 + 4; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l6 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l6 + 8; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$t18 = ((ord($__astroCompiler_M[$t17])) < 48);
if ($t18) { break 4; }
$l7 = ($l6 + 8) & 0xFFFFFFFF;
$t19 = C6157::f6157($l7);
$t20 = $t19; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = ((ord($__astroCompiler_M[$t20])) !== 9);
if ($t21) { break 4; }
$t22 = $l2 + 352; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
C2619::f2619(($l3 + 32) & 0xFFFFFFFF, $l7, unpack('V', $__astroCompiler_M, $t22)[1]);
$t23 = $l3 + 32; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$l4 = ord($__astroCompiler_M[$t23]);
$t24 = ($l4 <= 47);
if ($t24) { break 5; }
$t25 = $l3 + 36; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l5 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l3 + 84; $t27 = $l4; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255);
$t28 = $l3 + 88; $t29 = $l5; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
C2892::f2892(($l3 + 24) & 0xFFFFFFFF, $l0, ($l3 + 84) & 0xFFFFFFFF, ($l6 + 16) & 0xFFFFFFFF, $l2);
$t30 = $l3 + 28; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l5 = unpack('V', $__astroCompiler_M, $t30)[1];
$t31 = $l3 + 24; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$l4 = ord($__astroCompiler_M[$t31]);
break 4;
} while (false);
$l4 = 255;
$l5 = 0;
$t32 = $l0 + 100; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = (unpack('V', $__astroCompiler_M, $t32)[1]); if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$t34 = ((ord($__astroCompiler_M[$t33])) !== 1);
if ($t34) { break 3; }
$t35 = $l1 + 4; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l6 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l6 + 8; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$t37 = ((ord($__astroCompiler_M[$t36])) < 48);
if ($t37) { break 3; }
C2892::f2892(($l3 + 64) & 0xFFFFFFFF, $l0, ($l6 + 8) & 0xFFFFFFFF, 0, $l2);
$l4 = 255;
do {
$t38 = $l3 + 64; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$l5 = ord($__astroCompiler_M[$t38]);
$t39 = ($l5 !== 255);
if ($t39) { break 1; }
break 4;
} while (false);
$t40 = $l3 + 68; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l4 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l6 + 24; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = $l2 + 352; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
C1137::f1137(($l3 + 108) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t41)[1]) + 1) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t42)[1]);
$t43 = $l2 + 352; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
C2471::f2471(($l3 + 56) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t43)[1], 0, 0);
$t44 = $l3 + 60; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
C2734::f2734(($l3 + 108) & 0xFFFFFFFF, 27, unpack('V', $__astroCompiler_M, $t44)[1]);
$t45 = $l2 + 352; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = $l6 + 32; $t47 = unpack('V', $__astroCompiler_M, $t45)[1]; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l6 + 24; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l7 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = $l6 + 24; $t50 = 0; if ($t49 < 0 || $t49 + 8 > $__astroCompiler_N) __oob($t49);
__st64($__astroCompiler_M, $t49, $t50);
$t51 = $l6 + 20; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l0 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = $l6 + 20; $t53 = 4; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
C1433::f1433(($l3 + 108) & 0xFFFFFFFF, $l0, ($l0 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l3);
$t54 = C1098::f1098(1098253, 4);
$l0 = $t54;
$t55 = $l3 + 104; $t56 = 4294967295; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l3 + 100; $t58 = $l0; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l3 + 96; $t60 = 4; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l3 + 92; $t62 = 1098253; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l3 + 84; $t64 = 0; if ($t63 < 0 || $t63 + 8 > $__astroCompiler_N) __oob($t63);
__st64($__astroCompiler_M, $t63, $t64);
$t65 = $l2 + 352; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
C2472::f2472(($l3 + 48) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t65)[1], 0, 0, $l5, $l4, ($l3 + 84) & 0xFFFFFFFF, 0);
$t66 = $l2 + 352; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$t67 = $l6; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$t68 = $l6 + 4; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$t69 = $l3 + 52; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
C1096::f1096(($l3 + 40) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t66)[1], unpack('V', $__astroCompiler_M, $t67)[1], unpack('V', $__astroCompiler_M, $t68)[1], 49, unpack('V', $__astroCompiler_M, $t69)[1], ($l3 + 108) & 0xFFFFFFFF);
$t70 = $l3 + 44; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l5 = unpack('V', $__astroCompiler_M, $t70)[1];
$l4 = 15;
break 3;
} while (false);
$t71 = ($l4 !== 2);
if ($t71) { break 5; }
$t72 = $l1 + 4; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$t73 = (unpack('V', $__astroCompiler_M, $t72)[1]) + 33; if ($t73 < 0 || $t73 + 1 > $__astroCompiler_N) __oob($t73);
$t74 = ((ord($__astroCompiler_M[$t73])) !== 1);
if ($t74) { break 5; }
$t75 = C2891::f2891($l2);
$t76 = ($t75 === 0);
if ($t76) { break 5; }
$t77 = $l2 + 352; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
C2616::f2616(($l3 + 16) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t77)[1]);
$t78 = $l3 + 16; if ($t78 < 0 || $t78 + 1 > $__astroCompiler_N) __oob($t78);
$t79 = $l3 + 20; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
C2927::f2927(($l3 + 8) & 0xFFFFFFFF, ord($__astroCompiler_M[$t78]), unpack('V', $__astroCompiler_M, $t79)[1], $l2);
$l4 = 15;
$t80 = $l3 + 12; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$l5 = unpack('V', $__astroCompiler_M, $t80)[1];
break 4;
} while (false);
C2892::f2892(($l3 + 72) & 0xFFFFFFFF, $l0, $l1, 0, $l2);
$t81 = $l3 + 76; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l5 = unpack('V', $__astroCompiler_M, $t81)[1];
$t82 = $l3 + 72; if ($t82 < 0 || $t82 + 1 > $__astroCompiler_N) __oob($t82);
$l4 = ord($__astroCompiler_M[$t82]);
} while (false);
$t83 = (($l4 & 255) !== 255);
if ($t83) { break 2; }
break 3;
} while (false);
C11813::f11813(1097148, 43, ($l3 + 127) & 0xFFFFFFFF, 1097208, 1100164);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t84 = $l1; $t85 = $l4; if ($t84 < 0 || $t84 + 1 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255);
$t86 = $l1 + 4; $t87 = $l5; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
