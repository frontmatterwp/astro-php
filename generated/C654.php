<?php
namespace AstroPHP\Internal\Generated;
final class C654 {
public static function f654($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l10 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l10;
$t0 = $l10 + 40; $t1 = $l4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l10 + 36; $t3 = $l3; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255);
$l4 = 0;
do {
$t4 = $l1 + 552; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((ord($__astroPHP_M[$t4])) !== 1);
if ($t5) { break 1; }
$t6 = C602::f602($l1);
$l4 = $t6;
} while (false);
$l11 = $l4;
$l3 = 255;
do {
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = (((((unpack('P', $__astroPHP_M, $t7)[1]) & 0xFFFFFFFF)) & 255) !== 103);
if ($t8) { break 1; }
$t9 = $l1 + 288; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l1 + 548; $t11 = __shru64((unpack('P', $__astroPHP_M, $t9)[1]), 32); if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
C151::f151(($l10 + 80) & 0xFFFFFFFF, $l1);
$t12 = $l10 + 80; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$l20 = unpack('P', $__astroPHP_M, $t12)[1];
$t13 = $l10 + 88; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l1 + 296; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l1 + 288; $t17 = $l20; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l1 + 553; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l4 = ord($__astroPHP_M[$t18]);
$t19 = $l1 + 553; $t20 = ($l4 & 248) | 1; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
C451::f451(($l10 + 24) & 0xFFFFFFFF, $l1);
$t21 = $l10 + 28; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l3 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l10 + 24; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$l12 = ord($__astroPHP_M[$t22]);
$t23 = $l1 + 553; $t24 = $l4; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255);
$l4 = $l3;
$l3 = $l12;
} while (false);
$l13 = $l4;
$t25 = $l10 + 48; $t26 = $l13; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$l3 = $l3;
$t27 = $l10 + 44; $t28 = $l3; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255);
$t29 = $l1 + 288; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$l21 = unpack('P', $__astroPHP_M, $t29)[1];
do {
do {
do {
do {
do {
do {
$t30 = $l1 + 296; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
$l20 = unpack('P', $__astroPHP_M, $t30)[1];
$l4 = ($l20 & 0xFFFFFFFF);
$l12 = $l4 & 255;
$t31 = ($l12 + 4294967164) & 0xFFFFFFFF;
if ($t31 === 0) { break 4; } elseif ($t31 === 1) { break 2; } elseif ($t31 === 2) { break 3; } else { break 1; }
} while (false);
$t32 = ($l12 === 0);
if ($t32) { break 3; }
} while (false);
$t33 = (((int)((($l20 & 256) === 0))) === 0);
if ($t33) { break 2; }
C154::f154(($l10 + 8) & 0xFFFFFFFF, $l4);
$t34 = $l10 + 8; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l10 + 12; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = C473::f473(1080388, 1, unpack('V', $__astroPHP_M, $t34)[1], unpack('V', $__astroPHP_M, $t35)[1], ($l21 & 0xFFFFFFFF), ((__shru64($l21, 32)) & 0xFFFFFFFF));
C144::f144($l1, $t36);
$t37 = $l1 + 544; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
C1590::f1590($l10, unpack('V', $__astroPHP_M, $t37)[1]);
$t38 = $l10; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$l4 = ord($__astroPHP_M[$t38]);
$t39 = $l10 + 4; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l1 = unpack('V', $__astroPHP_M, $t39)[1];
break 3;
} while (false);
do {
$t40 = (((($l4 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t40) { break 1; }
$t41 = $l1 + 298; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$t42 = (((ord($__astroPHP_M[$t41])) & 1) === 0);
if ($t42) { break 1; }
C150::f150($l1, ($l21 & 0xFFFFFFFF), ((__shru64($l21, 32)) & 0xFFFFFFFF));
} while (false);
$t43 = $l1 + 292; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = $l1 + 548; $t45 = unpack('V', $__astroPHP_M, $t43)[1]; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
C151::f151(($l10 + 80) & 0xFFFFFFFF, $l1);
$t46 = $l10 + 80; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
$l20 = unpack('P', $__astroPHP_M, $t46)[1];
$t47 = $l10 + 88; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$t48 = $l1 + 296; $t49 = unpack('P', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
__st64($__astroPHP_M, $t48, $t49);
$t50 = $l1 + 288; $t51 = $l20; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
__st64($__astroPHP_M, $t50, $t51);
} while (false);
$t52 = $l8 + 16; if ($t52 < 0 || $t52 + 2 > $__astroPHP_N) __oob($t52);
$l4 = (ord($__astroPHP_M[$t52]) | (ord($__astroPHP_M[$t52 + 1]) << 8));
$l12 = $l4 & 16;
$l8 = $l4 & 64;
do {
$t53 = $l5;
if ($t53) { break 1; }
C974::f974(($l10 + 80) & 0xFFFFFFFF, ($l10 + 36) & 0xFFFFFFFF);
$t54 = $l10 + 80; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l14 = unpack('V', $__astroPHP_M, $t54)[1];
$t55 = ($l14 === 0);
if ($t55) { break 1; }
$t56 = $l10 + 92; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l15 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = $l10 + 88; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l16 = unpack('V', $__astroPHP_M, $t57)[1];
do {
$t58 = $l10 + 84; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l17 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = ($l17 !== 11);
if ($t59) { break 1; }
$t60 = $l14; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
$t61 = (($l14 + 3) & 0xFFFFFFFF); if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
$t62 = ((((unpack('P', $__astroPHP_M, $t60)[1]) ^ 7166760226508402531) | ((unpack('P', $__astroPHP_M, $t61)[1]) ^ 8245937413259687027)) !== 0);
if ($t62) { break 1; }
$t63 = C655::f655($l16, $l15);
$l18 = $t63;
do {
$t64 = $l1 + 328; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l19 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = $l1 + 320; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = ($l19 !== (unpack('V', $__astroPHP_M, $t65)[1]));
if ($t66) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t67 = $l1 + 324; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = (((unpack('V', $__astroPHP_M, $t67)[1]) + (($l19 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t69 = $l18; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l1 + 328; $t71 = ($l19 + 1) & 0xFFFFFFFF; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
} while (false);
$t72 = ($l12 === 0);
if ($t72) { break 1; }
$t73 = ($l17 !== 9);
if ($t73) { break 1; }
$t74 = $l14; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
$t75 = (($l14 + 8) & 0xFFFFFFFF); if ($t75 < 0 || $t75 + 1 > $__astroPHP_N) __oob($t75);
$t76 = ((((unpack('P', $__astroPHP_M, $t74)[1]) ^ 8104637026473570928) | ((ord($__astroPHP_M[$t75])) ^ 101)) !== 0);
if ($t76) { break 1; }
$t77 = $l1 + 553; if ($t77 < 0 || $t77 + 1 > $__astroPHP_N) __oob($t77);
$t78 = (ord($__astroPHP_M[$t77])) & 64;
if ($t78) { break 1; }
$t79 = C641::f641($l16, $l15);
$l17 = $t79;
do {
$t80 = $l1 + 328; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l14 = unpack('V', $__astroPHP_M, $t80)[1];
$t81 = $l1 + 320; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$t82 = ($l14 !== (unpack('V', $__astroPHP_M, $t81)[1]));
if ($t82) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t83 = $l1 + 324; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$t84 = (((unpack('V', $__astroPHP_M, $t83)[1]) + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t85 = $l17; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l1 + 328; $t87 = ($l14 + 1) & 0xFFFFFFFF; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255); $__astroPHP_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroPHP_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroPHP_M[$t86 + 3] = chr(($t87 >> 24) & 255);
} while (false);
do {
$t88 = ($l8 === 0);
if ($t88) { break 1; }
$t89 = (($l3 & 255) === 255);
if ($t89) { break 1; }
C974::f974(($l10 + 80) & 0xFFFFFFFF, ($l10 + 36) & 0xFFFFFFFF);
$t90 = $l1 + 304; if ($t90 < 0 || $t90 + 8 > $__astroPHP_N) __oob($t90);
$t91 = $l10 + 72; $t92 = unpack('P', $__astroPHP_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroPHP_N) __oob($t91);
__st64($__astroPHP_M, $t91, $t92);
$t93 = $l10 + 68; $t94 = ($l10 + 36) & 0xFFFFFFFF; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
C245::f245(($l10 + 52) & 0xFFFFFFFF, ($l10 + 80) & 0xFFFFFFFF, ($l10 + 68) & 0xFFFFFFFF);
$t95 = $l10 + 52; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$t96 = $l10 + 56; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$t97 = $l10 + 60; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$t98 = $l10 + 64; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$t99 = C656::f656(unpack('V', $__astroPHP_M, $t95)[1], unpack('V', $__astroPHP_M, $t96)[1], unpack('V', $__astroPHP_M, $t97)[1], unpack('V', $__astroPHP_M, $t98)[1]);
$l17 = $t99;
do {
$t100 = $l1 + 328; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$l14 = unpack('V', $__astroPHP_M, $t100)[1];
$t101 = $l1 + 320; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$t102 = ($l14 !== (unpack('V', $__astroPHP_M, $t101)[1]));
if ($t102) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t103 = $l1 + 324; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$t104 = (((unpack('V', $__astroPHP_M, $t103)[1]) + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t105 = $l17; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255); $__astroPHP_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroPHP_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroPHP_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l1 + 328; $t107 = ($l14 + 1) & 0xFFFFFFFF; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
} while (false);
do {
$t108 = $l1 + 553; if ($t108 < 0 || $t108 + 1 > $__astroPHP_N) __oob($t108);
$t109 = (((ord($__astroPHP_M[$t108])) & 64) === 0);
if ($t109) { break 1; }
$t110 = (($l3 & 255) === 255);
if ($t110) { break 1; }
do {
$t111 = $l11;
if ($t111) { break 1; }
$t112 = $l4 & 32;
if ($t112) { break 2; }
} while (false);
C1504::f1504(($l10 + 16) & 0xFFFFFFFF, ($l10 + 44) & 0xFFFFFFFF);
$t113 = $l10 + 16; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$t114 = $l10 + 20; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$t115 = C603::f603(unpack('V', $__astroPHP_M, $t113)[1], unpack('V', $__astroPHP_M, $t114)[1]);
$l17 = $t115;
do {
$t116 = $l1 + 328; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$l14 = unpack('V', $__astroPHP_M, $t116)[1];
$t117 = $l1 + 320; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$t118 = ($l14 !== (unpack('V', $__astroPHP_M, $t117)[1]));
if ($t118) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t119 = $l1 + 324; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$t120 = (((unpack('V', $__astroPHP_M, $t119)[1]) + (($l14 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t121 = $l17; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255); $__astroPHP_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroPHP_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroPHP_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l1 + 328; $t123 = ($l14 + 1) & 0xFFFFFFFF; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$__astroPHP_M[$t122] = chr($t123 & 255); $__astroPHP_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroPHP_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroPHP_M[$t122 + 3] = chr(($t123 >> 24) & 255);
} while (false);
$t124 = $l1 + 544; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$l14 = unpack('V', $__astroPHP_M, $t124)[1];
do {
do {
$t125 = (($l4 & 8) === 0);
if ($t125) { break 1; }
$l17 = 2;
break 2;
} while (false);
do {
$t126 = (($l4 & 4) === 0);
if ($t126) { break 1; }
$l17 = 1;
break 2;
} while (false);
$l17 = ((($l4 >> (1 & 31)) & 1) + 4294967295) & 0xFFFFFFFF;
} while (false);
$l17 = $l17;
$t127 = $l1 + 548; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$l15 = unpack('V', $__astroPHP_M, $t127)[1];
do {
do {
$t128 = $l14 + 8; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$l16 = unpack('V', $__astroPHP_M, $t128)[1];
$t129 = $l16 + 16; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$l19 = unpack('V', $__astroPHP_M, $t129)[1];
$t130 = ($l19 >= 60);
if ($t130) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l19 = (($l19 + 4294967236) & 0xFFFFFFFF) & 4294967292;
$t131 = $l16; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$t132 = ($l19 < (unpack('V', $__astroPHP_M, $t131)[1]));
if ($t132) { break 1; }
$t133 = $l16 + 16; $t134 = $l19; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$__astroPHP_M[$t133] = chr($t134 & 255); $__astroPHP_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroPHP_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroPHP_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$l1 = $l19;
} while (false);
$t135 = $l6; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$l16 = unpack('V', $__astroPHP_M, $t135)[1];
$t136 = $l10 + 40; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$l19 = unpack('V', $__astroPHP_M, $t136)[1];
$t137 = $l10 + 36; if ($t137 < 0 || $t137 + 1 > $__astroPHP_N) __oob($t137);
$l18 = ord($__astroPHP_M[$t137]);
$l6 = $l1;
$l1 = $l6;
do {
$t138 = $l6;
if ($t138) { break 1; }
$t139 = C1786::f1786($l14, 4, 60);
$l1 = $t139;
} while (false);
$l1 = $l1;
$t140 = ($l1 === 0);
if ($t140) { break 2; }
$t141 = $l1 + 4; $t142 = $l15; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$__astroPHP_M[$t141] = chr($t142 & 255); $__astroPHP_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroPHP_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroPHP_M[$t141 + 3] = chr(($t142 >> 24) & 255);
$t143 = $l1; $t144 = $l2; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$__astroPHP_M[$t143] = chr($t144 & 255); $__astroPHP_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroPHP_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroPHP_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$t145 = $l9; if ($t145 < 0 || $t145 + 8 > $__astroPHP_N) __oob($t145);
$t146 = $l1 + 8; $t147 = unpack('P', $__astroPHP_M, $t145)[1]; if ($t146 < 0 || $t146 + 8 > $__astroPHP_N) __oob($t146);
__st64($__astroPHP_M, $t146, $t147);
$t148 = $l9 + 8; if ($t148 < 0 || $t148 + 8 > $__astroPHP_N) __oob($t148);
$t149 = $l1 + 16; $t150 = unpack('P', $__astroPHP_M, $t148)[1]; if ($t149 < 0 || $t149 + 8 > $__astroPHP_N) __oob($t149);
__st64($__astroPHP_M, $t149, $t150);
$t151 = $l1 + 56; $t152 = $l17; if ($t151 < 0 || $t151 + 1 > $__astroPHP_N) __oob($t151);
$__astroPHP_M[$t151] = chr($t152 & 255);
$t153 = $l1 + 55; $t154 = ($l4 >> (5 & 31)) & 1; if ($t153 < 0 || $t153 + 1 > $__astroPHP_N) __oob($t153);
$__astroPHP_M[$t153] = chr($t154 & 255);
$t155 = $l1 + 54; $t156 = $l7; if ($t155 < 0 || $t155 + 1 > $__astroPHP_N) __oob($t155);
$__astroPHP_M[$t155] = chr($t156 & 255);
$t157 = $l1 + 53; $t158 = $l16; if ($t157 < 0 || $t157 + 1 > $__astroPHP_N) __oob($t157);
$__astroPHP_M[$t157] = chr($t158 & 255);
$t159 = $l1 + 52; $t160 = (int)((($l4 & 128) !== 0)); if ($t159 < 0 || $t159 + 1 > $__astroPHP_N) __oob($t159);
$__astroPHP_M[$t159] = chr($t160 & 255);
$t161 = $l1 + 51; $t162 = $l4 & 1; if ($t161 < 0 || $t161 + 1 > $__astroPHP_N) __oob($t161);
$__astroPHP_M[$t161] = chr($t162 & 255);
$t163 = $l1 + 50; $t164 = $l12 >> (4 & 31); if ($t163 < 0 || $t163 + 1 > $__astroPHP_N) __oob($t163);
$__astroPHP_M[$t163] = chr($t164 & 255);
$t165 = $l1 + 49; $t166 = $l5; if ($t165 < 0 || $t165 + 1 > $__astroPHP_N) __oob($t165);
$__astroPHP_M[$t165] = chr($t166 & 255);
$t167 = $l1 + 48; $t168 = $l8 >> (6 & 31); if ($t167 < 0 || $t167 + 1 > $__astroPHP_N) __oob($t167);
$__astroPHP_M[$t167] = chr($t168 & 255);
$t169 = $l1 + 44; $t170 = 4294967295; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$__astroPHP_M[$t169] = chr($t170 & 255); $__astroPHP_M[$t169 + 1] = chr(($t170 >> 8) & 255); $__astroPHP_M[$t169 + 2] = chr(($t170 >> 16) & 255); $__astroPHP_M[$t169 + 3] = chr(($t170 >> 24) & 255);
$t171 = $l1 + 40; $t172 = $l13; if ($t171 < 0 || $t171 + 4 > $__astroPHP_N) __oob($t171);
$__astroPHP_M[$t171] = chr($t172 & 255); $__astroPHP_M[$t171 + 1] = chr(($t172 >> 8) & 255); $__astroPHP_M[$t171 + 2] = chr(($t172 >> 16) & 255); $__astroPHP_M[$t171 + 3] = chr(($t172 >> 24) & 255);
$t173 = $l1 + 36; $t174 = $l3; if ($t173 < 0 || $t173 + 1 > $__astroPHP_N) __oob($t173);
$__astroPHP_M[$t173] = chr($t174 & 255);
$t175 = $l1 + 32; $t176 = $l11; if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
$__astroPHP_M[$t175] = chr($t176 & 255); $__astroPHP_M[$t175 + 1] = chr(($t176 >> 8) & 255); $__astroPHP_M[$t175 + 2] = chr(($t176 >> 16) & 255); $__astroPHP_M[$t175 + 3] = chr(($t176 >> 24) & 255);
$t177 = $l1 + 28; $t178 = $l19; if ($t177 < 0 || $t177 + 4 > $__astroPHP_N) __oob($t177);
$__astroPHP_M[$t177] = chr($t178 & 255); $__astroPHP_M[$t177 + 1] = chr(($t178 >> 8) & 255); $__astroPHP_M[$t177 + 2] = chr(($t178 >> 16) & 255); $__astroPHP_M[$t177 + 3] = chr(($t178 >> 24) & 255);
$t179 = $l1 + 24; $t180 = $l18; if ($t179 < 0 || $t179 + 1 > $__astroPHP_N) __oob($t179);
$__astroPHP_M[$t179] = chr($t180 & 255);
$l4 = 2;
$l1 = $l1;
} while (false);
$t181 = $l0; $t182 = $l4; if ($t181 < 0 || $t181 + 1 > $__astroPHP_N) __oob($t181);
$__astroPHP_M[$t181] = chr($t182 & 255);
$t183 = $l0 + 4; $t184 = $l1; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$__astroPHP_M[$t183] = chr($t184 & 255); $__astroPHP_M[$t183 + 1] = chr(($t184 >> 8) & 255); $__astroPHP_M[$t183 + 2] = chr(($t184 >> 16) & 255); $__astroPHP_M[$t183 + 3] = chr(($t184 >> 24) & 255);
$__astroPHP_G0 = ($l10 + 96) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
