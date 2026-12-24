<?php
namespace AstroValidation;
function f742($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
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
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l2 = ($__hbG0 - 224) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 32; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 12; $t2 = unpack('V', $__hbM, $t0)[1]; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = unpack('V', $__hbM, $t3)[1];
$t4 = $l1 + 4; $t5 = 0; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$t6 = $l1; if ($t6 + 4 > $__hbN) __oob($t6);
$l4 = unpack('V', $__hbM, $t6)[1];
$t7 = $l1; $t8 = 4; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$l5 = ($l4 + (__mul32($l3, 96))) & 0xFFFFFFFF;
$t9 = $l2 + 220; $t10 = $l5; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$l6 = ($l1 + 76) & 0xFFFFFFFF;
$l7 = ($l1 + 108) & 0xFFFFFFFF;
$l8 = ($l1 + 92) & 0xFFFFFFFF;
$l9 = ($l2 + 196) & 0xFFFFFFFF;
$l10 = ($l2 + 205) & 0xFFFFFFFF;
while (true) {
do {
do {
$t11 = ($l4 === $l5);
if ($t11) { break 1; }
$l11 = ($l4 + 96) & 0xFFFFFFFF;
$t12 = $l4 + 92; if ($t12 + 1 > $__hbN) __oob($t12);
$l3 = ord($__hbM[$t12]);
$t13 = ($l3 !== 2);
if ($t13) { break 2; }
$l5 = $l11;
} while (false);
$t14 = $l2 + 216; $t15 = $l5; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
f679(($l2 + 216) & 0xFFFFFFFF);
$t16 = $l2 + 20; $t17 = 0; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l2 + 12; $t19 = 17179869184; if ($t18 + 8 > $__hbN) __oob($t18);
__st64($__hbM, $t18, $t19);
do {
$t20 = $l1 + 36; if ($t20 + 1 > $__hbN) __oob($t20);
$t21 = ord($__hbM[$t20]);
if ($t21) { break 1; }
$l8 = ($l1 + 144) & 0xFFFFFFFF;
$l7 = ($l1 + 124) & 0xFFFFFFFF;
$t22 = $l1 + 16; if ($t22 + 4 > $__hbN) __oob($t22);
$l4 = unpack('V', $__hbM, $t22)[1];
$t23 = $l1 + 20; if ($t23 + 4 > $__hbN) __oob($t23);
$l5 = ($l4 + (((unpack('V', $__hbM, $t23)[1]) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l12 = ($l2 + 136) & 0xFFFFFFFF;
$t24 = $l1 + 124; if ($t24 + 4 > $__hbN) __oob($t24);
$l13 = unpack('V', $__hbM, $t24)[1];
$t25 = $l1 + 128; if ($t25 + 4 > $__hbN) __oob($t25);
$l14 = unpack('V', $__hbM, $t25)[1];
$t26 = $l1 + 136; if ($t26 + 4 > $__hbN) __oob($t26);
$l6 = unpack('V', $__hbM, $t26)[1];
do {
while (true) {
$t27 = ($l4 === $l5);
if ($t27) { break 2; }
do {
$t28 = ($l6 === 0);
if ($t28) { break 1; }
$l9 = ($l4 + 16) & 0xFFFFFFFF;
$l3 = ($l4 + 8) & 0xFFFFFFFF;
$t29 = f507($l8, $l3);
$l28 = $t29;
$t30 = $l2 + 208; $t31 = $l3; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l2 + 220; $t33 = $l7; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$l29 = __mul64((__shru64($l28, 25)), 72340172838076673);
$l3 = $l14 & (($l28 & 0xFFFFFFFF));
$t34 = $l2 + 216; $t35 = ($l2 + 208) & 0xFFFFFFFF; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$l10 = 0;
while (true) {
$t36 = (($l13 + $l3) & 0xFFFFFFFF); if ($t36 + 8 > $__hbN) __oob($t36);
$l30 = unpack('P', $__hbM, $t36)[1];
$l28 = $l30 ^ $l29;
$t37 = $l2 + 112; $t38 = (($l28 ^ -1) & (__add64($l28, -72340172838076673))) & -9187201950435737472; if ($t37 + 8 > $__hbN) __oob($t37);
__st64($__hbM, $t37, $t38);
do {
while (true) {
f472($l2, ($l2 + 112) & 0xFFFFFFFF);
$t39 = $l2; if ($t39 + 4 > $__hbN) __oob($t39);
$t40 = ((unpack('V', $__hbM, $t39)[1]) !== 1);
if ($t40) { break 2; }
$t41 = $l2 + 4; if ($t41 + 4 > $__hbN) __oob($t41);
$l15 = (((unpack('V', $__hbM, $t41)[1]) + $l3) & 0xFFFFFFFF) & $l14;
$t42 = f696(($l2 + 216) & 0xFFFFFFFF, $l15);
$t43 = ($t42 === 0);
if ($t43) { continue 1; }
break;
}
$l3 = ($l13 - (($l15 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t44 = (($l3 + 4294967292) & 0xFFFFFFFF); if ($t44 + 4 > $__hbN) __oob($t44);
$l15 = unpack('V', $__hbM, $t44)[1];
$t45 = (($l3 + 4294967288) & 0xFFFFFFFF); if ($t45 + 4 > $__hbN) __oob($t45);
$l3 = unpack('V', $__hbM, $t45)[1];
$t46 = $l4 + 4; if ($t46 + 4 > $__hbN) __oob($t46);
$l10 = unpack('V', $__hbM, $t46)[1];
$t47 = $l4; if ($t47 + 4 > $__hbN) __oob($t47);
$l11 = unpack('V', $__hbM, $t47)[1];
$t48 = $l4 + 8; if ($t48 + 8 > $__hbN) __oob($t48);
$t49 = $l2 + 208; $t50 = unpack('P', $__hbM, $t48)[1]; if ($t49 + 8 > $__hbN) __oob($t49);
__st64($__hbM, $t49, $t50);
$t51 = $l2 + 220; $t52 = 14; if ($t51 + 4 > $__hbN) __oob($t51);
$__hbM[$t51] = chr($t52 & 255); $__hbM[$t51 + 1] = chr(($t52 >> 8) & 255); $__hbM[$t51 + 2] = chr(($t52 >> 16) & 255); $__hbM[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l2 + 216; $t54 = ($l2 + 208) & 0xFFFFFFFF; if ($t53 + 4 > $__hbN) __oob($t53);
$__hbM[$t53] = chr($t54 & 255); $__hbM[$t53 + 1] = chr(($t54 >> 8) & 255); $__hbM[$t53 + 2] = chr(($t54 >> 16) & 255); $__hbM[$t53 + 3] = chr(($t54 >> 24) & 255);
f743(($l2 + 112) & 0xFFFFFFFF, 1064324, ($l2 + 216) & 0xFFFFFFFF);
$t55 = f2632(($l2 + 112) & 0xFFFFFFFF);
$l4 = $t55;
f393(($l2 + 112) & 0xFFFFFFFF, $l11, $l10, 1072724, 37);
f393($l12, $l3, $l15, 1072761, 28);
$t56 = f440($l4, ($l2 + 112) & 0xFFFFFFFF);
f306(($l2 + 12) & 0xFFFFFFFF, $t56);
$l4 = $l9;
continue 4;
} while (false);
$t57 = ((($l30 & ($l30 << (1 & 63))) & -9187201950435737472) !== 0);
if ($t57) { break 2; }
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l3 = (($l3 + $l10) & 0xFFFFFFFF) & $l14;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
break;
}
f2989(1090615, 22, 1068704);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t58 = $l1 + 96; if ($t58 + 4 > $__hbN) __oob($t58);
$l9 = unpack('V', $__hbM, $t58)[1];
$t59 = $l1 + 92; if ($t59 + 4 > $__hbN) __oob($t59);
$l15 = unpack('V', $__hbM, $t59)[1];
$t60 = $l1 + 76; if ($t60 + 4 > $__hbN) __oob($t60);
$l10 = unpack('V', $__hbM, $t60)[1];
$l3 = 0;
$l14 = 0;
do {
$t61 = $l1 + 80; if ($t61 + 4 > $__hbN) __oob($t61);
$l11 = unpack('V', $__hbM, $t61)[1];
$t62 = ($l11 === 0);
if ($t62) { break 1; }
$l4 = ($l10 + 52) & 0xFFFFFFFF;
$l14 = 0;
$l13 = $l11;
while (true) {
f2771(($l2 + 112) & 0xFFFFFFFF, $l4);
$l4 = ($l4 + 96) & 0xFFFFFFFF;
$t63 = $l2 + 112; if ($t63 + 4 > $__hbN) __oob($t63);
$l14 = ((unpack('V', $__hbM, $t63)[1]) + $l14) & 0xFFFFFFFF;
$l13 = ($l13 + 4294967295) & 0xFFFFFFFF;
$t64 = $l13;
if ($t64) { continue 1; }
break;
}
} while (false);
do {
$t65 = ($l9 === 0);
if ($t65) { break 1; }
$l4 = ($l15 + 52) & 0xFFFFFFFF;
$l3 = 0;
$l13 = $l9;
while (true) {
f2771(($l2 + 112) & 0xFFFFFFFF, $l4);
$l4 = ($l4 + 96) & 0xFFFFFFFF;
$t66 = $l2 + 112; if ($t66 + 4 > $__hbN) __oob($t66);
$l3 = ((unpack('V', $__hbM, $t66)[1]) + $l3) & 0xFFFFFFFF;
$l13 = ($l13 + 4294967295) & 0xFFFFFFFF;
$t67 = $l13;
if ($t67) { continue 1; }
break;
}
} while (false);
$t68 = ((($l3 + $l14) & 0xFFFFFFFF) < 2);
if ($t68) { break 1; }
$t69 = $l2 + 124; $t70 = ($l15 + (__mul32($l9, 96))) & 0xFFFFFFFF; if ($t69 + 4 > $__hbN) __oob($t69);
$__hbM[$t69] = chr($t70 & 255); $__hbM[$t69 + 1] = chr(($t70 >> 8) & 255); $__hbM[$t69 + 2] = chr(($t70 >> 16) & 255); $__hbM[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l2 + 120; $t72 = $l15; if ($t71 + 4 > $__hbN) __oob($t71);
$__hbM[$t71] = chr($t72 & 255); $__hbM[$t71 + 1] = chr(($t72 >> 8) & 255); $__hbM[$t71 + 2] = chr(($t72 >> 16) & 255); $__hbM[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l2 + 116; $t74 = ($l10 + (__mul32($l11, 96))) & 0xFFFFFFFF; if ($t73 + 4 > $__hbN) __oob($t73);
$__hbM[$t73] = chr($t74 & 255); $__hbM[$t73 + 1] = chr(($t74 >> 8) & 255); $__hbM[$t73 + 2] = chr(($t74 >> 16) & 255); $__hbM[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l2 + 112; $t76 = $l10; if ($t75 + 4 > $__hbN) __oob($t75);
$__hbM[$t75] = chr($t76 & 255); $__hbM[$t75 + 1] = chr(($t76 >> 8) & 255); $__hbM[$t75 + 2] = chr(($t76 >> 16) & 255); $__hbM[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = f509(1067720, 4, 1067724, 46);
$t78 = f444($t77, ($l2 + 112) & 0xFFFFFFFF);
f306(($l2 + 12) & 0xFFFFFFFF, $t78);
} while (false);
$t79 = $l2 + 20; if ($t79 + 4 > $__hbN) __oob($t79);
$t80 = $l0 + 148; $t81 = unpack('V', $__hbM, $t79)[1]; if ($t80 + 4 > $__hbN) __oob($t80);
$__hbM[$t80] = chr($t81 & 255); $__hbM[$t80 + 1] = chr(($t81 >> 8) & 255); $__hbM[$t80 + 2] = chr(($t81 >> 16) & 255); $__hbM[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l2 + 12; if ($t82 + 8 > $__hbN) __oob($t82);
$t83 = $l0 + 140; $t84 = unpack('P', $__hbM, $t82)[1]; if ($t83 + 8 > $__hbN) __oob($t83);
__st64($__hbM, $t83, $t84);
__copy($__hbM, $l0, ($l1 + 40) & 0xFFFFFFFF, 140);
$__hbG0 = ($l2 + 224) & 0xFFFFFFFF;
return;
} while (false);
__copy($__hbM, ($l2 + 112) & 0xFFFFFFFF, $l4, 92);
$t85 = $l4 + 93; if ($t85 + 2 > $__hbN) __oob($t85);
$t86 = $l10; $t87 = (ord($__hbM[$t85]) | (ord($__hbM[$t85 + 1]) << 8)); if ($t86 + 2 > $__hbN) __oob($t86);
$__hbM[$t86] = chr($t87 & 255); $__hbM[$t86 + 1] = chr(($t87 >> 8) & 255);
$t88 = $l4 + 95; if ($t88 + 1 > $__hbN) __oob($t88);
$t89 = $l10 + 2; $t90 = ord($__hbM[$t88]); if ($t89 + 1 > $__hbN) __oob($t89);
$__hbM[$t89] = chr($t90 & 255);
$t91 = $l2 + 204; $t92 = $l3; if ($t91 + 1 > $__hbN) __oob($t91);
$__hbM[$t91] = chr($t92 & 255);
do {
$t93 = $l2 + 136; if ($t93 + 4 > $__hbN) __oob($t93);
$t94 = ((unpack('V', $__hbM, $t93)[1]) === 0);
if ($t94) { break 1; }
do {
$t95 = $l2 + 144; if ($t95 + 1 > $__hbN) __oob($t95);
$t96 = ((ord($__hbM[$t95])) === 2);
if ($t96) { break 1; }
f700($l8, ($l2 + 112) & 0xFFFFFFFF);
$l4 = $l11;
continue 3;
} while (false);
f700($l7, ($l2 + 112) & 0xFFFFFFFF);
$l4 = $l11;
continue 2;
} while (false);
do {
do {
do {
do {
$t97 = $l2 + 184; if ($t97 + 1 > $__hbN) __oob($t97);
$t98 = ord($__hbM[$t97]);
if ($t98) { break 1; }
$t99 = $l1 + 64; if ($t99 + 4 > $__hbN) __oob($t99);
$l3 = ((unpack('V', $__hbM, $t99)[1]) << (6 & 31)) & 0xFFFFFFFF;
$t100 = $l1 + 60; if ($t100 + 4 > $__hbN) __oob($t100);
$l14 = unpack('V', $__hbM, $t100)[1];
$l4 = 0;
while (true) {
$t101 = ($l3 === $l4);
if ($t101) { break 2; }
$l4 = ($l4 + 64) & 0xFFFFFFFF;
$l13 = ($l14 + $l4) & 0xFFFFFFFF;
$l15 = ($l13 + 4294967284) & 0xFFFFFFFF;
$t102 = f381($l15, $l9);
$t103 = ($t102 === 0);
if ($t103) { continue 1; }
break;
}
$t104 = (($l13 + 4294967256) & 0xFFFFFFFF); if ($t104 + 1 > $__hbN) __oob($t104);
$l3 = ord($__hbM[$t104]);
$t105 = ($l3 === 1);
if ($t105) { break 2; }
$t106 = $l3;
if ($t106) { break 3; }
$l15 = ($l13 + 4294967268) & 0xFFFFFFFF;
$l3 = ($l13 + 4294967264) & 0xFFFFFFFF;
$l16 = ($l13 + 4294967260) & 0xFFFFFFFF;
$l17 = 40;
break 4;
} while (false);
f700($l6, ($l2 + 112) & 0xFFFFFFFF);
$l4 = $l11;
continue 4;
} while (false);
f700($l6, ($l2 + 112) & 0xFFFFFFFF);
$l4 = $l11;
continue 3;
} while (false);
$l3 = ($l13 + 4294967280) & 0xFFFFFFFF;
$l16 = ($l13 + 4294967276) & 0xFFFFFFFF;
$l17 = 56;
} while (false);
$t107 = (($l13 + 4294967252) & 0xFFFFFFFF); if ($t107 + 4 > $__hbN) __oob($t107);
$l18 = unpack('V', $__hbM, $t107)[1];
$t108 = (($l13 + 4294967248) & 0xFFFFFFFF); if ($t108 + 4 > $__hbN) __oob($t108);
$l19 = unpack('V', $__hbM, $t108)[1];
$t109 = (($l13 + 4294967244) & 0xFFFFFFFF); if ($t109 + 4 > $__hbN) __oob($t109);
$l20 = unpack('V', $__hbM, $t109)[1];
$t110 = (($l13 + 4294967240) & 0xFFFFFFFF); if ($t110 + 4 > $__hbN) __oob($t110);
$l21 = unpack('V', $__hbM, $t110)[1];
$t111 = (($l13 + 4294967236) & 0xFFFFFFFF); if ($t111 + 4 > $__hbN) __oob($t111);
$l22 = unpack('V', $__hbM, $t111)[1];
$t112 = (($l13 + 4294967232) & 0xFFFFFFFF); if ($t112 + 4 > $__hbN) __oob($t112);
$l23 = unpack('V', $__hbM, $t112)[1];
$t113 = (((((($l14 + $l17) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF) + 4294967232) & 0xFFFFFFFF); if ($t113 + 4 > $__hbN) __oob($t113);
$l14 = unpack('V', $__hbM, $t113)[1];
$t114 = $l16; if ($t114 + 4 > $__hbN) __oob($t114);
$l16 = unpack('V', $__hbM, $t114)[1];
$t115 = $l3; if ($t115 + 4 > $__hbN) __oob($t115);
$l17 = unpack('V', $__hbM, $t115)[1];
$t116 = $l15; if ($t116 + 4 > $__hbN) __oob($t116);
$l15 = unpack('V', $__hbM, $t116)[1];
do {
do {
do {
do {
$t117 = $l2 + 164; if ($t117 + 1 > $__hbN) __oob($t117);
$l24 = ord($__hbM[$t117]);
$t118 = $l24;
if ($t118 === 0) { break 1; } elseif ($t118 === 1) { break 2; } elseif ($t118 === 2) { break 4; } else { break 1; }
} while (false);
$t119 = $l2 + 172; if ($t119 + 4 > $__hbN) __oob($t119);
$t120 = $l2 + 208; $t121 = unpack('V', $__hbM, $t119)[1]; if ($t120 + 4 > $__hbN) __oob($t120);
$__hbM[$t120] = chr($t121 & 255); $__hbM[$t120 + 1] = chr(($t121 >> 8) & 255); $__hbM[$t120 + 2] = chr(($t121 >> 16) & 255); $__hbM[$t120 + 3] = chr(($t121 >> 24) & 255);
$l4 = ($l2 + 108) & 0xFFFFFFFF;
$t122 = $l2 + 180; if ($t122 + 4 > $__hbN) __oob($t122);
$l3 = unpack('V', $__hbM, $t122)[1];
$t123 = $l2 + 176; if ($t123 + 4 > $__hbN) __oob($t123);
$l25 = unpack('V', $__hbM, $t123)[1];
break 2;
} while (false);
$l4 = ($l2 + 208) & 0xFFFFFFFF;
$t124 = $l2 + 172; if ($t124 + 4 > $__hbN) __oob($t124);
$l3 = unpack('V', $__hbM, $t124)[1];
} while (false);
$t125 = $l2 + 168; if ($t125 + 4 > $__hbN) __oob($t125);
$l12 = unpack('V', $__hbM, $t125)[1];
$t126 = $l4; $t127 = $l3; if ($t126 + 4 > $__hbN) __oob($t126);
$__hbM[$t126] = chr($t127 & 255); $__hbM[$t126 + 1] = chr(($t127 >> 8) & 255); $__hbM[$t126 + 2] = chr(($t127 >> 16) & 255); $__hbM[$t126 + 3] = chr(($t127 >> 24) & 255);
$t128 = $l2 + 108; if ($t128 + 4 > $__hbN) __oob($t128);
$l4 = unpack('V', $__hbM, $t128)[1];
$t129 = $l2 + 208; if ($t129 + 4 > $__hbN) __oob($t129);
$l3 = unpack('V', $__hbM, $t129)[1];
} while (false);
$t130 = $l2 + 116; if ($t130 + 4 > $__hbN) __oob($t130);
$l26 = unpack('V', $__hbM, $t130)[1];
$t131 = $l2 + 112; if ($t131 + 4 > $__hbN) __oob($t131);
$l27 = unpack('V', $__hbM, $t131)[1];
$t132 = $l2 + 84; $t133 = 2; if ($t132 + 1 > $__hbN) __oob($t132);
$__hbM[$t132] = chr($t133 & 255);
$t134 = $l2 + 80; $t135 = $l4; if ($t134 + 4 > $__hbN) __oob($t134);
$__hbM[$t134] = chr($t135 & 255); $__hbM[$t134 + 1] = chr(($t135 >> 8) & 255); $__hbM[$t134 + 2] = chr(($t135 >> 16) & 255); $__hbM[$t134 + 3] = chr(($t135 >> 24) & 255);
$t136 = $l2 + 76; $t137 = $l25; if ($t136 + 4 > $__hbN) __oob($t136);
$__hbM[$t136] = chr($t137 & 255); $__hbM[$t136 + 1] = chr(($t137 >> 8) & 255); $__hbM[$t136 + 2] = chr(($t137 >> 16) & 255); $__hbM[$t136 + 3] = chr(($t137 >> 24) & 255);
$t138 = $l2 + 72; $t139 = $l3; if ($t138 + 4 > $__hbN) __oob($t138);
$__hbM[$t138] = chr($t139 & 255); $__hbM[$t138 + 1] = chr(($t139 >> 8) & 255); $__hbM[$t138 + 2] = chr(($t139 >> 16) & 255); $__hbM[$t138 + 3] = chr(($t139 >> 24) & 255);
$t140 = $l2 + 68; $t141 = $l12; if ($t140 + 4 > $__hbN) __oob($t140);
$__hbM[$t140] = chr($t141 & 255); $__hbM[$t140 + 1] = chr(($t141 >> 8) & 255); $__hbM[$t140 + 2] = chr(($t141 >> 16) & 255); $__hbM[$t140 + 3] = chr(($t141 >> 24) & 255);
$t142 = $l2 + 64; $t143 = $l24; if ($t142 + 1 > $__hbN) __oob($t142);
$__hbM[$t142] = chr($t143 & 255);
$t144 = $l2 + 60; $t145 = $l14; if ($t144 + 4 > $__hbN) __oob($t144);
$__hbM[$t144] = chr($t145 & 255); $__hbM[$t144 + 1] = chr(($t145 >> 8) & 255); $__hbM[$t144 + 2] = chr(($t145 >> 16) & 255); $__hbM[$t144 + 3] = chr(($t145 >> 24) & 255);
$t146 = $l2 + 56; $t147 = $l15; if ($t146 + 4 > $__hbN) __oob($t146);
$__hbM[$t146] = chr($t147 & 255); $__hbM[$t146 + 1] = chr(($t147 >> 8) & 255); $__hbM[$t146 + 2] = chr(($t147 >> 16) & 255); $__hbM[$t146 + 3] = chr(($t147 >> 24) & 255);
$t148 = $l2 + 52; $t149 = $l17; if ($t148 + 4 > $__hbN) __oob($t148);
$__hbM[$t148] = chr($t149 & 255); $__hbM[$t148 + 1] = chr(($t149 >> 8) & 255); $__hbM[$t148 + 2] = chr(($t149 >> 16) & 255); $__hbM[$t148 + 3] = chr(($t149 >> 24) & 255);
$t150 = $l2 + 48; $t151 = $l16; if ($t150 + 4 > $__hbN) __oob($t150);
$__hbM[$t150] = chr($t151 & 255); $__hbM[$t150 + 1] = chr(($t151 >> 8) & 255); $__hbM[$t150 + 2] = chr(($t151 >> 16) & 255); $__hbM[$t150 + 3] = chr(($t151 >> 24) & 255);
$t152 = $l2 + 44; $t153 = 0; if ($t152 + 1 > $__hbN) __oob($t152);
$__hbM[$t152] = chr($t153 & 255);
$t154 = $l2 + 40; $t155 = $l18; if ($t154 + 4 > $__hbN) __oob($t154);
$__hbM[$t154] = chr($t155 & 255); $__hbM[$t154 + 1] = chr(($t155 >> 8) & 255); $__hbM[$t154 + 2] = chr(($t155 >> 16) & 255); $__hbM[$t154 + 3] = chr(($t155 >> 24) & 255);
$t156 = $l2 + 36; $t157 = $l19; if ($t156 + 4 > $__hbN) __oob($t156);
$__hbM[$t156] = chr($t157 & 255); $__hbM[$t156 + 1] = chr(($t157 >> 8) & 255); $__hbM[$t156 + 2] = chr(($t157 >> 16) & 255); $__hbM[$t156 + 3] = chr(($t157 >> 24) & 255);
$t158 = $l2 + 32; $t159 = $l20; if ($t158 + 4 > $__hbN) __oob($t158);
$__hbM[$t158] = chr($t159 & 255); $__hbM[$t158 + 1] = chr(($t159 >> 8) & 255); $__hbM[$t158 + 2] = chr(($t159 >> 16) & 255); $__hbM[$t158 + 3] = chr(($t159 >> 24) & 255);
$t160 = $l2 + 28; $t161 = $l21; if ($t160 + 4 > $__hbN) __oob($t160);
$__hbM[$t160] = chr($t161 & 255); $__hbM[$t160 + 1] = chr(($t161 >> 8) & 255); $__hbM[$t160 + 2] = chr(($t161 >> 16) & 255); $__hbM[$t160 + 3] = chr(($t161 >> 24) & 255);
$t162 = $l2 + 24; $t163 = $l22; if ($t162 + 4 > $__hbN) __oob($t162);
$__hbM[$t162] = chr($t163 & 255); $__hbM[$t162 + 1] = chr(($t163 >> 8) & 255); $__hbM[$t162 + 2] = chr(($t163 >> 16) & 255); $__hbM[$t162 + 3] = chr(($t163 >> 24) & 255);
$t164 = $l2 + 20; $t165 = $l23; if ($t164 + 4 > $__hbN) __oob($t164);
$__hbM[$t164] = chr($t165 & 255); $__hbM[$t164 + 1] = chr(($t165 >> 8) & 255); $__hbM[$t164 + 2] = chr(($t165 >> 16) & 255); $__hbM[$t164 + 3] = chr(($t165 >> 24) & 255);
$t166 = $l2 + 16; $t167 = $l26; if ($t166 + 4 > $__hbN) __oob($t166);
$__hbM[$t166] = chr($t167 & 255); $__hbM[$t166 + 1] = chr(($t167 >> 8) & 255); $__hbM[$t166 + 2] = chr(($t167 >> 16) & 255); $__hbM[$t166 + 3] = chr(($t167 >> 24) & 255);
$t168 = $l2 + 12; $t169 = $l27; if ($t168 + 4 > $__hbN) __oob($t168);
$__hbM[$t168] = chr($t169 & 255); $__hbM[$t168 + 1] = chr(($t169 >> 8) & 255); $__hbM[$t168 + 2] = chr(($t169 >> 16) & 255); $__hbM[$t168 + 3] = chr(($t169 >> 24) & 255);
$t170 = (($l13 + 4294967292) & 0xFFFFFFFF); if ($t170 + 1 > $__hbN) __oob($t170);
$t171 = $l2 + 104; $t172 = ord($__hbM[$t170]); if ($t171 + 1 > $__hbN) __oob($t171);
$__hbM[$t171] = chr($t172 & 255);
f700($l8, ($l2 + 12) & 0xFFFFFFFF);
$l4 = $l11;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f743($l0, $l1, $l2) {
do {
$t0 = (($l2 & 1) === 0);
if ($t0) { break 1; }
f392($l0, $l1, $l2 >> (1 & 31));
return;
} while (false);
f2944($l0, $l1, $l2);
}

function f744($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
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
$l2 = ($__hbG0 - 416) & 0xFFFFFFFF;
$__hbG0 = $l2;
$l3 = 255;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l11 = unpack('P', $__hbM, $t0)[1];
$l4 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t1 = $l1 + 296; if ($t1 + 8 > $__hbN) __oob($t1);
$l5 = (((unpack('P', $__hbM, $t1)[1]) & 0xFFFFFFFF)) & 255;
$t2 = ($l5 + 4294967189) & 0xFFFFFFFF;
if ($t2 === 0) { break 4; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 5; } else { break 1; }
} while (false);
$t3 = ($l5 === 0);
if ($t3) { break 14; }
$t4 = ($l5 === 167);
if ($t4) { break 2; }
} while (false);
f337($l1);
f744($l2, $l1);
$t5 = $l2 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l4 = unpack('V', $__hbM, $t5)[1];
$t6 = $l2; if ($t6 + 1 > $__hbN) __oob($t6);
$l3 = ord($__hbM[$t6]);
break 13;
} while (false);
$l3 = 0;
$t7 = f745($l1);
$l4 = $t7;
break 12;
} while (false);
f346(($l2 + 160) & 0xFFFFFFFF, $l1);
f337($l1);
$l5 = ($l11 & 0xFFFFFFFF);
$t8 = $l1 + 296; if ($t8 + 8 > $__hbN) __oob($t8);
$l6 = ((unpack('P', $__hbM, $t8)[1]) & 0xFFFFFFFF);
$t9 = (($l6 & 255) === 130);
if ($t9) { break 2; }
do {
$t10 = (((($l6 + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t10) { break 1; }
$l3 = 255;
$l6 = $l6 & 255;
$t11 = ($l6 === 141);
if ($t11) { break 4; }
do {
$t12 = ($l6 === 96);
if ($t12) { break 1; }
f243($l1);
f376(($l2 + 160) & 0xFFFFFFFF);
$l3 = 255;
break 13;
} while (false);
$t13 = $l1 + 548; if ($t13 + 4 > $__hbN) __oob($t13);
$l6 = unpack('V', $__hbM, $t13)[1];
$t14 = $l1 + 304; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = $l1 + 308; if ($t15 + 4 > $__hbN) __oob($t15);
f746(($l2 + 152) & 0xFFFFFFFF, $l6, unpack('V', $__hbM, $t14)[1], unpack('V', $__hbM, $t15)[1]);
do {
$t16 = $l2 + 152; if ($t16 + 4 > $__hbN) __oob($t16);
$l3 = unpack('V', $__hbM, $t16)[1];
$t17 = ($l3 === 0);
if ($t17) { break 1; }
$t18 = $l2 + 156; if ($t18 + 4 > $__hbN) __oob($t18);
$l7 = unpack('V', $__hbM, $t18)[1];
f2612(($l2 + 144) & 0xFFFFFFFF, $l3, $l7, 1068412, 3);
do {
$t19 = $l2 + 144; if ($t19 + 4 > $__hbN) __oob($t19);
$l4 = unpack('V', $__hbM, $t19)[1];
$t20 = ($l4 === 0);
if ($t20) { break 1; }
$t21 = $l2 + 148; if ($t21 + 4 > $__hbN) __oob($t21);
$l7 = unpack('V', $__hbM, $t21)[1];
f396(($l2 + 136) & 0xFFFFFFFF, $l4, $l7, 1068432, 3);
$t22 = $l2 + 136; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = (((unpack('V', $__hbM, $t22)[1]) & 1) === 0);
if ($t23) { break 2; }
do {
$t24 = $l2 + 140; if ($t24 + 4 > $__hbN) __oob($t24);
$l3 = unpack('V', $__hbM, $t24)[1];
$t25 = ($l3 === 0);
if ($t25) { break 1; }
do {
$t26 = ($l3 < $l7);
if ($t26) { break 1; }
$t27 = ($l3 === $l7);
if ($t27) { break 2; }
break 17;
} while (false);
$t28 = (($l4 + $l3) & 0xFFFFFFFF); if ($t28 + 1 > $__hbN) __oob($t28);
$t29 = (__s32((__s8_32(ord($__hbM[$t28])))) <= __s32(4294967231));
if ($t29) { break 16; }
} while (false);
$t30 = $l1 + 544; if ($t30 + 4 > $__hbN) __oob($t30);
$l6 = ((($l6 + $l3) & 0xFFFFFFFF) + 6) & 0xFFFFFFFF;
$t31 = f406(unpack('V', $__hbM, $t30)[1], $l5, $l6, $l4, $l3);
$l4 = $t31;
$t32 = $l1 + 48; if ($t32 + 4 > $__hbN) __oob($t32);
$t33 = $l1 + 56; $t34 = ((unpack('V', $__hbM, $t32)[1]) + $l6) & 0xFFFFFFFF; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
f747(($l2 + 256) & 0xFFFFFFFF, $l1);
$t35 = $l2 + 264; if ($t35 + 8 > $__hbN) __oob($t35);
$l11 = unpack('P', $__hbM, $t35)[1];
$t36 = $l2 + 256; if ($t36 + 8 > $__hbN) __oob($t36);
$l12 = unpack('P', $__hbM, $t36)[1];
$l3 = 7;
break 12;
} while (false);
f397(($l2 + 128) & 0xFFFFFFFF, $l3, $l7);
$t37 = $l2 + 128; if ($t37 + 4 > $__hbN) __oob($t37);
$t38 = (unpack('V', $__hbM, $t37)[1]) & 1;
if ($t38) { break 10; }
} while (false);
do {
while (true) {
f337($l1);
do {
while (true) {
do {
$t39 = $l1 + 296; if ($t39 + 1 > $__hbN) __oob($t39);
$l3 = ord($__hbM[$t39]);
$t40 = ((($l3 + 4294967184) & 0xFFFFFFFF) < 2);
if ($t40) { break 1; }
$t41 = ($l3 === 0);
if ($t41) { break 5; }
$t42 = ($l3 !== 130);
if ($t42) { continue 4; }
break 3;
} while (false);
f337($l1);
do {
$t43 = $l1 + 296; if ($t43 + 1 > $__hbN) __oob($t43);
$l3 = ord($__hbM[$t43]);
$t44 = ($l3 !== 112);
if ($t44) { break 1; }
f337($l1);
$t45 = $l1 + 296; if ($t45 + 1 > $__hbN) __oob($t45);
$l3 = ord($__hbM[$t45]);
} while (false);
$t46 = (($l3 & 255) !== 130);
if ($t46) { continue 1; }
break;
}
} while (false);
break;
}
f337($l1);
} while (false);
f744(($l2 + 72) & 0xFFFFFFFF, $l1);
$t47 = $l2 + 76; if ($t47 + 4 > $__hbN) __oob($t47);
$l4 = unpack('V', $__hbM, $t47)[1];
$t48 = $l2 + 72; if ($t48 + 1 > $__hbN) __oob($t48);
$l3 = ord($__hbM[$t48]);
break 11;
} while (false);
$t49 = $l1 + 304; if ($t49 + 4 > $__hbN) __oob($t49);
$t50 = $l1 + 288; if ($t50 + 8 > $__hbN) __oob($t50);
$l11 = unpack('P', $__hbM, $t50)[1];
$l3 = ($l11 & 0xFFFFFFFF);
$t51 = f2825(((unpack('V', $__hbM, $t49)[1]) + $l3) & 0xFFFFFFFF, ((((__shru64($l11, 32)) & 0xFFFFFFFF)) - $l3) & 0xFFFFFFFF, 1068720, 6);
$t52 = ($t51 === 0);
if ($t52) { break 7; }
$t53 = $l1 + 288; if ($t53 + 4 > $__hbN) __oob($t53);
$t54 = $l1 + 304; if ($t54 + 4 > $__hbN) __oob($t54);
$t55 = $l1 + 308; if ($t55 + 4 > $__hbN) __oob($t55);
f746(($l2 + 64) & 0xFFFFFFFF, ((unpack('V', $__hbM, $t53)[1]) + 6) & 0xFFFFFFFF, unpack('V', $__hbM, $t54)[1], unpack('V', $__hbM, $t55)[1]);
$t56 = $l2 + 64; if ($t56 + 4 > $__hbN) __oob($t56);
$l3 = unpack('V', $__hbM, $t56)[1];
$t57 = ($l3 === 0);
if ($t57) { break 7; }
$t58 = $l2 + 68; if ($t58 + 4 > $__hbN) __oob($t58);
$l4 = unpack('V', $__hbM, $t58)[1];
$t59 = $l2 + 256; $t60 = $l3; if ($t59 + 4 > $__hbN) __oob($t59);
$__hbM[$t59] = chr($t60 & 255); $__hbM[$t59 + 1] = chr(($t60 >> 8) & 255); $__hbM[$t59 + 2] = chr(($t60 >> 16) & 255); $__hbM[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l2 + 260; $t62 = ($l3 + $l4) & 0xFFFFFFFF; if ($t61 + 4 > $__hbN) __oob($t61);
$__hbM[$t61] = chr($t62 & 255); $__hbM[$t61 + 1] = chr(($t62 >> 8) & 255); $__hbM[$t61 + 2] = chr(($t62 >> 16) & 255); $__hbM[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = f748(($l2 + 256) & 0xFFFFFFFF);
$l4 = $t63;
$l3 = ($l4 + 1) & 0xFFFFFFFF;
$t64 = ($l3 <= 14);
if ($t64) { break 4; }
break 5;
} while (false);
f337($l1);
$l4 = ($l11 & 0xFFFFFFFF);
do {
$t65 = f334($l1, 102);
$t66 = $t65;
if ($t66) { break 1; }
$l3 = 3;
$t67 = f749($l1, $l4, 1);
$l4 = $t67;
break 11;
} while (false);
$l3 = 4;
$t68 = f750($l1, $l4);
$l4 = $t68;
break 10;
} while (false);
$l3 = 2;
$t69 = f751($l1, $l5, 1);
$l4 = $t69;
break 8;
} while (false);
__copy($__hbM, ($l2 + 256) & 0xFFFFFFFF, ($l2 + 160) & 0xFFFFFFFF, 80);
f348($l1, ($l2 + 256) & 0xFFFFFFFF);
break 8;
} while (false);
$t70 = ((1 << ($l3 & 31)) & 0xFFFFFFFF) & 19457;
if ($t70) { break 2; }
} while (false);
$l3 = ($l4 + 4294967264) & 0xFFFFFFFF;
$t71 = ($l3 > 30);
if ($t71) { break 2; }
$t72 = ((((1 << ($l3 & 31)) & 0xFFFFFFFF) & 1073774593) === 0);
if ($t72) { break 2; }
} while (false);
f337($l1);
f752(($l2 + 240) & 0xFFFFFFFF, $l1);
f2604(($l2 + 56) & 0xFFFFFFFF, ($l2 + 240) & 0xFFFFFFFF);
$t73 = $l2 + 56; if ($t73 + 4 > $__hbN) __oob($t73);
$t74 = $l2 + 60; if ($t74 + 4 > $__hbN) __oob($t74);
$t75 = f753(unpack('V', $__hbM, $t73)[1], unpack('V', $__hbM, $t74)[1]);
$l4 = $t75;
do {
do {
do {
do {
$t76 = $l1 + 296; if ($t76 + 1 > $__hbN) __oob($t76);
$l3 = ord($__hbM[$t76]);
$t77 = ($l3 === 130);
if ($t77) { break 1; }
$t78 = ($l3 !== 141);
if ($t78) { break 2; }
f337($l1);
do {
$t79 = $l1 + 296; if ($t79 + 1 > $__hbN) __oob($t79);
$t80 = ((ord($__hbM[$t79])) !== 130);
if ($t80) { break 1; }
f337($l1);
} while (false);
$t81 = $l1 + 548; if ($t81 + 4 > $__hbN) __oob($t81);
$l3 = unpack('V', $__hbM, $t81)[1];
$t82 = $l4;
if ($t82) { break 3; }
f2786(($l2 + 48) & 0xFFFFFFFF, $l3);
$t83 = $l2 + 340; $t84 = 4294967295; if ($t83 + 8 > $__hbN) __oob($t83);
__st64($__hbM, $t83, $t84);
$t85 = $l2 + 332; $t86 = 0; if ($t85 + 4 > $__hbN) __oob($t85);
$__hbM[$t85] = chr($t86 & 255); $__hbM[$t85 + 1] = chr(($t86 >> 8) & 255); $__hbM[$t85 + 2] = chr(($t86 >> 16) & 255); $__hbM[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l2 + 324; $t88 = 4; if ($t87 + 8 > $__hbN) __oob($t87);
__st64($__hbM, $t87, $t88);
$t89 = $l2 + 316; $t90 = 0; if ($t89 + 4 > $__hbN) __oob($t89);
$__hbM[$t89] = chr($t90 & 255); $__hbM[$t89 + 1] = chr(($t90 >> 8) & 255); $__hbM[$t89 + 2] = chr(($t90 >> 16) & 255); $__hbM[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l2 + 308; $t92 = 4; if ($t91 + 8 > $__hbN) __oob($t91);
__st64($__hbM, $t91, $t92);
$t93 = $l2 + 296; $t94 = 0; if ($t93 + 4 > $__hbN) __oob($t93);
$__hbM[$t93] = chr($t94 & 255); $__hbM[$t93 + 1] = chr(($t94 >> 8) & 255); $__hbM[$t93 + 2] = chr(($t94 >> 16) & 255); $__hbM[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l2 + 280; $t96 = 0; if ($t95 + 4 > $__hbN) __oob($t95);
$__hbM[$t95] = chr($t96 & 255); $__hbM[$t95 + 1] = chr(($t96 >> 8) & 255); $__hbM[$t95 + 2] = chr(($t96 >> 16) & 255); $__hbM[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l2 + 272; $t98 = 4; if ($t97 + 8 > $__hbN) __oob($t97);
__st64($__hbM, $t97, $t98);
$t99 = $l2 + 264; $t100 = 1; if ($t99 + 8 > $__hbN) __oob($t99);
__st64($__hbM, $t99, $t100);
$t101 = $l1 + 540; if ($t101 + 4 > $__hbN) __oob($t101);
$t102 = $l2 + 348; $t103 = unpack('V', $__hbM, $t101)[1]; if ($t102 + 4 > $__hbN) __oob($t102);
$__hbM[$t102] = chr($t103 & 255); $__hbM[$t102 + 1] = chr(($t103 >> 8) & 255); $__hbM[$t102 + 2] = chr(($t103 >> 16) & 255); $__hbM[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l1 + 544; if ($t104 + 4 > $__hbN) __oob($t104);
$l4 = unpack('V', $__hbM, $t104)[1];
$t105 = $l2 + 336; $t106 = $l4; if ($t105 + 4 > $__hbN) __oob($t105);
$__hbM[$t105] = chr($t106 & 255); $__hbM[$t105 + 1] = chr(($t106 >> 8) & 255); $__hbM[$t105 + 2] = chr(($t106 >> 16) & 255); $__hbM[$t105 + 3] = chr(($t106 >> 24) & 255);
$t107 = $l2 + 320; $t108 = $l4; if ($t107 + 4 > $__hbN) __oob($t107);
$__hbM[$t107] = chr($t108 & 255); $__hbM[$t107 + 1] = chr(($t108 >> 8) & 255); $__hbM[$t107 + 2] = chr(($t108 >> 16) & 255); $__hbM[$t107 + 3] = chr(($t108 >> 24) & 255);
$t109 = $l2 + 284; $t110 = $l4; if ($t109 + 4 > $__hbN) __oob($t109);
$__hbM[$t109] = chr($t110 & 255); $__hbM[$t109 + 1] = chr(($t110 >> 8) & 255); $__hbM[$t109 + 2] = chr(($t110 >> 16) & 255); $__hbM[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l2 + 48; if ($t111 + 8 > $__hbN) __oob($t111);
$t112 = $l2 + 256; $t113 = unpack('P', $__hbM, $t111)[1]; if ($t112 + 8 > $__hbN) __oob($t112);
__st64($__hbM, $t112, $t113);
$t114 = f754($l4, $l5, $l3, ($l2 + 256) & 0xFFFFFFFF);
$l4 = $t114;
$t115 = $l2 + 388; $t116 = -4294967290; if ($t115 + 8 > $__hbN) __oob($t115);
__st64($__hbM, $t115, $t116);
$t117 = $l2 + 384; $t118 = 1068720; if ($t117 + 4 > $__hbN) __oob($t117);
$__hbM[$t117] = chr($t118 & 255); $__hbM[$t117 + 1] = chr(($t118 >> 8) & 255); $__hbM[$t117 + 2] = chr(($t118 >> 16) & 255); $__hbM[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l2 + 380; $t120 = ($l5 + 7) & 0xFFFFFFFF; if ($t119 + 4 > $__hbN) __oob($t119);
$__hbM[$t119] = chr($t120 & 255); $__hbM[$t119 + 1] = chr(($t120 >> 8) & 255); $__hbM[$t119 + 2] = chr(($t120 >> 16) & 255); $__hbM[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l2 + 376; $t122 = ($l5 + 1) & 0xFFFFFFFF; if ($t121 + 4 > $__hbN) __oob($t121);
$__hbM[$t121] = chr($t122 & 255); $__hbM[$t121 + 1] = chr(($t122 >> 8) & 255); $__hbM[$t121 + 2] = chr(($t122 >> 16) & 255); $__hbM[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = f425($l1, ($l2 + 376) & 0xFFFFFFFF);
$l6 = $t123;
$t124 = $l1 + 544; if ($t124 + 4 > $__hbN) __oob($t124);
$l7 = unpack('V', $__hbM, $t124)[1];
$t125 = $l2 + 248; if ($t125 + 8 > $__hbN) __oob($t125);
$t126 = $l2 + 360; $t127 = unpack('P', $__hbM, $t125)[1]; if ($t126 + 8 > $__hbN) __oob($t126);
__st64($__hbM, $t126, $t127);
$t128 = $l2 + 240; if ($t128 + 8 > $__hbN) __oob($t128);
$t129 = $l2 + 352; $t130 = unpack('P', $__hbM, $t128)[1]; if ($t129 + 8 > $__hbN) __oob($t129);
__st64($__hbM, $t129, $t130);
$t131 = f411($l7, $l5, $l3, 0, $l6, 0, ($l2 + 352) & 0xFFFFFFFF);
$l6 = $t131;
$t132 = $l1 + 544; if ($t132 + 4 > $__hbN) __oob($t132);
$l1 = unpack('V', $__hbM, $t132)[1];
f417(($l2 + 352) & 0xFFFFFFFF, $l1, 5, $l4);
$t133 = f405($l1, $l5, $l3, $l6, ($l2 + 352) & 0xFFFFFFFF, 0);
$l4 = $t133;
break 4;
} while (false);
f337($l1);
} while (false);
$t134 = $l1 + 548; if ($t134 + 4 > $__hbN) __oob($t134);
$l6 = unpack('V', $__hbM, $t134)[1];
$t135 = $l1 + 304; if ($t135 + 4 > $__hbN) __oob($t135);
$t136 = $l1 + 308; if ($t136 + 4 > $__hbN) __oob($t136);
f746(($l2 + 40) & 0xFFFFFFFF, $l6, unpack('V', $__hbM, $t135)[1], unpack('V', $__hbM, $t136)[1]);
do {
do {
$t137 = $l2 + 40; if ($t137 + 4 > $__hbN) __oob($t137);
$l3 = unpack('V', $__hbM, $t137)[1];
$t138 = ($l3 === 0);
if ($t138) { break 1; }
$t139 = $l2 + 44; if ($t139 + 4 > $__hbN) __oob($t139);
f396(($l2 + 32) & 0xFFFFFFFF, $l3, unpack('V', $__hbM, $t139)[1], 1068726, 8);
$t140 = $l2 + 32; if ($t140 + 4 > $__hbN) __oob($t140);
$t141 = (unpack('V', $__hbM, $t140)[1]) & 1;
if ($t141) { break 2; }
} while (false);
$t142 = f755($l1, $l5, 1);
$l4 = $t142;
break 3;
} while (false);
$t143 = $l1 + 48; if ($t143 + 4 > $__hbN) __oob($t143);
$t144 = $l2 + 36; if ($t144 + 4 > $__hbN) __oob($t144);
$l3 = ((unpack('V', $__hbM, $t144)[1]) + $l6) & 0xFFFFFFFF;
$t145 = $l1 + 56; $t146 = ((unpack('V', $__hbM, $t143)[1]) + $l3) & 0xFFFFFFFF; if ($t145 + 4 > $__hbN) __oob($t145);
$__hbM[$t145] = chr($t146 & 255); $__hbM[$t145 + 1] = chr(($t146 >> 8) & 255); $__hbM[$t145 + 2] = chr(($t146 >> 16) & 255); $__hbM[$t145 + 3] = chr(($t146 >> 24) & 255);
f747(($l2 + 256) & 0xFFFFFFFF, $l1);
$t147 = $l2 + 256; if ($t147 + 8 > $__hbN) __oob($t147);
$l11 = unpack('P', $__hbM, $t147)[1];
$t148 = $l2 + 264; if ($t148 + 8 > $__hbN) __oob($t148);
$t149 = $l1 + 296; $t150 = unpack('P', $__hbM, $t148)[1]; if ($t149 + 8 > $__hbN) __oob($t149);
__st64($__hbM, $t149, $t150);
$t151 = $l1 + 288; $t152 = $l11; if ($t151 + 8 > $__hbN) __oob($t151);
__st64($__hbM, $t151, $t152);
$t153 = $l1 + 304; if ($t153 + 4 > $__hbN) __oob($t153);
$t154 = $l1 + 308; if ($t154 + 4 > $__hbN) __oob($t154);
f522(($l2 + 24) & 0xFFFFFFFF, unpack('V', $__hbM, $t153)[1], unpack('V', $__hbM, $t154)[1], $l3, 1068736);
$t155 = $l2 + 24; if ($t155 + 4 > $__hbN) __oob($t155);
$t156 = $l2 + 28; if ($t156 + 4 > $__hbN) __oob($t156);
f397(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__hbM, $t155)[1], unpack('V', $__hbM, $t156)[1]);
$t157 = $l1 + 48; if ($t157 + 4 > $__hbN) __oob($t157);
$t158 = $l2 + 20; if ($t158 + 4 > $__hbN) __oob($t158);
$t159 = $l2 + 16; if ($t159 + 4 > $__hbN) __oob($t159);
$l7 = ((unpack('V', $__hbM, $t159)[1]) & 1) ? (((($l3 + (unpack('V', $__hbM, $t158)[1])) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF) : $l3;
$t160 = $l1 + 56; $t161 = ((unpack('V', $__hbM, $t157)[1]) + $l7) & 0xFFFFFFFF; if ($t160 + 4 > $__hbN) __oob($t160);
$__hbM[$t160] = chr($t161 & 255); $__hbM[$t160 + 1] = chr(($t161 >> 8) & 255); $__hbM[$t160 + 2] = chr(($t161 >> 16) & 255); $__hbM[$t160 + 3] = chr(($t161 >> 24) & 255);
f747(($l2 + 256) & 0xFFFFFFFF, $l1);
$t162 = $l2 + 256; if ($t162 + 8 > $__hbN) __oob($t162);
$l11 = unpack('P', $__hbM, $t162)[1];
$t163 = $l2 + 264; if ($t163 + 8 > $__hbN) __oob($t163);
$t164 = $l1 + 296; $t165 = unpack('P', $__hbM, $t163)[1]; if ($t164 + 8 > $__hbN) __oob($t164);
__st64($__hbM, $t164, $t165);
$t166 = $l1 + 288; $t167 = $l11; if ($t166 + 8 > $__hbN) __oob($t166);
__st64($__hbM, $t166, $t167);
do {
$t168 = $l4;
if ($t168) { break 1; }
$t169 = $l2 + 340; $t170 = 4294967295; if ($t169 + 8 > $__hbN) __oob($t169);
__st64($__hbM, $t169, $t170);
$t171 = $l2 + 332; $t172 = 0; if ($t171 + 4 > $__hbN) __oob($t171);
$__hbM[$t171] = chr($t172 & 255); $__hbM[$t171 + 1] = chr(($t172 >> 8) & 255); $__hbM[$t171 + 2] = chr(($t172 >> 16) & 255); $__hbM[$t171 + 3] = chr(($t172 >> 24) & 255);
$t173 = $l2 + 324; $t174 = 4; if ($t173 + 8 > $__hbN) __oob($t173);
__st64($__hbM, $t173, $t174);
$t175 = $l2 + 316; $t176 = 0; if ($t175 + 4 > $__hbN) __oob($t175);
$__hbM[$t175] = chr($t176 & 255); $__hbM[$t175 + 1] = chr(($t176 >> 8) & 255); $__hbM[$t175 + 2] = chr(($t176 >> 16) & 255); $__hbM[$t175 + 3] = chr(($t176 >> 24) & 255);
$t177 = $l2 + 308; $t178 = 4; if ($t177 + 8 > $__hbN) __oob($t177);
__st64($__hbM, $t177, $t178);
$t179 = $l2 + 296; $t180 = 0; if ($t179 + 4 > $__hbN) __oob($t179);
$__hbM[$t179] = chr($t180 & 255); $__hbM[$t179 + 1] = chr(($t180 >> 8) & 255); $__hbM[$t179 + 2] = chr(($t180 >> 16) & 255); $__hbM[$t179 + 3] = chr(($t180 >> 24) & 255);
$t181 = $l2 + 280; $t182 = 0; if ($t181 + 4 > $__hbN) __oob($t181);
$__hbM[$t181] = chr($t182 & 255); $__hbM[$t181 + 1] = chr(($t182 >> 8) & 255); $__hbM[$t181 + 2] = chr(($t182 >> 16) & 255); $__hbM[$t181 + 3] = chr(($t182 >> 24) & 255);
$t183 = $l2 + 272; $t184 = 4; if ($t183 + 8 > $__hbN) __oob($t183);
__st64($__hbM, $t183, $t184);
$t185 = $l2 + 264; $t186 = 1; if ($t185 + 8 > $__hbN) __oob($t185);
__st64($__hbM, $t185, $t186);
$t187 = $l2 + 260; $t188 = $l3; if ($t187 + 4 > $__hbN) __oob($t187);
$__hbM[$t187] = chr($t188 & 255); $__hbM[$t187 + 1] = chr(($t188 >> 8) & 255); $__hbM[$t187 + 2] = chr(($t188 >> 16) & 255); $__hbM[$t187 + 3] = chr(($t188 >> 24) & 255);
$t189 = $l2 + 256; $t190 = $l6; if ($t189 + 4 > $__hbN) __oob($t189);
$__hbM[$t189] = chr($t190 & 255); $__hbM[$t189 + 1] = chr(($t190 >> 8) & 255); $__hbM[$t189 + 2] = chr(($t190 >> 16) & 255); $__hbM[$t189 + 3] = chr(($t190 >> 24) & 255);
$t191 = $l1 + 540; if ($t191 + 4 > $__hbN) __oob($t191);
$t192 = $l2 + 348; $t193 = unpack('V', $__hbM, $t191)[1]; if ($t192 + 4 > $__hbN) __oob($t192);
$__hbM[$t192] = chr($t193 & 255); $__hbM[$t192 + 1] = chr(($t193 >> 8) & 255); $__hbM[$t192 + 2] = chr(($t193 >> 16) & 255); $__hbM[$t192 + 3] = chr(($t193 >> 24) & 255);
$t194 = $l1 + 544; if ($t194 + 4 > $__hbN) __oob($t194);
$l4 = unpack('V', $__hbM, $t194)[1];
$t195 = $l2 + 336; $t196 = $l4; if ($t195 + 4 > $__hbN) __oob($t195);
$__hbM[$t195] = chr($t196 & 255); $__hbM[$t195 + 1] = chr(($t196 >> 8) & 255); $__hbM[$t195 + 2] = chr(($t196 >> 16) & 255); $__hbM[$t195 + 3] = chr(($t196 >> 24) & 255);
$t197 = $l2 + 320; $t198 = $l4; if ($t197 + 4 > $__hbN) __oob($t197);
$__hbM[$t197] = chr($t198 & 255); $__hbM[$t197 + 1] = chr(($t198 >> 8) & 255); $__hbM[$t197 + 2] = chr(($t198 >> 16) & 255); $__hbM[$t197 + 3] = chr(($t198 >> 24) & 255);
$t199 = $l2 + 284; $t200 = $l4; if ($t199 + 4 > $__hbN) __oob($t199);
$__hbM[$t199] = chr($t200 & 255); $__hbM[$t199 + 1] = chr(($t200 >> 8) & 255); $__hbM[$t199 + 2] = chr(($t200 >> 16) & 255); $__hbM[$t199 + 3] = chr(($t200 >> 24) & 255);
$t201 = f754($l4, $l5, $l7, ($l2 + 256) & 0xFFFFFFFF);
$l4 = $t201;
$t202 = $l2 + 364; $t203 = -4294967290; if ($t202 + 8 > $__hbN) __oob($t202);
__st64($__hbM, $t202, $t203);
$t204 = $l2 + 360; $t205 = 1068720; if ($t204 + 4 > $__hbN) __oob($t204);
$__hbM[$t204] = chr($t205 & 255); $__hbM[$t204 + 1] = chr(($t205 >> 8) & 255); $__hbM[$t204 + 2] = chr(($t205 >> 16) & 255); $__hbM[$t204 + 3] = chr(($t205 >> 24) & 255);
$t206 = $l2 + 356; $t207 = ($l5 + 7) & 0xFFFFFFFF; if ($t206 + 4 > $__hbN) __oob($t206);
$__hbM[$t206] = chr($t207 & 255); $__hbM[$t206 + 1] = chr(($t207 >> 8) & 255); $__hbM[$t206 + 2] = chr(($t207 >> 16) & 255); $__hbM[$t206 + 3] = chr(($t207 >> 24) & 255);
$t208 = $l2 + 352; $t209 = ($l5 + 1) & 0xFFFFFFFF; if ($t208 + 4 > $__hbN) __oob($t208);
$__hbM[$t208] = chr($t209 & 255); $__hbM[$t208 + 1] = chr(($t209 >> 8) & 255); $__hbM[$t208 + 2] = chr(($t209 >> 16) & 255); $__hbM[$t208 + 3] = chr(($t209 >> 24) & 255);
$t210 = f425($l1, ($l2 + 352) & 0xFFFFFFFF);
$l8 = $t210;
$t211 = $l1 + 544; if ($t211 + 4 > $__hbN) __oob($t211);
$l9 = unpack('V', $__hbM, $t211)[1];
$t212 = $l2 + 248; if ($t212 + 8 > $__hbN) __oob($t212);
$t213 = $l2 + 384; $t214 = unpack('P', $__hbM, $t212)[1]; if ($t213 + 8 > $__hbN) __oob($t213);
__st64($__hbM, $t213, $t214);
$t215 = $l2 + 240; if ($t215 + 8 > $__hbN) __oob($t215);
$t216 = $l2 + 376; $t217 = unpack('P', $__hbM, $t215)[1]; if ($t216 + 8 > $__hbN) __oob($t216);
__st64($__hbM, $t216, $t217);
$t218 = f411($l9, $l5, $l6, 0, $l8, 0, ($l2 + 376) & 0xFFFFFFFF);
$l6 = $t218;
$t219 = $l2 + 388; $t220 = -4294967290; if ($t219 + 8 > $__hbN) __oob($t219);
__st64($__hbM, $t219, $t220);
$t221 = $l2 + 384; $t222 = 1068720; if ($t221 + 4 > $__hbN) __oob($t221);
$__hbM[$t221] = chr($t222 & 255); $__hbM[$t221 + 1] = chr(($t222 >> 8) & 255); $__hbM[$t221 + 2] = chr(($t222 >> 16) & 255); $__hbM[$t221 + 3] = chr(($t222 >> 24) & 255);
$t223 = $l2 + 380; $t224 = ($l7 + 4294967295) & 0xFFFFFFFF; if ($t223 + 4 > $__hbN) __oob($t223);
$__hbM[$t223] = chr($t224 & 255); $__hbM[$t223 + 1] = chr(($t224 >> 8) & 255); $__hbM[$t223 + 2] = chr(($t224 >> 16) & 255); $__hbM[$t223 + 3] = chr(($t224 >> 24) & 255);
$t225 = $l2 + 376; $t226 = ($l3 + 2) & 0xFFFFFFFF; if ($t225 + 4 > $__hbN) __oob($t225);
$__hbM[$t225] = chr($t226 & 255); $__hbM[$t225 + 1] = chr(($t226 >> 8) & 255); $__hbM[$t225 + 2] = chr(($t226 >> 16) & 255); $__hbM[$t225 + 3] = chr(($t226 >> 24) & 255);
$t227 = f425($l1, ($l2 + 376) & 0xFFFFFFFF);
$l8 = $t227;
$t228 = $l1 + 544; if ($t228 + 4 > $__hbN) __oob($t228);
$t229 = f756(unpack('V', $__hbM, $t228)[1], $l3, $l7, 0, $l8);
$l3 = $t229;
$t230 = $l1 + 544; if ($t230 + 4 > $__hbN) __oob($t230);
$l1 = unpack('V', $__hbM, $t230)[1];
f417(($l2 + 400) & 0xFFFFFFFF, $l1, 5, $l4);
$t231 = f405($l1, $l5, $l7, $l6, ($l2 + 400) & 0xFFFFFFFF, $l3);
$l4 = $t231;
break 3;
} while (false);
$t232 = $l2 + 388; $t233 = -4294967290; if ($t232 + 8 > $__hbN) __oob($t232);
__st64($__hbM, $t232, $t233);
$t234 = $l2 + 384; $t235 = 1068720; if ($t234 + 4 > $__hbN) __oob($t234);
$__hbM[$t234] = chr($t235 & 255); $__hbM[$t234 + 1] = chr(($t235 >> 8) & 255); $__hbM[$t234 + 2] = chr(($t235 >> 16) & 255); $__hbM[$t234 + 3] = chr(($t235 >> 24) & 255);
$t236 = $l2 + 380; $t237 = ($l5 + 7) & 0xFFFFFFFF; if ($t236 + 4 > $__hbN) __oob($t236);
$__hbM[$t236] = chr($t237 & 255); $__hbM[$t236 + 1] = chr(($t237 >> 8) & 255); $__hbM[$t236 + 2] = chr(($t237 >> 16) & 255); $__hbM[$t236 + 3] = chr(($t237 >> 24) & 255);
$t238 = $l2 + 376; $t239 = ($l5 + 1) & 0xFFFFFFFF; if ($t238 + 4 > $__hbN) __oob($t238);
$__hbM[$t238] = chr($t239 & 255); $__hbM[$t238 + 1] = chr(($t239 >> 8) & 255); $__hbM[$t238 + 2] = chr(($t239 >> 16) & 255); $__hbM[$t238 + 3] = chr(($t239 >> 24) & 255);
$t240 = f425($l1, ($l2 + 376) & 0xFFFFFFFF);
$l4 = $t240;
$t241 = $l1 + 544; if ($t241 + 4 > $__hbN) __oob($t241);
$l8 = unpack('V', $__hbM, $t241)[1];
$t242 = $l2 + 248; if ($t242 + 8 > $__hbN) __oob($t242);
$t243 = $l2 + 264; $t244 = unpack('P', $__hbM, $t242)[1]; if ($t243 + 8 > $__hbN) __oob($t243);
__st64($__hbM, $t243, $t244);
$t245 = $l2 + 240; if ($t245 + 8 > $__hbN) __oob($t245);
$t246 = $l2 + 256; $t247 = unpack('P', $__hbM, $t245)[1]; if ($t246 + 8 > $__hbN) __oob($t246);
__st64($__hbM, $t246, $t247);
$t248 = f411($l8, $l5, $l6, 0, $l4, 0, ($l2 + 256) & 0xFFFFFFFF);
$l4 = $t248;
$t249 = $l2 + 268; $t250 = -4294967290; if ($t249 + 8 > $__hbN) __oob($t249);
__st64($__hbM, $t249, $t250);
$t251 = $l2 + 264; $t252 = 1068720; if ($t251 + 4 > $__hbN) __oob($t251);
$__hbM[$t251] = chr($t252 & 255); $__hbM[$t251 + 1] = chr(($t252 >> 8) & 255); $__hbM[$t251 + 2] = chr(($t252 >> 16) & 255); $__hbM[$t251 + 3] = chr(($t252 >> 24) & 255);
$t253 = $l2 + 260; $t254 = ($l7 + 4294967295) & 0xFFFFFFFF; if ($t253 + 4 > $__hbN) __oob($t253);
$__hbM[$t253] = chr($t254 & 255); $__hbM[$t253 + 1] = chr(($t254 >> 8) & 255); $__hbM[$t253 + 2] = chr(($t254 >> 16) & 255); $__hbM[$t253 + 3] = chr(($t254 >> 24) & 255);
$t255 = $l2 + 256; $t256 = ($l3 + 2) & 0xFFFFFFFF; if ($t255 + 4 > $__hbN) __oob($t255);
$__hbM[$t255] = chr($t256 & 255); $__hbM[$t255 + 1] = chr(($t256 >> 8) & 255); $__hbM[$t255 + 2] = chr(($t256 >> 16) & 255); $__hbM[$t255 + 3] = chr(($t256 >> 24) & 255);
$t257 = f425($l1, ($l2 + 256) & 0xFFFFFFFF);
$l8 = $t257;
$t258 = $l1 + 544; if ($t258 + 4 > $__hbN) __oob($t258);
$t259 = f756(unpack('V', $__hbM, $t258)[1], $l3, $l7, 0, $l8);
$l8 = $t259;
$t260 = $l1 + 304; if ($t260 + 4 > $__hbN) __oob($t260);
$t261 = $l1 + 308; if ($t261 + 4 > $__hbN) __oob($t261);
f757(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t260)[1], unpack('V', $__hbM, $t261)[1], $l6, $l3, 1068752);
$t262 = $l1 + 544; if ($t262 + 4 > $__hbN) __oob($t262);
$t263 = $l2 + 8; if ($t263 + 4 > $__hbN) __oob($t263);
$l9 = unpack('V', $__hbM, $t263)[1];
$t264 = $l2 + 12; if ($t264 + 4 > $__hbN) __oob($t264);
$l10 = unpack('V', $__hbM, $t264)[1];
$t265 = f404(unpack('V', $__hbM, $t262)[1], $l6, $l3, $l9, $l10, $l9, $l10);
$l3 = $t265;
$t266 = $l1 + 544; if ($t266 + 4 > $__hbN) __oob($t266);
$l1 = unpack('V', $__hbM, $t266)[1];
f417(($l2 + 352) & 0xFFFFFFFF, $l1, 0, $l3);
$t267 = f405($l1, $l5, $l7, $l4, ($l2 + 352) & 0xFFFFFFFF, $l8);
$l4 = $t267;
break 2;
} while (false);
$t268 = $l2 + 268; $t269 = -4294967290; if ($t268 + 8 > $__hbN) __oob($t268);
__st64($__hbM, $t268, $t269);
$t270 = $l2 + 264; $t271 = 1068720; if ($t270 + 4 > $__hbN) __oob($t270);
$__hbM[$t270] = chr($t271 & 255); $__hbM[$t270 + 1] = chr(($t271 >> 8) & 255); $__hbM[$t270 + 2] = chr(($t271 >> 16) & 255); $__hbM[$t270 + 3] = chr(($t271 >> 24) & 255);
$t272 = $l2 + 260; $t273 = ($l5 + 7) & 0xFFFFFFFF; if ($t272 + 4 > $__hbN) __oob($t272);
$__hbM[$t272] = chr($t273 & 255); $__hbM[$t272 + 1] = chr(($t273 >> 8) & 255); $__hbM[$t272 + 2] = chr(($t273 >> 16) & 255); $__hbM[$t272 + 3] = chr(($t273 >> 24) & 255);
$t274 = $l2 + 256; $t275 = ($l5 + 1) & 0xFFFFFFFF; if ($t274 + 4 > $__hbN) __oob($t274);
$__hbM[$t274] = chr($t275 & 255); $__hbM[$t274 + 1] = chr(($t275 >> 8) & 255); $__hbM[$t274 + 2] = chr(($t275 >> 16) & 255); $__hbM[$t274 + 3] = chr(($t275 >> 24) & 255);
$t276 = f425($l1, ($l2 + 256) & 0xFFFFFFFF);
$l4 = $t276;
$t277 = $l1 + 544; if ($t277 + 4 > $__hbN) __oob($t277);
$l6 = unpack('V', $__hbM, $t277)[1];
$t278 = $l2 + 248; if ($t278 + 8 > $__hbN) __oob($t278);
$t279 = $l2 + 384; $t280 = unpack('P', $__hbM, $t278)[1]; if ($t279 + 8 > $__hbN) __oob($t279);
__st64($__hbM, $t279, $t280);
$t281 = $l2 + 240; if ($t281 + 8 > $__hbN) __oob($t281);
$t282 = $l2 + 376; $t283 = unpack('P', $__hbM, $t281)[1]; if ($t282 + 8 > $__hbN) __oob($t282);
__st64($__hbM, $t282, $t283);
$t284 = f411($l6, $l5, $l3, 0, $l4, 0, ($l2 + 376) & 0xFFFFFFFF);
$l4 = $t284;
$t285 = $l1 + 544; if ($t285 + 4 > $__hbN) __oob($t285);
$l1 = unpack('V', $__hbM, $t285)[1];
$t286 = $l2 + 388; $t287 = $l1; if ($t286 + 4 > $__hbN) __oob($t286);
$__hbM[$t286] = chr($t287 & 255); $__hbM[$t286 + 1] = chr(($t287 >> 8) & 255); $__hbM[$t286 + 2] = chr(($t287 >> 16) & 255); $__hbM[$t286 + 3] = chr(($t287 >> 24) & 255);
$t288 = $l2 + 384; $t289 = 0; if ($t288 + 4 > $__hbN) __oob($t288);
$__hbM[$t288] = chr($t289 & 255); $__hbM[$t288 + 1] = chr(($t289 >> 8) & 255); $__hbM[$t288 + 2] = chr(($t289 >> 16) & 255); $__hbM[$t288 + 3] = chr(($t289 >> 24) & 255);
$t290 = $l2 + 376; $t291 = 4; if ($t290 + 8 > $__hbN) __oob($t290);
__st64($__hbM, $t290, $t291);
$t292 = f405($l1, $l5, $l3, $l4, ($l2 + 376) & 0xFFFFFFFF, 0);
$l4 = $t292;
} while (false);
$l3 = 1;
break 4;
} while (false);
$l3 = 1;
$t293 = f755($l1, $l5, 1);
$l4 = $t293;
break 3;
} while (false);
$t294 = $l2 + 132; if ($t294 + 4 > $__hbN) __oob($t294);
$l9 = unpack('V', $__hbM, $t294)[1];
f757(($l2 + 120) & 0xFFFFFFFF, $l3, $l7, 1, $l9, 1068784);
$t295 = $l2 + 120; if ($t295 + 4 > $__hbN) __oob($t295);
$l4 = unpack('V', $__hbM, $t295)[1];
$t296 = $l2 + 124; if ($t296 + 4 > $__hbN) __oob($t296);
$l7 = unpack('V', $__hbM, $t296)[1];
f2612(($l2 + 112) & 0xFFFFFFFF, $l4, $l7, 1068800, 7);
do {
do {
$t297 = $l2 + 112; if ($t297 + 4 > $__hbN) __oob($t297);
$l3 = unpack('V', $__hbM, $t297)[1];
$t298 = ($l3 === 0);
if ($t298) { break 1; }
$t299 = $l2 + 116; if ($t299 + 4 > $__hbN) __oob($t299);
$l8 = unpack('V', $__hbM, $t299)[1];
break 2;
} while (false);
f2612(($l2 + 104) & 0xFFFFFFFF, $l4, $l7, 1068200, 7);
$t300 = $l2 + 108; if ($t300 + 4 > $__hbN) __oob($t300);
$l8 = unpack('V', $__hbM, $t300)[1];
$t301 = $l2 + 104; if ($t301 + 4 > $__hbN) __oob($t301);
$l3 = unpack('V', $__hbM, $t301)[1];
} while (false);
do {
$t302 = $l3;
if ($t302) { break 1; }
f2612(($l2 + 96) & 0xFFFFFFFF, $l4, $l7, 1068207, 7);
$t303 = $l2 + 100; if ($t303 + 4 > $__hbN) __oob($t303);
$l8 = unpack('V', $__hbM, $t303)[1];
$t304 = $l2 + 96; if ($t304 + 4 > $__hbN) __oob($t304);
$l3 = unpack('V', $__hbM, $t304)[1];
} while (false);
f2817(($l2 + 88) & 0xFFFFFFFF, $l4, $l7);
do {
do {
$t305 = $l3;
if ($t305) { break 1; }
$t306 = $l2 + 92; if ($t306 + 4 > $__hbN) __oob($t306);
$l7 = unpack('V', $__hbM, $t306)[1];
$t307 = $l2 + 88; if ($t307 + 4 > $__hbN) __oob($t307);
$l8 = unpack('V', $__hbM, $t307)[1];
break 2;
} while (false);
f2817(($l2 + 80) & 0xFFFFFFFF, $l3, $l8);
$t308 = $l2 + 84; if ($t308 + 4 > $__hbN) __oob($t308);
$l7 = unpack('V', $__hbM, $t308)[1];
$t309 = $l2 + 80; if ($t309 + 4 > $__hbN) __oob($t309);
$l8 = unpack('V', $__hbM, $t309)[1];
} while (false);
do {
do {
do {
$t310 = $l1 + 544; if ($t310 + 4 > $__hbN) __oob($t310);
$l10 = unpack('V', $__hbM, $t310)[1];
$t311 = $l10 + 8; if ($t311 + 4 > $__hbN) __oob($t311);
$l3 = unpack('V', $__hbM, $t311)[1];
$t312 = $l3 + 16; if ($t312 + 4 > $__hbN) __oob($t312);
$l4 = unpack('V', $__hbM, $t312)[1];
$t313 = ($l4 < 16);
if ($t313) { break 1; }
$l4 = (($l4 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t314 = $l3; if ($t314 + 4 > $__hbN) __oob($t314);
$t315 = ($l4 < (unpack('V', $__hbM, $t314)[1]));
if ($t315) { break 1; }
$t316 = $l3 + 16; $t317 = $l4; if ($t316 + 4 > $__hbN) __oob($t316);
$__hbM[$t316] = chr($t317 & 255); $__hbM[$t316 + 1] = chr(($t317 >> 8) & 255); $__hbM[$t316 + 2] = chr(($t317 >> 16) & 255); $__hbM[$t316 + 3] = chr(($t317 >> 24) & 255);
break 2;
} while (false);
$t318 = f2853($l10, 4, 16);
$l4 = $t318;
$t319 = ($l4 === 0);
if ($t319) { break 2; }
} while (false);
$t320 = $l4 + 12; $t321 = $l7; if ($t320 + 4 > $__hbN) __oob($t320);
$__hbM[$t320] = chr($t321 & 255); $__hbM[$t320 + 1] = chr(($t321 >> 8) & 255); $__hbM[$t320 + 2] = chr(($t321 >> 16) & 255); $__hbM[$t320 + 3] = chr(($t321 >> 24) & 255);
$t322 = $l4 + 8; $t323 = $l8; if ($t322 + 4 > $__hbN) __oob($t322);
$__hbM[$t322] = chr($t323 & 255); $__hbM[$t322 + 1] = chr(($t323 >> 8) & 255); $__hbM[$t322 + 2] = chr(($t323 >> 16) & 255); $__hbM[$t322 + 3] = chr(($t323 >> 24) & 255);
$l3 = ((($l6 + $l9) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$t324 = $l4 + 4; $t325 = $l3; if ($t324 + 4 > $__hbN) __oob($t324);
$__hbM[$t324] = chr($t325 & 255); $__hbM[$t324 + 1] = chr(($t325 >> 8) & 255); $__hbM[$t324 + 2] = chr(($t325 >> 16) & 255); $__hbM[$t324 + 3] = chr(($t325 >> 24) & 255);
$t326 = $l4; $t327 = $l5; if ($t326 + 4 > $__hbN) __oob($t326);
$__hbM[$t326] = chr($t327 & 255); $__hbM[$t326 + 1] = chr(($t327 >> 8) & 255); $__hbM[$t326 + 2] = chr(($t327 >> 16) & 255); $__hbM[$t326 + 3] = chr(($t327 >> 24) & 255);
$t328 = $l1 + 48; if ($t328 + 4 > $__hbN) __oob($t328);
$t329 = $l1 + 56; $t330 = ((unpack('V', $__hbM, $t328)[1]) + $l3) & 0xFFFFFFFF; if ($t329 + 4 > $__hbN) __oob($t329);
$__hbM[$t329] = chr($t330 & 255); $__hbM[$t329 + 1] = chr(($t330 >> 8) & 255); $__hbM[$t329 + 2] = chr(($t330 >> 16) & 255); $__hbM[$t329 + 3] = chr(($t330 >> 24) & 255);
f747(($l2 + 256) & 0xFFFFFFFF, $l1);
$t331 = $l2 + 264; if ($t331 + 8 > $__hbN) __oob($t331);
$l11 = unpack('P', $__hbM, $t331)[1];
$t332 = $l2 + 256; if ($t332 + 8 > $__hbN) __oob($t332);
$l12 = unpack('P', $__hbM, $t332)[1];
$l3 = 6;
break 2;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t333 = $l1 + 288; $t334 = $l12; if ($t333 + 8 > $__hbN) __oob($t333);
__st64($__hbM, $t333, $t334);
$t335 = $l1 + 296; $t336 = $l11; if ($t335 + 8 > $__hbN) __oob($t335);
__st64($__hbM, $t335, $t336);
} while (false);
f376(($l2 + 160) & 0xFFFFFFFF);
} while (false);
$t337 = $l0 + 4; $t338 = $l4; if ($t337 + 4 > $__hbN) __oob($t337);
$__hbM[$t337] = chr($t338 & 255); $__hbM[$t337 + 1] = chr(($t338 >> 8) & 255); $__hbM[$t337 + 2] = chr(($t338 >> 16) & 255); $__hbM[$t337 + 3] = chr(($t338 >> 24) & 255);
$t339 = $l0; $t340 = $l3; if ($t339 + 1 > $__hbN) __oob($t339);
$__hbM[$t339] = chr($t340 & 255);
$__hbG0 = ($l2 + 416) & 0xFFFFFFFF;
return;
} while (false);
f2984($l4, $l7, 0, $l3, 1068768);
throw new \RuntimeException('wasm trap: unreachable');
}

function f745($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0 + 304; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 288; if ($t1 + 8 > $__hbN) __oob($t1);
$l6 = unpack('P', $__hbM, $t1)[1];
f775(($l1 + 8) & 0xFFFFFFFF, $l0);
$t2 = $l1 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$t3 = $l1 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
f782($l0);
$t4 = $l0 + 544; if ($t4 + 4 > $__hbN) __oob($t4);
$l0 = ($l6 & 0xFFFFFFFF);
$l5 = ((__shru64($l6, 32)) & 0xFFFFFFFF);
$t5 = f404(unpack('V', $__hbM, $t4)[1], $l0, $l5, $l4, $l3, ($l2 + $l0) & 0xFFFFFFFF, ($l5 - $l0) & 0xFFFFFFFF);
$l0 = $t5;
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
}

function f746($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
do {
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
do {
do {
$t1 = ($l3 > $l1);
if ($t1) { break 1; }
$t2 = ($l3 !== $l1);
if ($t2) { break 2; }
break 3;
} while (false);
$t3 = (($l2 + $l1) & 0xFFFFFFFF); if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = (__s32((__s8_32(ord($__hbM[$t3])))) > __s32(4294967231));
if ($t4) { break 2; }
} while (false);
$l2 = 0;
break 2;
} while (false);
$l2 = ($l2 + $l1) & 0xFFFFFFFF;
$l1 = ($l3 - $l1) & 0xFFFFFFFF;
} while (false);
$t5 = $l0 + 4; $t6 = $l1; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = $l2; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
}

function f747($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l1 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 48; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l1 + 64; $t3 = ((unpack('V', $__hbM, $t0)[1]) - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = f1257($l1);
f763($l0, $l1, $t4);
}

function f748($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
f634(($l1 + 8) & 0xFFFFFFFF, $l0);
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return ($l0 & 1) ? $l2 : 4294967295;
}

function f749($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l0 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$l4 = ord($__hbM[$t0]);
do {
do {
do {
do {
do {
do {
do {
$t1 = $l2;
if ($t1) { break 1; }
$t2 = (($l4 & 255) === 132);
if ($t2) { break 2; }
f830(($l3 + 8) & 0xFFFFFFFF, $l0);
$t3 = $l3 + 8; if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = $l3 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
f1367(($l3 + 32) & 0xFFFFFFFF, ord($__hbM[$t3]), unpack('V', $__hbM, $t4)[1]);
f283($l0, 132);
break 6;
} while (false);
$l2 = $l4 & 255;
$t5 = ($l2 === 107);
if ($t5) { break 2; }
$t6 = ($l2 === 132);
if ($t6) { break 3; }
f830($l3, $l0);
$t7 = $l3; if ($t7 + 1 > $__hbN) __oob($t7);
$t8 = $l3 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
f1367(($l3 + 32) & 0xFFFFFFFF, ord($__hbM[$t7]), unpack('V', $__hbM, $t8)[1]);
f780($l0, 132);
break 5;
} while (false);
f283($l0, 132);
break 3;
} while (false);
f1401(($l3 + 16) & 0xFFFFFFFF, $l0, $l1);
$t9 = $l0 + 544; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l0 + 548; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = f821(unpack('V', $__hbM, $t9)[1], $l1, unpack('V', $__hbM, $t10)[1], ($l3 + 16) & 0xFFFFFFFF);
$l0 = $t11;
break 4;
} while (false);
f780($l0, 132);
} while (false);
$t12 = $l3 + 32; $t13 = 64; if ($t12 + 1 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255);
$t14 = $l3 + 36; $t15 = ($l1 + 1) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l3 + 44; $t17 = 4294967295; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0 + 548; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l3 + 40; $t20 = ((unpack('V', $__hbM, $t18)[1]) + 4294967295) & 0xFFFFFFFF; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
$t21 = $l0 + 544; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = $l0 + 548; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = f821(unpack('V', $__hbM, $t21)[1], $l1, unpack('V', $__hbM, $t22)[1], ($l3 + 32) & 0xFFFFFFFF);
$l0 = $t23;
} while (false);
$__hbG0 = ($l3 + 48) & 0xFFFFFFFF;
return $l0;
}

function f750($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f830(($l2 + 8) & 0xFFFFFFFF, $l0);
$t0 = $l2 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2 + 8; if ($t1 + 1 > $__hbN) __oob($t1);
$l4 = ord($__hbM[$t1]);
f780($l0, 132);
$t2 = $l0 + 548; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
do {
do {
$t3 = $l0 + 544; if ($t3 + 4 > $__hbN) __oob($t3);
$l6 = unpack('V', $__hbM, $t3)[1];
$t4 = $l6 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$l7 = unpack('V', $__hbM, $t4)[1];
$t5 = $l7 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$l0 = unpack('V', $__hbM, $t5)[1];
$t6 = ($l0 < 20);
if ($t6) { break 1; }
$l0 = (($l0 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t7 = $l7; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = ($l0 < (unpack('V', $__hbM, $t7)[1]));
if ($t8) { break 1; }
$t9 = $l7 + 16; $t10 = $l0; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
break 2;
} while (false);
$t11 = f2853($l6, 4, 20);
$l0 = $t11;
$t12 = $l0;
if ($t12) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = $l0 + 16; $t14 = 4294967295; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 8; $t16 = $l4; if ($t15 + 1 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255);
$t17 = $l0 + 4; $t18 = $l5; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l1; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 12; $t22 = $l3; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
}

function f751($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l3;
f780($l0, 130);
$t0 = $l3 + 16; $t1 = 4294967295; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 8; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 548; if ($t4 + 4 > $__hbN) __oob($t4);
$l4 = unpack('V', $__hbM, $t4)[1];
$t5 = $l3 + 12; $t6 = $l4; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
f1389(($l3 + 20) & 0xFFFFFFFF, $l0, $l2);
$t7 = $l3 + 40; if ($t7 + 4 > $__hbN) __oob($t7);
$l2 = unpack('V', $__hbM, $t7)[1];
do {
do {
$t8 = $l3 + 36; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = ((unpack('V', $__hbM, $t8)[1]) !== 1);
if ($t9) { break 1; }
$t10 = $l3 + 44; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l3 + 56; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
break 2;
} while (false);
f2577($l3, ($l2 + 8) & 0xFFFFFFFF);
$t13 = $l3; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l3 + 4; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = f1351($l1, $l4, unpack('V', $__hbM, $t13)[1], unpack('V', $__hbM, $t14)[1]);
f306(($l0 + 320) & 0xFFFFFFFF, $t15);
$t16 = $l3 + 60; $t17 = 4294967295; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l2 + 4; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l3 + 56; $t20 = unpack('V', $__hbM, $t18)[1]; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l2; if ($t21 + 4 > $__hbN) __oob($t21);
$l2 = unpack('V', $__hbM, $t21)[1];
} while (false);
$t22 = $l3 + 52; $t23 = $l2; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l0 + 544; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = $l0 + 548; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = f812(unpack('V', $__hbM, $t24)[1], $l1, unpack('V', $__hbM, $t25)[1], ($l3 + 8) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF, ($l3 + 52) & 0xFFFFFFFF);
$l0 = $t26;
$__hbG0 = ($l3 + 64) & 0xFFFFFFFF;
return $l0;
}

function f752($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l2 + 8; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2; $t3 = 4; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l1 + 544; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l2 + 12; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$l3 = ($l1 + 152) & 0xFFFFFFFF;
while (true) {
do {
do {
do {
do {
do {
$t7 = $l1 + 296; if ($t7 + 1 > $__hbN) __oob($t7);
$l4 = ord($__hbM[$t7]);
$t8 = ($l4 === 0);
if ($t8) { break 1; }
$t9 = ($l4 === 107);
if ($t9) { break 1; }
$t10 = ($l4 === 130);
if ($t10) { break 1; }
$t11 = ($l4 === 141);
if ($t11) { break 1; }
$t12 = $l1 + 312; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = unpack('V', $__hbM, $t12)[1];
if ($t13) { break 1; }
do {
do {
$t14 = ($l4 === 1);
if ($t14) { break 1; }
$t15 = ($l4 === 109);
if ($t15) { break 2; }
$t16 = ($l4 !== 160);
if ($t16) { break 6; }
} while (false);
$t17 = f724($l3);
$t18 = $l2 + 16; $t19 = $t17; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
f542(($l2 + 16) & 0xFFFFFFFF);
break 5;
} while (false);
f764(($l2 + 16) & 0xFFFFFFFF, $l1);
$t20 = $l2 + 24; if ($t20 + 1 > $__hbN) __oob($t20);
$t21 = ((ord($__hbM[$t20])) === 132);
if ($t21) { break 2; }
f764(($l2 + 16) & 0xFFFFFFFF, $l1);
$t22 = $l2 + 24; if ($t22 + 1 > $__hbN) __oob($t22);
$t23 = ((ord($__hbM[$t22])) === 102);
if ($t23) { break 3; }
do {
$t24 = f1396($l1);
$l4 = $t24;
$t25 = ($l4 === 0);
if ($t25) { break 1; }
f286($l2, 0, $l4);
continue 7;
} while (false);
$l4 = 0;
$t26 = f1397($l1);
$l5 = $t26;
break 5;
} while (false);
$t27 = $l2 + 8; if ($t27 + 8 > $__hbN) __oob($t27);
$t28 = $l0 + 8; $t29 = unpack('P', $__hbM, $t27)[1]; if ($t28 + 8 > $__hbN) __oob($t28);
__st64($__hbM, $t28, $t29);
$t30 = $l2; if ($t30 + 8 > $__hbN) __oob($t30);
$t31 = $l0; $t32 = unpack('P', $__hbM, $t30)[1]; if ($t31 + 8 > $__hbN) __oob($t31);
__st64($__hbM, $t31, $t32);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
f337($l1);
f337($l1);
continue 4;
} while (false);
$l4 = 1;
$t33 = f1358($l1);
$l5 = $t33;
break 2;
} while (false);
$l4 = 0;
$t34 = f1386($l1);
$l5 = $t34;
} while (false);
f286($l2, $l4, $l5);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

