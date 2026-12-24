<?php
namespace AstroPHP\Internal\Generated;
final class C705 {
public static function f705($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l4 = ($__astroPHP_G0 - 128) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
C537::f537(($l4 + 28) & 0xFFFFFFFF, $l1);
C611::f611(($l4 + 16) & 0xFFFFFFFF, $l1);
$t0 = $l4 + 16; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
C618::f618(($l4 + 56) & 0xFFFFFFFF, $l1);
$t1 = $l1 + 288; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l6 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l4 + 80; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l7 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l4 + 76; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l8 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l4 + 72; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l9 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l4 + 56; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l10 = unpack('V', $__astroPHP_M, $t5)[1];
C159::f159(($l4 + 112) & 0xFFFFFFFF, $l1, 109, 132);
$t6 = $l1 + 548; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l11 = unpack('V', $__astroPHP_M, $t6)[1];
do {
do {
$t7 = $l1 + 544; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l12 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l12 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l13 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l13 + 16; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l14 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l14 >= 28);
if ($t10) { break 1; }
$l15 = 0;
break 2;
} while (false);
$l15 = 0;
$l14 = (($l14 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t11 = $l13; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ($l14 < (unpack('V', $__astroPHP_M, $t11)[1]));
if ($t12) { break 1; }
$t13 = $l13 + 16; $t14 = $l14; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$l15 = $l14;
} while (false);
$l13 = $l15;
$l15 = $l13;
do {
$t15 = $l13;
if ($t15) { break 1; }
$t16 = C1786::f1786($l12, 4, 28);
$l15 = $t16;
} while (false);
do {
$l14 = $l15;
$t17 = ($l14 === 0);
if ($t17) { break 1; }
$t18 = $l14 + 4; $t19 = $l11; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l14; $t21 = $l6; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l14 + 24; $t23 = 4294967295; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l4 + 112; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = $l14 + 8; $t26 = unpack('P', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$t27 = $l4 + 120; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = $l14 + 16; $t29 = unpack('P', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
do {
do {
$t30 = ($l10 === 0);
if ($t30) { break 1; }
$t31 = $l4 + 96; $t32 = $l10; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$l10 = ($l4 + 60) & 0xFFFFFFFF;
$t33 = $l10; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$t34 = $l4 + 100; $t35 = unpack('P', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
$t36 = $l10 + 8; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l4 + 108; $t38 = unpack('V', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
break 2;
} while (false);
$t39 = $l4 + 104; $t40 = 0; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l4 + 96; $t42 = 4; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
$t43 = $l1 + 544; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = $l4 + 108; $t45 = unpack('V', $__astroPHP_M, $t43)[1]; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
} while (false);
do {
$t46 = $l3 + 16; if ($t46 < 0 || $t46 + 2 > $__astroPHP_N) __oob($t46);
$l6 = (ord($__astroPHP_M[$t46]) | (ord($__astroPHP_M[$t46 + 1]) << 8));
$t47 = (($l6 & 61438) === 0);
if ($t47) { break 1; }
C401::f401($l1, $l3, 1, 1);
} while (false);
do {
$t48 = ($l7 === 0);
if ($t48) { break 1; }
$t49 = C815::f815($l9, $l8);
$l15 = $t49;
do {
$t50 = $l1 + 328; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l10 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = $l1 + 320; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = ($l10 !== (unpack('V', $__astroPHP_M, $t51)[1]));
if ($t52) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t53 = $l1 + 324; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = (((unpack('V', $__astroPHP_M, $t53)[1]) + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t55 = $l15; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l1 + 328; $t57 = ($l10 + 1) & 0xFFFFFFFF; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
} while (false);
C1615::f1615(($l4 + 8) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF);
do {
$t58 = $l4 + 12; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l10 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = ($l10 === 0);
if ($t59) { break 1; }
$t60 = $l1 + 312; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = unpack('V', $__astroPHP_M, $t60)[1];
if ($t61) { break 1; }
$t62 = $l4 + 8; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l13 = unpack('V', $__astroPHP_M, $t62)[1];
$l15 = ($l13 + (__mul32($l10, 24))) & 0xFFFFFFFF;
$l7 = ($l1 + 320) & 0xFFFFFFFF;
$l3 = ($l13 + 24) & 0xFFFFFFFF;
$l13 = $l13;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l3;
do {
$l3 = $l13;
$t63 = C1579::f1579(($l3 + 8) & 0xFFFFFFFF);
$t64 = $t63;
if ($t64) { break 1; }
$t65 = $l3; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = $l3 + 4; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$t67 = C816::f816(unpack('V', $__astroPHP_M, $t65)[1], unpack('V', $__astroPHP_M, $t66)[1]);
$l13 = $t67;
do {
$t68 = $l1 + 328; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l3 = unpack('V', $__astroPHP_M, $t68)[1];
$t69 = $l1 + 320; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = ($l3 !== (unpack('V', $__astroPHP_M, $t69)[1]));
if ($t70) { break 1; }
C201::f201($l7);
} while (false);
$t71 = $l1 + 324; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = (((unpack('V', $__astroPHP_M, $t71)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t73 = $l13; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l1 + 328; $t75 = ($l3 + 1) & 0xFFFFFFFF; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
} while (false);
$t76 = ($l10 === $l15);
if ($t76) { break 2; }
$l3 = ($l10 + ((($l10 !== $l15)) ? 24 : 0)) & 0xFFFFFFFF;
$l13 = $l10;
$t77 = $l1 + 312; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$t78 = ((unpack('V', $__astroPHP_M, $t77)[1]) === 0);
if ($t78) { continue 1; }
break;
}
} while (false);
$t79 = $l1 + 548; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l13 = unpack('V', $__astroPHP_M, $t79)[1];
$t80 = $l1 + 544; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l15 = unpack('V', $__astroPHP_M, $t80)[1];
$t81 = $l4 + 104; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
$t82 = $l4 + 120; $t83 = unpack('P', $__astroPHP_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
__st64($__astroPHP_M, $t82, $t83);
$t84 = $l4 + 96; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
$t85 = $l4 + 112; $t86 = unpack('P', $__astroPHP_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
__st64($__astroPHP_M, $t85, $t86);
do {
do {
$t87 = $l15 + 8; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l3 = unpack('V', $__astroPHP_M, $t87)[1];
$t88 = $l3 + 16; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$l1 = unpack('V', $__astroPHP_M, $t88)[1];
$t89 = ($l1 >= 72);
if ($t89) { break 1; }
$l10 = 0;
break 2;
} while (false);
$l10 = 0;
$l1 = (($l1 + 4294967224) & 0xFFFFFFFF) & 4294967292;
$t90 = $l3; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$t91 = ($l1 < (unpack('V', $__astroPHP_M, $t90)[1]));
if ($t91) { break 1; }
$t92 = $l3 + 16; $t93 = $l1; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$l10 = $l1;
} while (false);
$l3 = $l10;
$l10 = $l3;
do {
$t94 = $l3;
if ($t94) { break 1; }
$t95 = C1786::f1786($l15, 4, 72);
$l10 = $t95;
} while (false);
$l10 = $l10;
$t96 = ($l10 === 0);
if ($t96) { break 1; }
$t97 = $l10 + 4; $t98 = $l13; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroPHP_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroPHP_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l10; $t100 = $l2; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l4 + 28; if ($t101 < 0 || $t101 + 8 > $__astroPHP_N) __oob($t101);
$t102 = $l10 + 8; $t103 = unpack('P', $__astroPHP_M, $t101)[1]; if ($t102 < 0 || $t102 + 8 > $__astroPHP_N) __oob($t102);
__st64($__astroPHP_M, $t102, $t103);
$t104 = $l10 + 36; $t105 = $l5; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255); $__astroPHP_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroPHP_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroPHP_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l10 + 60; $t107 = 4294967295; if ($t106 < 0 || $t106 + 8 > $__astroPHP_N) __oob($t106);
__st64($__astroPHP_M, $t106, $t107);
$t108 = $l10 + 56; $t109 = $l14; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l10 + 68; $t111 = $l6 & 1; if ($t110 < 0 || $t110 + 1 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255);
$t112 = $l4 + 36; if ($t112 < 0 || $t112 + 8 > $__astroPHP_N) __oob($t112);
$t113 = $l10 + 16; $t114 = unpack('P', $__astroPHP_M, $t112)[1]; if ($t113 < 0 || $t113 + 8 > $__astroPHP_N) __oob($t113);
__st64($__astroPHP_M, $t113, $t114);
$t115 = $l4 + 44; if ($t115 < 0 || $t115 + 8 > $__astroPHP_N) __oob($t115);
$t116 = $l10 + 24; $t117 = unpack('P', $__astroPHP_M, $t115)[1]; if ($t116 < 0 || $t116 + 8 > $__astroPHP_N) __oob($t116);
__st64($__astroPHP_M, $t116, $t117);
$t118 = $l4 + 52; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$t119 = $l10 + 32; $t120 = unpack('V', $__astroPHP_M, $t118)[1]; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255); $__astroPHP_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroPHP_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroPHP_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l4 + 112; if ($t121 < 0 || $t121 + 8 > $__astroPHP_N) __oob($t121);
$t122 = $l10 + 40; $t123 = unpack('P', $__astroPHP_M, $t121)[1]; if ($t122 < 0 || $t122 + 8 > $__astroPHP_N) __oob($t122);
__st64($__astroPHP_M, $t122, $t123);
$t124 = $l4 + 120; if ($t124 < 0 || $t124 + 8 > $__astroPHP_N) __oob($t124);
$t125 = $l10 + 48; $t126 = unpack('P', $__astroPHP_M, $t124)[1]; if ($t125 < 0 || $t125 + 8 > $__astroPHP_N) __oob($t125);
__st64($__astroPHP_M, $t125, $t126);
$t127 = $l0 + 4; $t128 = $l10; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$__astroPHP_M[$t127] = chr($t128 & 255); $__astroPHP_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroPHP_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroPHP_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$t129 = $l0; $t130 = 36; if ($t129 < 0 || $t129 + 1 > $__astroPHP_N) __oob($t129);
$__astroPHP_M[$t129] = chr($t130 & 255);
$__astroPHP_G0 = ($l4 + 128) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
