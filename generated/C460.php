<?php
namespace AstroPHP\Internal\Generated;
final class C460 {
public static function f460($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l3 = ($__astroPHP_G0 - 144) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
C910::f910(($l3 + 128) & 0xFFFFFFFF, $l0, $l1, $l2);
$t0 = $l3 + 128; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
do {
do {
$t1 = $l3 + 132; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ord($__astroPHP_M[$t1]);
if ($t2) { break 1; }
$t3 = $l3 + 134; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l5 = ord($__astroPHP_M[$t3]);
$t4 = $l3 + 133; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l6 = ord($__astroPHP_M[$t4]);
$l7 = ($l4 + 8) & 0xFFFFFFFF;
C1504::f1504(($l3 + 72) & 0xFFFFFFFF, $l7);
$t5 = $l3 + 72; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l3 + 76; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l0 + 304; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l0 + 308; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
C1741::f1741(($l3 + 64) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t5)[1], unpack('V', $__astroPHP_M, $t6)[1], unpack('V', $__astroPHP_M, $t7)[1], unpack('V', $__astroPHP_M, $t8)[1]);
$t9 = $l3 + 68; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l8 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l3 + 64; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l9 = unpack('V', $__astroPHP_M, $t10)[1];
do {
$t11 = $l0 + 352; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l10 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l0 + 344; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = ($l10 !== (unpack('V', $__astroPHP_M, $t12)[1]));
if ($t13) { break 1; }
C333::f333(($l0 + 344) & 0xFFFFFFFF);
} while (false);
$t14 = $l0 + 348; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l11 = ((unpack('V', $__astroPHP_M, $t14)[1]) + (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t15 = $l11 + 4; $t16 = $l8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l11; $t18 = $l9; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 352; $t20 = ($l10 + 1) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
do {
do {
$t21 = $l6 & 1;
if ($t21) { break 1; }
C911::f911(($l3 + 96) & 0xFFFFFFFF, $l0, $l2);
$t22 = $l0 + 221; $t23 = $l5; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255);
$t24 = $l3 + 112; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = $l3 + 80; $t26 = unpack('P', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$t27 = $l3 + 120; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = $l3 + 88; $t29 = unpack('P', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
break 2;
} while (false);
C912::f912(($l3 + 96) & 0xFFFFFFFF, $l0, $l7, $l2);
$t30 = $l0 + 221; $t31 = $l5; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255);
$t32 = $l0 + 288; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$l12 = unpack('P', $__astroPHP_M, $t32)[1];
$l10 = ($l12 & 0xFFFFFFFF);
do {
$t33 = $l0 + 296; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$t34 = (((((((unpack('P', $__astroPHP_M, $t33)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t34) { break 1; }
$t35 = $l0 + 298; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$t36 = (((ord($__astroPHP_M[$t35])) & 1) === 0);
if ($t36) { break 1; }
C150::f150($l0, $l10, ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t37 = $l0 + 292; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l0 + 548; $t39 = unpack('V', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
C151::f151(($l3 + 128) & 0xFFFFFFFF, $l0);
$t40 = $l3 + 128; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
$l12 = unpack('P', $__astroPHP_M, $t40)[1];
$t41 = $l3 + 136; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$l13 = unpack('P', $__astroPHP_M, $t41)[1];
$t42 = $l0 + 296; $t43 = $l13; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
$t44 = $l0 + 288; $t45 = $l12; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
__st64($__astroPHP_M, $t44, $t45);
do {
$t46 = (((((($l13 & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t46) { break 1; }
$t47 = $l0 + 298; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$t48 = (((ord($__astroPHP_M[$t47])) & 1) === 0);
if ($t48) { break 1; }
C150::f150($l0, ($l12 & 0xFFFFFFFF), ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t49 = $l0 + 292; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = $l0 + 548; $t51 = unpack('V', $__astroPHP_M, $t49)[1]; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
C151::f151(($l3 + 128) & 0xFFFFFFFF, $l0);
$t52 = $l3 + 128; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
$l12 = unpack('P', $__astroPHP_M, $t52)[1];
$t53 = $l3 + 136; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$t54 = $l0 + 296; $t55 = unpack('P', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$t56 = $l0 + 288; $t57 = $l12; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
__st64($__astroPHP_M, $t56, $t57);
C913::f913(($l3 + 80) & 0xFFFFFFFF, $l0, $l10, $l2);
} while (false);
do {
$t58 = $l0 + 352; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l2 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = ($l2 === 0);
if ($t59) { break 1; }
$t60 = $l0 + 352; $t61 = ($l2 + 4294967295) & 0xFFFFFFFF; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
} while (false);
do {
$t62 = $l3 + 80; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$t63 = ((unpack('V', $__astroPHP_M, $t62)[1]) !== 1);
if ($t63) { break 1; }
$t64 = $l3 + 88; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l1 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = $l3 + 84; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l2 = unpack('V', $__astroPHP_M, $t65)[1];
C1504::f1504(($l3 + 24) & 0xFFFFFFFF, $l7);
$t66 = $l3 + 28; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l4 = unpack('V', $__astroPHP_M, $t66)[1];
$t67 = $l3 + 24; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l10 = unpack('V', $__astroPHP_M, $t67)[1];
C1504::f1504(($l3 + 16) & 0xFFFFFFFF, $l7);
$t68 = $l3 + 16; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$t69 = $l3 + 20; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = $l0 + 304; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = $l0 + 308; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
C1741::f1741(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t68)[1], unpack('V', $__astroPHP_M, $t69)[1], unpack('V', $__astroPHP_M, $t70)[1], unpack('V', $__astroPHP_M, $t71)[1]);
$t72 = $l3 + 8; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = $l3 + 12; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$t74 = C876::f876($l10, $l4, $l2, $l1, unpack('V', $__astroPHP_M, $t72)[1], unpack('V', $__astroPHP_M, $t73)[1]);
$t75 = C146::f146($l0, $t74);
$l0 = $t75;
break 4;
} while (false);
do {
$t76 = $l3 + 84; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l2 = unpack('V', $__astroPHP_M, $t76)[1];
$l10 = ($l2 + 8) & 0xFFFFFFFF;
$t77 = C914::f914($l7, $l10);
$t78 = $t77;
if ($t78) { break 1; }
C1504::f1504(($l3 + 56) & 0xFFFFFFFF, $l7);
$t79 = $l3 + 60; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l5 = unpack('V', $__astroPHP_M, $t79)[1];
$t80 = $l3 + 56; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l6 = unpack('V', $__astroPHP_M, $t80)[1];
C1504::f1504(($l3 + 48) & 0xFFFFFFFF, $l10);
$t81 = $l3 + 52; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l10 = unpack('V', $__astroPHP_M, $t81)[1];
$t82 = $l3 + 48; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l8 = unpack('V', $__astroPHP_M, $t82)[1];
C1504::f1504(($l3 + 40) & 0xFFFFFFFF, $l7);
$t83 = $l3 + 40; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$t84 = $l3 + 44; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$t85 = $l0 + 304; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$t86 = $l0 + 308; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
C1741::f1741(($l3 + 32) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t83)[1], unpack('V', $__astroPHP_M, $t84)[1], unpack('V', $__astroPHP_M, $t85)[1], unpack('V', $__astroPHP_M, $t86)[1]);
$t87 = $l3 + 32; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$t88 = $l3 + 36; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = C876::f876($l6, $l5, $l8, $l10, unpack('V', $__astroPHP_M, $t87)[1], unpack('V', $__astroPHP_M, $t88)[1]);
$l7 = $t89;
do {
$t90 = $l0 + 328; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l10 = unpack('V', $__astroPHP_M, $t90)[1];
$t91 = $l0 + 320; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$t92 = ($l10 !== (unpack('V', $__astroPHP_M, $t91)[1]));
if ($t92) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t93 = $l0 + 324; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$t94 = (((unpack('V', $__astroPHP_M, $t93)[1]) + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t95 = $l7; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l0 + 328; $t97 = ($l10 + 1) & 0xFFFFFFFF; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
} while (false);
$l2 = $l2;
break 2;
} while (false);
$t98 = $l3 + 104; $t99 = 0; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l3 + 96; $t101 = 4; if ($t100 < 0 || $t100 + 8 > $__astroPHP_N) __oob($t100);
__st64($__astroPHP_M, $t100, $t101);
$t102 = $l0 + 544; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$t103 = $l3 + 108; $t104 = unpack('V', $__astroPHP_M, $t102)[1]; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255); $__astroPHP_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroPHP_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroPHP_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$l2 = 0;
} while (false);
$l10 = $l2;
$t105 = $l0 + 548; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$l7 = unpack('V', $__astroPHP_M, $t105)[1];
do {
do {
$t106 = $l0 + 544; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l6 = unpack('V', $__astroPHP_M, $t106)[1];
$t107 = $l6 + 8; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$l2 = unpack('V', $__astroPHP_M, $t107)[1];
$t108 = $l2 + 16; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$l5 = unpack('V', $__astroPHP_M, $t108)[1];
$t109 = ($l5 >= 36);
if ($t109) { break 1; }
$l0 = 0;
break 2;
} while (false);
$l0 = 0;
$l5 = (($l5 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t110 = $l2; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$t111 = ($l5 < (unpack('V', $__astroPHP_M, $t110)[1]));
if ($t111) { break 1; }
$t112 = $l2 + 16; $t113 = $l5; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$l0 = $l5;
} while (false);
$l2 = $l0;
$l0 = $l2;
do {
$t114 = $l2;
if ($t114) { break 1; }
$t115 = C1786::f1786($l6, 4, 36);
$l0 = $t115;
} while (false);
$l0 = $l0;
$t116 = ($l0 === 0);
if ($t116) { break 2; }
$t117 = $l0 + 4; $t118 = $l7; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255); $__astroPHP_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroPHP_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroPHP_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l0; $t120 = $l1; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255); $__astroPHP_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroPHP_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroPHP_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l0 + 8; $t122 = $l4; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255); $__astroPHP_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroPHP_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroPHP_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l0 + 32; $t124 = 4294967295; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$__astroPHP_M[$t123] = chr($t124 & 255); $__astroPHP_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroPHP_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroPHP_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$t125 = $l0 + 28; $t126 = $l10; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$__astroPHP_M[$t125] = chr($t126 & 255); $__astroPHP_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroPHP_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroPHP_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l3 + 96; if ($t127 < 0 || $t127 + 8 > $__astroPHP_N) __oob($t127);
$t128 = $l0 + 12; $t129 = unpack('P', $__astroPHP_M, $t127)[1]; if ($t128 < 0 || $t128 + 8 > $__astroPHP_N) __oob($t128);
__st64($__astroPHP_M, $t128, $t129);
$t130 = $l3 + 104; if ($t130 < 0 || $t130 + 8 > $__astroPHP_N) __oob($t130);
$t131 = $l0 + 20; $t132 = unpack('P', $__astroPHP_M, $t130)[1]; if ($t131 < 0 || $t131 + 8 > $__astroPHP_N) __oob($t131);
__st64($__astroPHP_M, $t131, $t132);
$l0 = $l0;
} while (false);
$__astroPHP_G0 = ($l3 + 144) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
