<?php
namespace AstroPHP\Internal\Generated;
final class C556 {
public static function f556($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l6 = ($__astroPHP_G0 - 192) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
do {
do {
do {
$t0 = $l1 + 312; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 0);
if ($t1) { break 1; }
$l7 = $l4;
$l8 = $l3;
break 2;
} while (false);
$l9 = ($l1 + 312) & 0xFFFFFFFF;
$l10 = ($l1 + 320) & 0xFFFFFFFF;
$l11 = ($l1 + 152) & 0xFFFFFFFF;
$l12 = ($l6 + 96) & 0xFFFFFFFF;
$l13 = ($l6 + 48) & 0xFFFFFFFF;
$l3 = $l3;
$l4 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
C510::f510(($l6 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, 1);
$t2 = $l1 + 288; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l21 = unpack('P', $__astroPHP_M, $t2)[1];
$t3 = $l1 + 296; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l15 = unpack('V', $__astroPHP_M, $t3)[1];
$l4 = $l15 & 255;
$l3 = (int)(($l4 === 129));
$l16 = ($l3) ? (((__shru64($l21, 32)) & 0xFFFFFFFF)) : $l14;
$l18 = ($l3) ? (($l21 & 0xFFFFFFFF)) : $l17;
$t4 = $l6 + 28; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l8 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l6 + 24; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l19 = ord($__astroPHP_M[$t5]);
do {
do {
do {
do {
do {
do {
do {
do {
$t6 = ($l3 === 0);
if ($t6) { break 1; }
$t7 = $l1 + 292; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l1 + 548; $t9 = unpack('V', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
C151::f151(($l6 + 112) & 0xFFFFFFFF, $l1);
$t10 = $l6 + 112; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l21 = unpack('P', $__astroPHP_M, $t10)[1];
$t11 = $l6 + 120; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l1 + 296; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$t14 = $l1 + 288; $t15 = $l21; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l5; $t17 = 1; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255);
$l4 = 0;
$t18 = $l1 + 552; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = ord($__astroPHP_M[$t18]);
if ($t19) { break 2; }
break 3;
} while (false);
$t20 = ($l4 !== 110);
if ($t20) { break 3; }
do {
$t21 = (($l19 & 255) === 38);
if ($t21) { break 1; }
$l4 = 0;
break 6;
} while (false);
$t22 = $l8 + 16; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l4 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l8 + 12; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l17 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l8 + 8; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l14 = ord($__astroPHP_M[$t24]);
break 6;
} while (false);
do {
do {
$t25 = $l1 + 160; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = unpack('V', $__astroPHP_M, $t25)[1];
if ($t26) { break 1; }
$l4 = 2147483648;
break 2;
} while (false);
C231::f231(($l6 + 112) & 0xFFFFFFFF, $l11);
$t27 = $l6 + 116; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$l21 = unpack('P', $__astroPHP_M, $t27)[1];
$t28 = $l6 + 112; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l4 = unpack('V', $__astroPHP_M, $t28)[1];
} while (false);
$t29 = $l1 + 312; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$l22 = unpack('P', $__astroPHP_M, $t29)[1];
$t30 = $l1 + 312; $t31 = 0; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l6 + 52; $t33 = $l21; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
$t34 = $l6 + 48; $t35 = $l4; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l1 + 296; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
$t37 = $l6 + 88; $t38 = unpack('P', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
$t39 = $l1 + 288; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$t40 = $l6 + 80; $t41 = unpack('P', $__astroPHP_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
__st64($__astroPHP_M, $t40, $t41);
$t42 = $l1 + 72; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
$t43 = $l6 + 40; $t44 = unpack('P', $__astroPHP_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
$t45 = $l1 + 64; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$t46 = $l6 + 32; $t47 = unpack('P', $__astroPHP_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
__st64($__astroPHP_M, $t46, $t47);
$t48 = $l1 + 328; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = $l6 + 108; $t50 = unpack('V', $__astroPHP_M, $t48)[1]; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l1 + 548; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = $l6 + 104; $t53 = unpack('V', $__astroPHP_M, $t51)[1]; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l1 + 206; if ($t54 < 0 || $t54 + 2 > $__astroPHP_N) __oob($t54);
$t55 = $l6 + 68; $t56 = (ord($__astroPHP_M[$t54]) | (ord($__astroPHP_M[$t54 + 1]) << 8)); if ($t55 < 0 || $t55 + 2 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255);
$t57 = $l1 + 36; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = $l6 + 64; $t59 = unpack('V', $__astroPHP_M, $t57)[1]; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l1 + 56; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = $l6 + 60; $t62 = unpack('V', $__astroPHP_M, $t60)[1]; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l6 + 96; $t64 = $l22; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
__st64($__astroPHP_M, $t63, $t64);
$t65 = $l1 + 553; if ($t65 < 0 || $t65 + 1 > $__astroPHP_N) __oob($t65);
$l4 = ord($__astroPHP_M[$t65]);
$t66 = C232::f232($l1);
$l7 = $t66;
do {
do {
$t67 = $l1 + 312; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = ((unpack('V', $__astroPHP_M, $t67)[1]) === 0);
if ($t68) { break 1; }
$t69 = $l1 + 553; $t70 = $l4; if ($t69 < 0 || $t69 + 1 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255);
__copy($__astroPHP_M, ($l6 + 112) & 0xFFFFFFFF, ($l6 + 32) & 0xFFFFFFFF, 80);
$t71 = $l6 + 180; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l7 = unpack('V', $__astroPHP_M, $t71)[1];
$t72 = $l6 + 176; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l20 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = $l6 + 188; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l17 = unpack('V', $__astroPHP_M, $t73)[1];
$t74 = $l6 + 184; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l4 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = $l6 + 160; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
$l21 = unpack('P', $__astroPHP_M, $t75)[1];
$t76 = $l6 + 168; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
$l22 = unpack('P', $__astroPHP_M, $t76)[1];
C207::f207($l1, ($l6 + 112) & 0xFFFFFFFF);
$t77 = $l1 + 296; $t78 = $l22; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
__st64($__astroPHP_M, $t77, $t78);
$t79 = $l1 + 288; $t80 = $l21; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
__st64($__astroPHP_M, $t79, $t80);
$t81 = $l1 + 548; $t82 = $l4; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255); $__astroPHP_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroPHP_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroPHP_M[$t81 + 3] = chr(($t82 >> 24) & 255);
do {
$t83 = $l1 + 328; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l14 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = ($l14 < $l17);
if ($t84) { break 1; }
$t85 = $l1 + 328; $t86 = $l17; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = ($l14 === $l17);
if ($t87) { break 1; }
$t88 = $l1 + 324; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$l4 = ((unpack('V', $__astroPHP_M, $t88)[1]) + (($l17 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l17 = ($l14 - $l17) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C208::f208($l4);
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$l14 = ($l17 + 4294967295) & 0xFFFFFFFF;
$l17 = $l14;
$t89 = $l14;
if ($t89) { continue 1; }
break;
}
} while (false);
do {
$t90 = $l9; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$t91 = ((unpack('V', $__astroPHP_M, $t90)[1]) === 0);
if ($t91) { break 1; }
C208::f208($l9);
} while (false);
$t92 = $l1 + 316; $t93 = $l7; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l1 + 312; $t95 = $l20; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$l4 = 0;
break 2;
} while (false);
do {
$t96 = $l6 + 48; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$t97 = (__s32((unpack('V', $__astroPHP_M, $t96)[1])) < __s32(2147483650));
if ($t97) { break 1; }
do {
$t98 = $l6 + 56; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$l17 = unpack('V', $__astroPHP_M, $t98)[1];
$t99 = ($l17 === 0);
if ($t99) { break 1; }
$t100 = $l6 + 52; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$l4 = unpack('V', $__astroPHP_M, $t100)[1];
$l17 = $l17;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C208::f208($l4);
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$l14 = ($l17 + 4294967295) & 0xFFFFFFFF;
$l17 = $l14;
$t101 = $l14;
if ($t101) { continue 1; }
break;
}
} while (false);
C112::f112($l13, 4, 4);
} while (false);
do {
$t102 = $l6 + 96; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$t103 = ((unpack('V', $__astroPHP_M, $t102)[1]) === 0);
if ($t103) { break 1; }
C208::f208($l12);
} while (false);
$l4 = $l7;
} while (false);
$l4 = $l4;
} while (false);
$l4 = $l4;
do {
$t104 = $l1 + 296; if ($t104 < 0 || $t104 + 1 > $__astroPHP_N) __oob($t104);
$l17 = ord($__astroPHP_M[$t104]);
$t105 = (($l17 & 254) === 162);
if ($t105) { break 1; }
$t106 = $l4;
if ($t106) { break 3; }
$t107 = ($l17 === 110);
if ($t107) { break 3; }
break 2;
} while (false);
C517::f517(($l6 + 112) & 0xFFFFFFFF, $l1, 1);
$t108 = $l1 + 548; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$l14 = unpack('V', $__astroPHP_M, $t108)[1];
$t109 = $l6 + 112; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$t110 = $l6 + 116; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$t111 = C518::f518(unpack('V', $__astroPHP_M, $t109)[1], unpack('V', $__astroPHP_M, $t110)[1]);
$l17 = $t111;
do {
$t112 = $l1 + 328; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$l3 = unpack('V', $__astroPHP_M, $t112)[1];
$t113 = $l1 + 320; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$t114 = ($l3 !== (unpack('V', $__astroPHP_M, $t113)[1]));
if ($t114) { break 1; }
C201::f201($l10);
} while (false);
$t115 = $l1 + 324; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$t116 = (((unpack('V', $__astroPHP_M, $t115)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t117 = $l17; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255); $__astroPHP_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroPHP_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroPHP_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l1 + 328; $t119 = ($l3 + 1) & 0xFFFFFFFF; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255); $__astroPHP_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroPHP_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroPHP_M[$t118 + 3] = chr(($t119 >> 24) & 255);
do {
do {
$t120 = $l1 + 544; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$l15 = unpack('V', $__astroPHP_M, $t120)[1];
$t121 = $l15 + 8; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$l17 = unpack('V', $__astroPHP_M, $t121)[1];
$t122 = $l17 + 16; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$l7 = unpack('V', $__astroPHP_M, $t122)[1];
$t123 = ($l7 >= 68);
if ($t123) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 0;
$l7 = (($l7 + 4294967228) & 0xFFFFFFFF) & 4294967292;
$t124 = $l17; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$t125 = ($l7 < (unpack('V', $__astroPHP_M, $t124)[1]));
if ($t125) { break 1; }
$t126 = $l17 + 16; $t127 = $l7; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255); $__astroPHP_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroPHP_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroPHP_M[$t126 + 3] = chr(($t127 >> 24) & 255);
$l3 = $l7;
} while (false);
$l17 = $l3;
$l3 = $l17;
do {
$t128 = $l17;
if ($t128) { break 1; }
$t129 = C1786::f1786($l15, 4, 68);
$l3 = $t129;
} while (false);
do {
$l3 = $l3;
$t130 = ($l3 === 0);
if ($t130) { break 1; }
$t131 = $l3 + 4; $t132 = $l14; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$__astroPHP_M[$t131] = chr($t132 & 255); $__astroPHP_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroPHP_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroPHP_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$t133 = $l3; $t134 = $l2; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$__astroPHP_M[$t133] = chr($t134 & 255); $__astroPHP_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroPHP_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroPHP_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$t135 = $l3 + 12; $t136 = $l8; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255); $__astroPHP_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroPHP_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroPHP_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$t137 = $l3 + 8; $t138 = $l19; if ($t137 < 0 || $t137 + 1 > $__astroPHP_N) __oob($t137);
$__astroPHP_M[$t137] = chr($t138 & 255);
$t139 = $l3 + 16; $t140 = $l4; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$__astroPHP_M[$t139] = chr($t140 & 255); $__astroPHP_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroPHP_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroPHP_M[$t139 + 3] = chr(($t140 >> 24) & 255);
$t141 = $l3 + 64; $t142 = 4294967295; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$__astroPHP_M[$t141] = chr($t142 & 255); $__astroPHP_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroPHP_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroPHP_M[$t141 + 3] = chr(($t142 >> 24) & 255);
$t143 = $l6 + 112; if ($t143 < 0 || $t143 + 8 > $__astroPHP_N) __oob($t143);
$t144 = $l3 + 20; $t145 = unpack('P', $__astroPHP_M, $t143)[1]; if ($t144 < 0 || $t144 + 8 > $__astroPHP_N) __oob($t144);
__st64($__astroPHP_M, $t144, $t145);
$t146 = $l6 + 120; if ($t146 < 0 || $t146 + 8 > $__astroPHP_N) __oob($t146);
$t147 = $l3 + 28; $t148 = unpack('P', $__astroPHP_M, $t146)[1]; if ($t147 < 0 || $t147 + 8 > $__astroPHP_N) __oob($t147);
__st64($__astroPHP_M, $t147, $t148);
$t149 = $l6 + 128; if ($t149 < 0 || $t149 + 8 > $__astroPHP_N) __oob($t149);
$t150 = $l3 + 36; $t151 = unpack('P', $__astroPHP_M, $t149)[1]; if ($t150 < 0 || $t150 + 8 > $__astroPHP_N) __oob($t150);
__st64($__astroPHP_M, $t150, $t151);
$t152 = $l6 + 136; if ($t152 < 0 || $t152 + 8 > $__astroPHP_N) __oob($t152);
$t153 = $l3 + 44; $t154 = unpack('P', $__astroPHP_M, $t152)[1]; if ($t153 < 0 || $t153 + 8 > $__astroPHP_N) __oob($t153);
__st64($__astroPHP_M, $t153, $t154);
$t155 = $l6 + 144; if ($t155 < 0 || $t155 + 8 > $__astroPHP_N) __oob($t155);
$t156 = $l3 + 52; $t157 = unpack('P', $__astroPHP_M, $t155)[1]; if ($t156 < 0 || $t156 + 8 > $__astroPHP_N) __oob($t156);
__st64($__astroPHP_M, $t156, $t157);
$t158 = $l6 + 152; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$t159 = $l3 + 60; $t160 = unpack('V', $__astroPHP_M, $t158)[1]; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$__astroPHP_M[$t159] = chr($t160 & 255); $__astroPHP_M[$t159 + 1] = chr(($t160 >> 8) & 255); $__astroPHP_M[$t159 + 2] = chr(($t160 >> 16) & 255); $__astroPHP_M[$t159 + 3] = chr(($t160 >> 24) & 255);
$l4 = $l3;
$l3 = 26;
break 6;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = $l8;
$l8 = $l19;
$t161 = (($l15 & 255) !== 129);
if ($t161) { break 6; }
$t162 = C557::f557($l18, $l16);
C144::f144($l1, $t162);
$t163 = $l1 + 544; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
C1621::f1621(($l6 + 16) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t163)[1]);
$t164 = $l6 + 16; if ($t164 < 0 || $t164 + 1 > $__astroPHP_N) __oob($t164);
$l1 = ord($__astroPHP_M[$t164]);
$t165 = $l6 + 20; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$l3 = unpack('V', $__astroPHP_M, $t165)[1];
break 7;
} while (false);
$l4 = $l4;
} while (false);
$l17 = $l8;
$l14 = $l19;
} while (false);
C498::f498(($l6 + 8) & 0xFFFFFFFF, $l1, $l2, $l14, $l17, $l3, $l4);
$t166 = $l6 + 12; if ($t166 < 0 || $t166 + 4 > $__astroPHP_N) __oob($t166);
$l4 = unpack('V', $__astroPHP_M, $t166)[1];
$l3 = 15;
} while (false);
$l8 = $l3;
$l3 = $l8;
$l19 = $l4;
$l4 = $l19;
$l17 = $l18;
$l14 = $l16;
$l7 = $l19;
$l8 = $l8;
$t167 = $l9; if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
$t168 = ((unpack('V', $__astroPHP_M, $t167)[1]) === 0);
if ($t168) { continue 1; }
break;
}
} while (false);
$l1 = $l8;
$l3 = $l7;
} while (false);
$t169 = $l0; $t170 = $l1; if ($t169 < 0 || $t169 + 1 > $__astroPHP_N) __oob($t169);
$__astroPHP_M[$t169] = chr($t170 & 255);
$t171 = $l0 + 4; $t172 = $l3; if ($t171 < 0 || $t171 + 4 > $__astroPHP_N) __oob($t171);
$__astroPHP_M[$t171] = chr($t172 & 255); $__astroPHP_M[$t171 + 1] = chr(($t172 >> 8) & 255); $__astroPHP_M[$t171 + 2] = chr(($t172 >> 16) & 255); $__astroPHP_M[$t171 + 3] = chr(($t172 >> 24) & 255);
$__astroPHP_G0 = ($l6 + 192) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
