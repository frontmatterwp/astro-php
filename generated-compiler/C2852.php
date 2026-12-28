<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2852 {
public static function f2852($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 160) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 17);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l4 + 98; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ord($__astroCompiler_M[$t3]);
if ($t4) { break 5; }
$l5 = ($l0 + 36) & 0xFFFFFFFF;
$t5 = $l0 + 36; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = (unpack('V', $__astroCompiler_M, $t5)[1]) + 85; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) === 0);
if ($t7) { break 4; }
C2849::f2849($l0, $l4, $l2);
$t8 = $l0 + 20; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l0 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l4 = ((unpack('V', $__astroCompiler_M, $t8)[1]) + (unpack('V', $__astroCompiler_M, $t9)[1])) & 0xFFFFFFFF;
do {
$t10 = $l0 + 36; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l6 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l6; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = ((unpack('V', $__astroCompiler_M, $t11)[1]) === 4294967295);
if ($t12) { break 1; }
$t13 = $l6 + 8; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l4 = ((unpack('V', $__astroCompiler_M, $t13)[1]) + $l4) & 0xFFFFFFFF;
} while (false);
$t14 = ($l4 === 0);
if ($t14) { break 4; }
$t15 = $l6 + 44; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l2 + 352; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
C1137::f1137(($l3 + 144) & 0xFFFFFFFF, (((unpack('V', $__astroCompiler_M, $t15)[1]) ? 2 : 1) + $l4) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t16)[1]);
$t17 = $l6; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = ((unpack('V', $__astroCompiler_M, $t17)[1]) === 4294967295);
if ($t18) { break 3; }
$t19 = $l0 + 69; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = ord($__astroCompiler_M[$t19]);
if ($t20) { break 2; }
$t21 = $l3 + 132; $t22 = 0; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l3 + 143; $t24 = 0; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255);
$t25 = $l6 + 8; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l7 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l6 + 4; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l4 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l3 + 60; $t28 = $l2; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l3 + 56; $t30 = $l6; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l3 + 44; $t32 = $l4; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l3 + 48; $t34 = ($l4 + (__mul32($l7, 52))) & 0xFFFFFFFF; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l3 + 64; $t36 = ($l3 + 132) & 0xFFFFFFFF; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l3 + 52; $t38 = ($l3 + 143) & 0xFFFFFFFF; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
C1367::f1367(($l3 + 144) & 0xFFFFFFFF, ($l3 + 44) & 0xFFFFFFFF, $l3);
break 3;
} while (false);
C11753::f11753(1094512, 40, 1098832);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t39 = $l6 + 8; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l7 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l6 + 4; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l4 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l3 + 52; $t42 = $l2; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l3 + 44; $t44 = $l4; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l3 + 48; $t46 = ($l4 + (__mul32($l7, 52))) & 0xFFFFFFFF; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
C1364::f1364(($l3 + 144) & 0xFFFFFFFF, ($l3 + 44) & 0xFFFFFFFF, $l3);
} while (false);
$l8 = ($l6 + 44) & 0xFFFFFFFF;
do {
$t47 = $l0 + 32; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = ((unpack('V', $__astroCompiler_M, $t47)[1]) === 0);
if ($t48) { break 1; }
$l9 = ($l0 + 24) & 0xFFFFFFFF;
C3449::f3449(($l3 + 32) & 0xFFFFFFFF, ($l2 + 340) & 0xFFFFFFFF);
$t49 = $l3 + 36; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l4 = ((unpack('V', $__astroCompiler_M, $t49)[1]) + 4294967288) & 0xFFFFFFFF;
$l10 = 0;
$t50 = $l3 + 32; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l11 = unpack('V', $__astroCompiler_M, $t50)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t51 = ((($l4 + 8) & 0xFFFFFFFF) === $l11);
if ($t51) { break 2; }
$t52 = $l4; if ($t52 < 0 || $t52 + 2 > $__astroCompiler_N) __oob($t52);
$l7 = (ord($__astroCompiler_M[$t52]) | (ord($__astroCompiler_M[$t52 + 1]) << 8));
$t53 = (($l4 + 4) & 0xFFFFFFFF); if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$t54 = $l3 + 48; $t55 = unpack('V', $__astroCompiler_M, $t53)[1]; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l3 + 44; $t57 = $l7; if ($t56 < 0 || $t56 + 2 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255);
$t58 = C2765::f2765($l7);
$t59 = $t58;
if ($t59) { break 2; }
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$t60 = C2853::f2853(($l3 + 44) & 0xFFFFFFFF);
$l10 = $t60;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1310::f1310(($l3 + 44) & 0xFFFFFFFF, $l9);
C1325::f1325(($l2 + 128) & 0xFFFFFFFF, $l10, ($l3 + 44) & 0xFFFFFFFF);
} while (false);
$l7 = ($l0 + 12) & 0xFFFFFFFF;
C1310::f1310(($l3 + 44) & 0xFFFFFFFF, $l0);
C2569::f2569(($l3 + 144) & 0xFFFFFFFF, ($l3 + 44) & 0xFFFFFFFF);
do {
do {
do {
$t61 = $l8; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$t62 = ((unpack('V', $__astroCompiler_M, $t61)[1]) === 0);
if ($t62) { break 1; }
do {
$t63 = $l6 + 81; if ($t63 < 0 || $t63 + 1 > $__astroCompiler_N) __oob($t63);
$t64 = ord($__astroCompiler_M[$t63]);
if ($t64) { break 1; }
$t65 = $l2 + 352; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
C1316::f1316(($l2 + 104) & 0xFFFFFFFF, $l8, unpack('V', $__astroCompiler_M, $t65)[1]);
} while (false);
$t66 = $l2 + 352; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
C2616::f2616(($l3 + 24) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t66)[1]);
$t67 = $l3 + 24; if ($t67 < 0 || $t67 + 1 > $__astroCompiler_N) __oob($t67);
$t68 = $l3 + 28; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$t69 = C2657::f2657($l8, ord($__astroCompiler_M[$t67]), unpack('V', $__astroCompiler_M, $t68)[1], $l2);
$l4 = $t69;
do {
$t70 = $l3 + 148; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$t71 = unpack('V', $__astroCompiler_M, $t70)[1];
if ($t71) { break 1; }
$t72 = $l0 + 20; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$t73 = unpack('V', $__astroCompiler_M, $t72)[1];
if ($t73) { break 1; }
$l7 = 12;
break 4;
} while (false);
C2565::f2565(($l3 + 144) & 0xFFFFFFFF, 12, $l4);
C1310::f1310(($l3 + 44) & 0xFFFFFFFF, $l7);
C2569::f2569(($l3 + 144) & 0xFFFFFFFF, ($l3 + 44) & 0xFFFFFFFF);
C1075::f1075(($l3 + 16) & 0xFFFFFFFF, $l8, $l2);
$l4 = 7;
$t74 = $l3 + 20; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$l7 = unpack('V', $__astroCompiler_M, $t74)[1];
break 2;
} while (false);
C1310::f1310(($l3 + 44) & 0xFFFFFFFF, $l7);
C2569::f2569(($l3 + 144) & 0xFFFFFFFF, ($l3 + 44) & 0xFFFFFFFF);
$t75 = $l3 + 148; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$t76 = ((unpack('V', $__astroCompiler_M, $t75)[1]) === 0);
if ($t76) { break 3; }
$t77 = $l2 + 352; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
C2616::f2616(($l3 + 8) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t77)[1]);
$t78 = $l3 + 12; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$l7 = unpack('V', $__astroCompiler_M, $t78)[1];
$t79 = $l3 + 8; if ($t79 < 0 || $t79 + 1 > $__astroCompiler_N) __oob($t79);
$l4 = ord($__astroCompiler_M[$t79]);
} while (false);
C2565::f2565(($l3 + 144) & 0xFFFFFFFF, $l4, $l7);
$t80 = $l2 + 352; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
C2755::f2755($l3, unpack('V', $__astroCompiler_M, $t80)[1], 0, 0, ($l3 + 144) & 0xFFFFFFFF);
$l7 = 25;
$t81 = $l3 + 4; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$l4 = unpack('V', $__astroCompiler_M, $t81)[1];
} while (false);
$t82 = $l1 + 4; $t83 = $l4; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l1; $t85 = $l7; if ($t84 < 0 || $t84 + 1 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255);
} while (false);
C2854::f2854(($l3 + 44) & 0xFFFFFFFF, $l5);
do {
$t86 = $l3 + 44; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$t87 = ((unpack('V', $__astroCompiler_M, $t86)[1]) === 4294967295);
if ($t87) { break 1; }
$t88 = $l0 + 64; if ($t88 < 0 || $t88 + 4 > $__astroCompiler_N) __oob($t88);
$t89 = $l3 + 52; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$t90 = $l0 + 64; $t91 = ((unpack('V', $__astroCompiler_M, $t88)[1]) - (unpack('V', $__astroCompiler_M, $t89)[1])) & 0xFFFFFFFF; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
} while (false);
C1532::f1532(($l3 + 44) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l3 + 160) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
