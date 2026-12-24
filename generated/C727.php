<?php
namespace AstroPHP\Internal\Generated;
final class C727 {
public static function f727($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l2 = ($__astroPHP_G0 - 208) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l13 = unpack('P', $__astroPHP_M, $t0)[1];
$l3 = ($l13 & 0xFFFFFFFF);
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$t2 = (((((((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t2) { break 1; }
$t3 = $l1 + 298; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = (((ord($__astroPHP_M[$t3])) & 1) === 0);
if ($t4) { break 1; }
C150::f150($l1, $l3, ((__shru64($l13, 32)) & 0xFFFFFFFF));
} while (false);
$t5 = $l1 + 292; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 548; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C151::f151(($l2 + 112) & 0xFFFFFFFF, $l1);
$t8 = $l2 + 112; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l13 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l2 + 120; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l14 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = $l1 + 296; $t11 = $l14; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 288; $t13 = $l13; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
do {
$l4 = ($l14 & 0xFFFFFFFF);
$t14 = (($l4 & 255) !== 5);
if ($t14) { break 1; }
do {
$t15 = $l1 + 553; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = (ord($__astroPHP_M[$t15])) & 4;
if ($t16) { break 1; }
$t17 = C524::f524(($l13 & 0xFFFFFFFF), ((__shru64($l13, 32)) & 0xFFFFFFFF));
C440::f440($l1, $t17);
} while (false);
do {
$t18 = $l1 + 296; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = (((((((unpack('P', $__astroPHP_M, $t18)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t19) { break 1; }
$t20 = $l1 + 298; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$t21 = (((ord($__astroPHP_M[$t20])) & 1) === 0);
if ($t21) { break 1; }
$t22 = $l1 + 288; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$l13 = unpack('P', $__astroPHP_M, $t22)[1];
C150::f150($l1, ($l13 & 0xFFFFFFFF), ((__shru64($l13, 32)) & 0xFFFFFFFF));
} while (false);
$t23 = $l1 + 292; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l1 + 548; $t25 = unpack('V', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
C151::f151(($l2 + 112) & 0xFFFFFFFF, $l1);
$t26 = $l2 + 112; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$l13 = unpack('P', $__astroPHP_M, $t26)[1];
$t27 = $l2 + 120; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = $l1 + 296; $t29 = unpack('P', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$t30 = $l1 + 288; $t31 = $l13; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
} while (false);
$t32 = $l1 + 288; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$l13 = unpack('P', $__astroPHP_M, $t32)[1];
$l14 = __shru64($l13, 32);
do {
$t33 = $l1 + 296; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$t34 = ((ord($__astroPHP_M[$t33])) === 110);
if ($t34) { break 1; }
C149::f149($l1, 110);
} while (false);
$l5 = ($l14 & 0xFFFFFFFF);
$l6 = ($l13 & 0xFFFFFFFF);
$t35 = $l1 + 292; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = $l1 + 548; $t37 = unpack('V', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
C151::f151(($l2 + 112) & 0xFFFFFFFF, $l1);
$t38 = $l2 + 112; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$l13 = unpack('P', $__astroPHP_M, $t38)[1];
$t39 = $l2 + 120; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$l14 = unpack('P', $__astroPHP_M, $t39)[1];
$t40 = $l1 + 296; $t41 = $l14; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
__st64($__astroPHP_M, $t40, $t41);
$t42 = $l1 + 288; $t43 = $l13; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
do {
do {
do {
do {
do {
do {
$l7 = ($l14 & 0xFFFFFFFF);
$l8 = $l7 & 255;
$t44 = (__s32($l8) > __s32(81));
if ($t44) { break 1; }
$t45 = ($l8 === 10);
if ($t45) { break 2; }
$t46 = ($l8 === 35);
if ($t46) { break 3; }
break 5;
} while (false);
$t47 = ($l8 === 82);
if ($t47) { break 3; }
$t48 = ($l8 !== 134);
if ($t48) { break 4; }
C718::f718(($l2 + 80) & 0xFFFFFFFF, $l1, $l3, $l6, $l5, 255, 0, (int)((($l4 & 255) === 5)));
$t49 = $l2 + 84; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l1 = unpack('V', $__astroPHP_M, $t49)[1];
$l8 = 9;
break 5;
} while (false);
$l8 = ($l13 & 0xFFFFFFFF);
do {
$t50 = (((($l7 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t50) { break 1; }
$t51 = $l1 + 298; if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$t52 = (((ord($__astroPHP_M[$t51])) & 1) === 0);
if ($t52) { break 1; }
C150::f150($l1, $l8, ((__shru64($l13, 32)) & 0xFFFFFFFF));
} while (false);
$t53 = $l1 + 292; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l1 + 548; $t55 = unpack('V', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
C151::f151(($l2 + 112) & 0xFFFFFFFF, $l1);
$t56 = $l2 + 112; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
$l13 = unpack('P', $__astroPHP_M, $t56)[1];
$t57 = $l2 + 120; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
$t58 = $l1 + 296; $t59 = unpack('P', $__astroPHP_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
__st64($__astroPHP_M, $t58, $t59);
$t60 = $l1 + 288; $t61 = $l13; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
__st64($__astroPHP_M, $t60, $t61);
$t62 = $l1 + 553; if ($t62 < 0 || $t62 + 1 > $__astroPHP_N) __oob($t62);
$l7 = ord($__astroPHP_M[$t62]);
$t63 = $l1 + 553; $t64 = $l7 & 254; if ($t63 < 0 || $t63 + 1 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255);
$t65 = C606::f606($l1, $l8, 2, 0, 0);
$l8 = $t65;
$t66 = $l1 + 553; $t67 = $l7; if ($t66 < 0 || $t66 + 1 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255);
C725::f725(($l2 + 88) & 0xFFFFFFFF, $l1, $l3, $l6, $l5, $l8, (int)((($l4 & 255) === 5)));
$t68 = $l2 + 92; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l1 = unpack('V', $__astroPHP_M, $t68)[1];
$t69 = $l2 + 88; if ($t69 < 0 || $t69 + 1 > $__astroPHP_N) __oob($t69);
$l8 = ord($__astroPHP_M[$t69]);
break 4;
} while (false);
$l8 = ($l13 & 0xFFFFFFFF);
do {
$t70 = (((($l7 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t70) { break 1; }
$t71 = $l1 + 298; if ($t71 < 0 || $t71 + 1 > $__astroPHP_N) __oob($t71);
$t72 = (((ord($__astroPHP_M[$t71])) & 1) === 0);
if ($t72) { break 1; }
C150::f150($l1, $l8, ((__shru64($l13, 32)) & 0xFFFFFFFF));
} while (false);
$t73 = $l1 + 292; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$t74 = $l1 + 548; $t75 = unpack('V', $__astroPHP_M, $t73)[1]; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
C151::f151(($l2 + 112) & 0xFFFFFFFF, $l1);
$t76 = $l2 + 112; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
$l13 = unpack('P', $__astroPHP_M, $t76)[1];
$t77 = $l2 + 120; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
$t78 = $l1 + 296; $t79 = unpack('P', $__astroPHP_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
__st64($__astroPHP_M, $t78, $t79);
$t80 = $l1 + 288; $t81 = $l13; if ($t80 < 0 || $t80 + 8 > $__astroPHP_N) __oob($t80);
__st64($__astroPHP_M, $t80, $t81);
$t82 = $l1 + 553; if ($t82 < 0 || $t82 + 1 > $__astroPHP_N) __oob($t82);
$l7 = ord($__astroPHP_M[$t82]);
$t83 = $l1 + 553; $t84 = $l7 & 254; if ($t83 < 0 || $t83 + 1 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255);
$t85 = C606::f606($l1, $l8, 0, 0, 0);
$l8 = $t85;
$t86 = $l1 + 553; $t87 = $l7; if ($t86 < 0 || $t86 + 1 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255);
C725::f725(($l2 + 96) & 0xFFFFFFFF, $l1, $l3, $l6, $l5, $l8, (int)((($l4 & 255) === 5)));
$t88 = $l2 + 100; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$l1 = unpack('V', $__astroPHP_M, $t88)[1];
$t89 = $l2 + 96; if ($t89 < 0 || $t89 + 1 > $__astroPHP_N) __oob($t89);
$l8 = ord($__astroPHP_M[$t89]);
break 3;
} while (false);
$t90 = $l1 + 312; if ($t90 < 0 || $t90 + 8 > $__astroPHP_N) __oob($t90);
$l15 = unpack('P', $__astroPHP_M, $t90)[1];
$t91 = $l1 + 312; $t92 = 0; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l1 + 72; if ($t93 < 0 || $t93 + 8 > $__astroPHP_N) __oob($t93);
$t94 = $l2 + 120; $t95 = unpack('P', $__astroPHP_M, $t93)[1]; if ($t94 < 0 || $t94 + 8 > $__astroPHP_N) __oob($t94);
__st64($__astroPHP_M, $t94, $t95);
$t96 = $l1 + 64; if ($t96 < 0 || $t96 + 8 > $__astroPHP_N) __oob($t96);
$t97 = $l2 + 112; $t98 = unpack('P', $__astroPHP_M, $t96)[1]; if ($t97 < 0 || $t97 + 8 > $__astroPHP_N) __oob($t97);
__st64($__astroPHP_M, $t97, $t98);
$t99 = $l1 + 328; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$t100 = $l2 + 188; $t101 = unpack('V', $__astroPHP_M, $t99)[1]; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l1 + 548; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$t103 = $l2 + 184; $t104 = unpack('V', $__astroPHP_M, $t102)[1]; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255); $__astroPHP_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroPHP_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroPHP_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l1 + 206; if ($t105 < 0 || $t105 + 2 > $__astroPHP_N) __oob($t105);
$t106 = $l2 + 148; $t107 = (ord($__astroPHP_M[$t105]) | (ord($__astroPHP_M[$t105 + 1]) << 8)); if ($t106 < 0 || $t106 + 2 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255);
$t108 = $l1 + 36; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$t109 = $l2 + 144; $t110 = unpack('V', $__astroPHP_M, $t108)[1]; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$__astroPHP_M[$t109] = chr($t110 & 255); $__astroPHP_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroPHP_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroPHP_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l1 + 56; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$t112 = $l2 + 140; $t113 = unpack('V', $__astroPHP_M, $t111)[1]; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l1 + 160; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$l8 = unpack('V', $__astroPHP_M, $t114)[1];
$t115 = $l2 + 132; $t116 = $l8; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255); $__astroPHP_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroPHP_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroPHP_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l2 + 160; $t118 = $l13; if ($t117 < 0 || $t117 + 8 > $__astroPHP_N) __oob($t117);
__st64($__astroPHP_M, $t117, $t118);
$t119 = $l2 + 168; $t120 = $l14; if ($t119 < 0 || $t119 + 8 > $__astroPHP_N) __oob($t119);
__st64($__astroPHP_M, $t119, $t120);
$t121 = $l2 + 128; $t122 = ($l8) ? 2147483649 : 2147483648; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255); $__astroPHP_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroPHP_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroPHP_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l2 + 176; $t124 = $l15; if ($t123 < 0 || $t123 + 8 > $__astroPHP_N) __oob($t123);
__st64($__astroPHP_M, $t123, $t124);
$l8 = ($l13 & 0xFFFFFFFF);
do {
$t125 = (((($l7 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t125) { break 1; }
$t126 = $l1 + 298; if ($t126 < 0 || $t126 + 1 > $__astroPHP_N) __oob($t126);
$t127 = (((ord($__astroPHP_M[$t126])) & 1) === 0);
if ($t127) { break 1; }
C150::f150($l1, $l8, ((__shru64($l13, 32)) & 0xFFFFFFFF));
} while (false);
$t128 = $l1 + 292; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$t129 = $l1 + 548; $t130 = unpack('V', $__astroPHP_M, $t128)[1]; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$__astroPHP_M[$t129] = chr($t130 & 255); $__astroPHP_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroPHP_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroPHP_M[$t129 + 3] = chr(($t130 >> 24) & 255);
C151::f151(($l2 + 192) & 0xFFFFFFFF, $l1);
$t131 = $l2 + 192; if ($t131 < 0 || $t131 + 8 > $__astroPHP_N) __oob($t131);
$l13 = unpack('P', $__astroPHP_M, $t131)[1];
$t132 = $l2 + 200; if ($t132 < 0 || $t132 + 8 > $__astroPHP_N) __oob($t132);
$l14 = unpack('P', $__astroPHP_M, $t132)[1];
$t133 = $l1 + 296; $t134 = $l14; if ($t133 < 0 || $t133 + 8 > $__astroPHP_N) __oob($t133);
__st64($__astroPHP_M, $t133, $t134);
$t135 = $l1 + 288; $t136 = $l13; if ($t135 < 0 || $t135 + 8 > $__astroPHP_N) __oob($t135);
__st64($__astroPHP_M, $t135, $t136);
do {
do {
do {
do {
$l9 = ($l14 & 0xFFFFFFFF);
$l7 = $l9 & 255;
$t137 = ($l7 + 4294967292) & 0xFFFFFFFF;
if ($t137 === 0) { break 4; } elseif ($t137 === 1) { break 2; } elseif ($t137 === 2) { break 2; } elseif ($t137 === 3) { break 2; } elseif ($t137 === 4) { break 2; } elseif ($t137 === 5) { break 2; } elseif ($t137 === 6) { break 2; } elseif ($t137 === 7) { break 2; } elseif ($t137 === 8) { break 2; } elseif ($t137 === 9) { break 2; } elseif ($t137 === 10) { break 2; } elseif ($t137 === 11) { break 2; } elseif ($t137 === 12) { break 2; } elseif ($t137 === 13) { break 2; } elseif ($t137 === 14) { break 2; } elseif ($t137 === 15) { break 2; } elseif ($t137 === 16) { break 2; } elseif ($t137 === 17) { break 2; } elseif ($t137 === 18) { break 2; } elseif ($t137 === 19) { break 2; } elseif ($t137 === 20) { break 2; } elseif ($t137 === 21) { break 3; } elseif ($t137 === 22) { break 3; } else { break 1; }
} while (false);
$t138 = ((($l7 + 4294967188) & 0xFFFFFFFF) < 2);
if ($t138) { break 3; }
} while (false);
$t139 = (((($l9 + 4294967291) & 0xFFFFFFFF) & 255) < 87);
if ($t139) { break 2; }
} while (false);
$l10 = ($l1 + 312) & 0xFFFFFFFF;
$t140 = $l2 + 180; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$l11 = unpack('V', $__astroPHP_M, $t140)[1];
$t141 = $l2 + 176; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$l12 = unpack('V', $__astroPHP_M, $t141)[1];
$t142 = $l2 + 188; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$l7 = unpack('V', $__astroPHP_M, $t142)[1];
$t143 = $l2 + 184; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$l8 = unpack('V', $__astroPHP_M, $t143)[1];
$t144 = $l2 + 160; if ($t144 < 0 || $t144 + 8 > $__astroPHP_N) __oob($t144);
$l13 = unpack('P', $__astroPHP_M, $t144)[1];
$t145 = $l2 + 168; if ($t145 < 0 || $t145 + 8 > $__astroPHP_N) __oob($t145);
$l14 = unpack('P', $__astroPHP_M, $t145)[1];
C207::f207($l1, ($l2 + 112) & 0xFFFFFFFF);
$t146 = $l1 + 296; $t147 = $l14; if ($t146 < 0 || $t146 + 8 > $__astroPHP_N) __oob($t146);
__st64($__astroPHP_M, $t146, $t147);
$t148 = $l1 + 288; $t149 = $l13; if ($t148 < 0 || $t148 + 8 > $__astroPHP_N) __oob($t148);
__st64($__astroPHP_M, $t148, $t149);
$t150 = $l1 + 548; $t151 = $l8; if ($t150 < 0 || $t150 + 4 > $__astroPHP_N) __oob($t150);
$__astroPHP_M[$t150] = chr($t151 & 255); $__astroPHP_M[$t150 + 1] = chr(($t151 >> 8) & 255); $__astroPHP_M[$t150 + 2] = chr(($t151 >> 16) & 255); $__astroPHP_M[$t150 + 3] = chr(($t151 >> 24) & 255);
do {
$t152 = $l1 + 328; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$l9 = unpack('V', $__astroPHP_M, $t152)[1];
$t153 = ($l9 < $l7);
if ($t153) { break 1; }
$t154 = $l1 + 328; $t155 = $l7; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$__astroPHP_M[$t154] = chr($t155 & 255); $__astroPHP_M[$t154 + 1] = chr(($t155 >> 8) & 255); $__astroPHP_M[$t154 + 2] = chr(($t155 >> 16) & 255); $__astroPHP_M[$t154 + 3] = chr(($t155 >> 24) & 255);
$t156 = ($l9 === $l7);
if ($t156) { break 1; }
$t157 = $l1 + 324; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$l8 = ((unpack('V', $__astroPHP_M, $t157)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l7 = ($l9 - $l7) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l8;
C208::f208($l8);
$l8 = ($l8 + 4) & 0xFFFFFFFF;
$l9 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l7 = $l9;
$t158 = $l9;
if ($t158) { continue 1; }
break;
}
} while (false);
do {
$t159 = $l10; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$t160 = ((unpack('V', $__astroPHP_M, $t159)[1]) === 0);
if ($t160) { break 1; }
C208::f208($l10);
} while (false);
$t161 = $l1 + 316; $t162 = $l11; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$__astroPHP_M[$t161] = chr($t162 & 255); $__astroPHP_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroPHP_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroPHP_M[$t161 + 3] = chr(($t162 >> 24) & 255);
$t163 = $l1 + 312; $t164 = $l12; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$__astroPHP_M[$t163] = chr($t164 & 255); $__astroPHP_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroPHP_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroPHP_M[$t163 + 3] = chr(($t164 >> 24) & 255);
break 2;
} while (false);
$t165 = $l1 + 553; if ($t165 < 0 || $t165 + 1 > $__astroPHP_N) __oob($t165);
$l7 = ord($__astroPHP_M[$t165]);
$t166 = $l1 + 553; $t167 = $l7 & 254; if ($t166 < 0 || $t166 + 1 > $__astroPHP_N) __oob($t166);
$__astroPHP_M[$t166] = chr($t167 & 255);
$t168 = C606::f606($l1, $l8, 1, 0, 0);
$l8 = $t168;
$t169 = $l1 + 553; $t170 = $l7; if ($t169 < 0 || $t169 + 1 > $__astroPHP_N) __oob($t169);
$__astroPHP_M[$t169] = chr($t170 & 255);
C725::f725(($l2 + 104) & 0xFFFFFFFF, $l1, $l3, $l6, $l5, $l8, (int)((($l4 & 255) === 5)));
$t171 = $l2 + 108; if ($t171 < 0 || $t171 + 4 > $__astroPHP_N) __oob($t171);
$l3 = unpack('V', $__astroPHP_M, $t171)[1];
$t172 = $l2 + 104; if ($t172 < 0 || $t172 + 1 > $__astroPHP_N) __oob($t172);
$l5 = ord($__astroPHP_M[$t172]);
do {
$t173 = $l2 + 128; if ($t173 < 0 || $t173 + 4 > $__astroPHP_N) __oob($t173);
$t174 = (__s32((unpack('V', $__astroPHP_M, $t173)[1])) < __s32(2147483650));
if ($t174) { break 1; }
$l6 = ($l2 + 128) & 0xFFFFFFFF;
do {
$t175 = $l2 + 136; if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
$l8 = unpack('V', $__astroPHP_M, $t175)[1];
$t176 = ($l8 === 0);
if ($t176) { break 1; }
$t177 = $l2 + 132; if ($t177 < 0 || $t177 + 4 > $__astroPHP_N) __oob($t177);
$l1 = unpack('V', $__astroPHP_M, $t177)[1];
$l8 = $l8;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
C208::f208($l1);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l4 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l8 = $l4;
$t178 = $l4;
if ($t178) { continue 1; }
break;
}
} while (false);
C112::f112($l6, 4, 4);
} while (false);
do {
$t179 = $l2 + 176; if ($t179 < 0 || $t179 + 4 > $__astroPHP_N) __oob($t179);
$t180 = ((unpack('V', $__astroPHP_M, $t179)[1]) === 0);
if ($t180) { break 1; }
C208::f208(($l2 + 176) & 0xFFFFFFFF);
} while (false);
$l1 = $l3;
$l8 = $l5;
break 2;
} while (false);
do {
do {
do {
$t181 = $l1 + 296; if ($t181 < 0 || $t181 + 1 > $__astroPHP_N) __oob($t181);
$t182 = ((ord($__astroPHP_M[$t181])) !== 5);
if ($t182) { break 1; }
$t183 = C214::f214($l1);
$t184 = $t183;
if ($t184) { break 2; }
} while (false);
do {
do {
do {
do {
do {
do {
$t185 = $l1 + 296; if ($t185 < 0 || $t185 + 1 > $__astroPHP_N) __oob($t185);
$t186 = ((ord($__astroPHP_M[$t185])) !== 75);
if ($t186) { break 1; }
$t187 = C215::f215($l1);
$t188 = $t187;
if ($t188) { break 2; }
} while (false);
$t189 = $l1 + 296; if ($t189 < 0 || $t189 + 8 > $__astroPHP_N) __oob($t189);
$l13 = unpack('P', $__astroPHP_M, $t189)[1];
$l9 = ($l13 & 0xFFFFFFFF);
$l8 = $l9 & 255;
$t190 = ($l8 === 133);
if ($t190) { break 2; }
$l7 = 0;
do {
$t191 = ($l8 !== 39);
if ($t191) { break 1; }
$l7 = ((int)((($l4 & 255) !== 5))) & ((int)((($l13 & 65536) === 0)));
} while (false);
$l11 = $l7;
$t192 = $l1 + 288; if ($t192 < 0 || $t192 + 8 > $__astroPHP_N) __oob($t192);
$l13 = unpack('P', $__astroPHP_M, $t192)[1];
$t193 = $l1 + 553; if ($t193 < 0 || $t193 + 1 > $__astroPHP_N) __oob($t193);
$l7 = ord($__astroPHP_M[$t193]);
$t194 = $l1 + 553; $t195 = $l7 & 254; if ($t194 < 0 || $t194 + 1 > $__astroPHP_N) __oob($t194);
$__astroPHP_M[$t194] = chr($t195 & 255);
C451::f451(($l2 + 72) & 0xFFFFFFFF, $l1);
$t196 = $l2 + 76; if ($t196 < 0 || $t196 + 4 > $__astroPHP_N) __oob($t196);
$l10 = unpack('V', $__astroPHP_M, $t196)[1];
$t197 = $l2 + 72; if ($t197 < 0 || $t197 + 1 > $__astroPHP_N) __oob($t197);
$l8 = ord($__astroPHP_M[$t197]);
$t198 = $l1 + 553; $t199 = $l7; if ($t198 < 0 || $t198 + 1 > $__astroPHP_N) __oob($t198);
$__astroPHP_M[$t198] = chr($t199 & 255);
$t200 = $l1 + 296; if ($t200 < 0 || $t200 + 1 > $__astroPHP_N) __oob($t200);
$t201 = ((ord($__astroPHP_M[$t200])) + 4294967271) & 0xFFFFFFFF;
if ($t201 === 0) { break 4; } elseif ($t201 === 1) { break 3; } elseif ($t201 === 2) { break 3; } elseif ($t201 === 3) { break 3; } elseif ($t201 === 4) { break 3; } elseif ($t201 === 5) { break 3; } elseif ($t201 === 6) { break 3; } elseif ($t201 === 7) { break 3; } elseif ($t201 === 8) { break 3; } elseif ($t201 === 9) { break 3; } elseif ($t201 === 10) { break 3; } elseif ($t201 === 11) { break 3; } elseif ($t201 === 12) { break 3; } elseif ($t201 === 13) { break 3; } elseif ($t201 === 14) { break 3; } elseif ($t201 === 15) { break 3; } elseif ($t201 === 16) { break 3; } elseif ($t201 === 17) { break 3; } elseif ($t201 === 18) { break 5; } else { break 3; }
} while (false);
C728::f728(($l2 + 16) & 0xFFFFFFFF, $l1, $l3, $l6, $l5, (int)((($l4 & 255) === 5)));
$t202 = $l2 + 20; if ($t202 < 0 || $t202 + 4 > $__astroPHP_N) __oob($t202);
$l1 = unpack('V', $__astroPHP_M, $t202)[1];
$t203 = $l2 + 16; if ($t203 < 0 || $t203 + 1 > $__astroPHP_N) __oob($t203);
$l8 = ord($__astroPHP_M[$t203]);
break 7;
} while (false);
C718::f718(($l2 + 24) & 0xFFFFFFFF, $l1, $l3, $l6, $l5, 255, 0, (int)((($l4 & 255) === 5)));
$t204 = $l2 + 28; if ($t204 < 0 || $t204 + 4 > $__astroPHP_N) __oob($t204);
$l1 = unpack('V', $__astroPHP_M, $t204)[1];
$l8 = 9;
break 6;
} while (false);
C718::f718(($l2 + 32) & 0xFFFFFFFF, $l1, $l3, $l6, $l5, $l8, $l10, (int)((($l4 & 255) === 5)));
$t205 = $l2 + 36; if ($t205 < 0 || $t205 + 4 > $__astroPHP_N) __oob($t205);
$l1 = unpack('V', $__astroPHP_M, $t205)[1];
$l8 = 9;
break 5;
} while (false);
C585::f585(($l2 + 48) & 0xFFFFFFFF, $l8, $l10, $l1);
$t206 = $l2 + 48; if ($t206 < 0 || $t206 + 1 > $__astroPHP_N) __oob($t206);
$t207 = $l2 + 52; if ($t207 < 0 || $t207 + 4 > $__astroPHP_N) __oob($t207);
C721::f721(($l2 + 40) & 0xFFFFFFFF, $l1, $l3, $l6, $l5, (int)((($l4 & 255) === 5)), ord($__astroPHP_M[$t206]), unpack('V', $__astroPHP_M, $t207)[1]);
$t208 = $l2 + 44; if ($t208 < 0 || $t208 + 4 > $__astroPHP_N) __oob($t208);
$l1 = unpack('V', $__astroPHP_M, $t208)[1];
$l8 = 7;
break 4;
} while (false);
$l7 = ($l13 & 0xFFFFFFFF);
$t209 = (($l11 & ((int)((($l8 & 255) === 7)))) === 0);
if ($t209) { break 2; }
$t210 = $l1 + 548; if ($t210 < 0 || $t210 + 4 > $__astroPHP_N) __oob($t210);
$t211 = C729::f729($l7, unpack('V', $__astroPHP_M, $t210)[1]);
$l12 = $t211;
do {
$t212 = $l1 + 328; if ($t212 < 0 || $t212 + 4 > $__astroPHP_N) __oob($t212);
$l11 = unpack('V', $__astroPHP_M, $t212)[1];
$t213 = $l1 + 320; if ($t213 < 0 || $t213 + 4 > $__astroPHP_N) __oob($t213);
$t214 = ($l11 !== (unpack('V', $__astroPHP_M, $t213)[1]));
if ($t214) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t215 = $l1 + 324; if ($t215 < 0 || $t215 + 4 > $__astroPHP_N) __oob($t215);
$t216 = (((unpack('V', $__astroPHP_M, $t215)[1]) + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t217 = $l12; if ($t216 < 0 || $t216 + 4 > $__astroPHP_N) __oob($t216);
$__astroPHP_M[$t216] = chr($t217 & 255); $__astroPHP_M[$t216 + 1] = chr(($t217 >> 8) & 255); $__astroPHP_M[$t216 + 2] = chr(($t217 >> 16) & 255); $__astroPHP_M[$t216 + 3] = chr(($t217 >> 24) & 255);
$t218 = $l1 + 328; $t219 = ($l11 + 1) & 0xFFFFFFFF; if ($t218 < 0 || $t218 + 4 > $__astroPHP_N) __oob($t218);
$__astroPHP_M[$t218] = chr($t219 & 255); $__astroPHP_M[$t218 + 1] = chr(($t219 >> 8) & 255); $__astroPHP_M[$t218 + 2] = chr(($t219 >> 16) & 255); $__astroPHP_M[$t218 + 3] = chr(($t219 >> 24) & 255);
break 2;
} while (false);
C728::f728(($l2 + 8) & 0xFFFFFFFF, $l1, $l3, $l6, $l5, (int)((($l4 & 255) === 5)));
$t220 = $l2 + 12; if ($t220 < 0 || $t220 + 4 > $__astroPHP_N) __oob($t220);
$l1 = unpack('V', $__astroPHP_M, $t220)[1];
$t221 = $l2 + 8; if ($t221 < 0 || $t221 + 1 > $__astroPHP_N) __oob($t221);
$l8 = ord($__astroPHP_M[$t221]);
break 2;
} while (false);
do {
$t222 = (($l9 & 255) !== 82);
if ($t222) { break 1; }
$t223 = $l1 + 548; if ($t223 < 0 || $t223 + 4 > $__astroPHP_N) __oob($t223);
$t224 = C730::f730($l7, unpack('V', $__astroPHP_M, $t223)[1]);
$l9 = $t224;
do {
$t225 = $l1 + 328; if ($t225 < 0 || $t225 + 4 > $__astroPHP_N) __oob($t225);
$l7 = unpack('V', $__astroPHP_M, $t225)[1];
$t226 = $l1 + 320; if ($t226 < 0 || $t226 + 4 > $__astroPHP_N) __oob($t226);
$t227 = ($l7 !== (unpack('V', $__astroPHP_M, $t226)[1]));
if ($t227) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t228 = $l1 + 324; if ($t228 < 0 || $t228 + 4 > $__astroPHP_N) __oob($t228);
$t229 = (((unpack('V', $__astroPHP_M, $t228)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t230 = $l9; if ($t229 < 0 || $t229 + 4 > $__astroPHP_N) __oob($t229);
$__astroPHP_M[$t229] = chr($t230 & 255); $__astroPHP_M[$t229 + 1] = chr(($t230 >> 8) & 255); $__astroPHP_M[$t229 + 2] = chr(($t230 >> 16) & 255); $__astroPHP_M[$t229 + 3] = chr(($t230 >> 24) & 255);
$t231 = $l1 + 328; $t232 = ($l7 + 1) & 0xFFFFFFFF; if ($t231 < 0 || $t231 + 4 > $__astroPHP_N) __oob($t231);
$__astroPHP_M[$t231] = chr($t232 & 255); $__astroPHP_M[$t231 + 1] = chr(($t232 >> 8) & 255); $__astroPHP_M[$t231 + 2] = chr(($t232 >> 16) & 255); $__astroPHP_M[$t231 + 3] = chr(($t232 >> 24) & 255);
} while (false);
C585::f585(($l2 + 64) & 0xFFFFFFFF, $l8, $l10, $l1);
$t233 = $l2 + 64; if ($t233 < 0 || $t233 + 1 > $__astroPHP_N) __oob($t233);
$t234 = $l2 + 68; if ($t234 < 0 || $t234 + 4 > $__astroPHP_N) __oob($t234);
C722::f722(($l2 + 56) & 0xFFFFFFFF, $l1, $l3, $l6, $l5, (int)((($l4 & 255) === 5)), ord($__astroPHP_M[$t233]), unpack('V', $__astroPHP_M, $t234)[1]);
$t235 = $l2 + 60; if ($t235 < 0 || $t235 + 4 > $__astroPHP_N) __oob($t235);
$l1 = unpack('V', $__astroPHP_M, $t235)[1];
$l8 = 8;
} while (false);
$t236 = $l0; $t237 = $l8; if ($t236 < 0 || $t236 + 1 > $__astroPHP_N) __oob($t236);
$__astroPHP_M[$t236] = chr($t237 & 255);
$t238 = $l0 + 4; $t239 = $l1; if ($t238 < 0 || $t238 + 4 > $__astroPHP_N) __oob($t238);
$__astroPHP_M[$t238] = chr($t239 & 255); $__astroPHP_M[$t238 + 1] = chr(($t239 >> 8) & 255); $__astroPHP_M[$t238 + 2] = chr(($t239 >> 16) & 255); $__astroPHP_M[$t238 + 3] = chr(($t239 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 208) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
