<?php
namespace AstroPHP\Internal\Generated;
final class C185 {
public static function f185($l0, $l1, $l2, $l3, $l4, $l5) {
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
$l6 = ($__astroPHP_G0 - 112) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
$t0 = $l6 + 40; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 32; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l6 + 44; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
do {
do {
do {
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l7 = ord($__astroPHP_M[$t7]);
$t8 = (($l2 & 255) === $l7);
if ($t8) { break 1; }
$t9 = ($l7 < 2);
if ($t9) { break 1; }
$t10 = $l1 + 312; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ((unpack('V', $__astroPHP_M, $t10)[1]) === 0);
if ($t11) { break 2; }
} while (false);
$t12 = $l6 + 40; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l6 + 32; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l0; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$l7 = 16;
$l1 = 0;
break 2;
} while (false);
C186::f186(($l6 + 48) & 0xFFFFFFFF, $l1);
$t18 = C187::f187(($l6 + 32) & 0xFFFFFFFF, 0, 1);
$l7 = $t18 & 255;
$t19 = ($l7 !== 2);
if ($t19) { break 2; }
$t20 = $l6 + 32; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l6 + 36; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l8 = unpack('V', $__astroPHP_M, $t21)[1];
$l7 = ((unpack('V', $__astroPHP_M, $t20)[1]) + (__mul32($l8, 60))) & 0xFFFFFFFF;
$t22 = $l6 + 48; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l7; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l6 + 56; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$t26 = $l7 + 8; $t27 = unpack('P', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$t28 = $l6 + 64; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$t29 = $l7 + 16; $t30 = unpack('P', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
$t31 = $l6 + 72; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$t32 = $l7 + 24; $t33 = unpack('P', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
$t34 = $l6 + 80; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l7 + 32; $t36 = unpack('P', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$t37 = $l6 + 88; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$t38 = $l7 + 40; $t39 = unpack('P', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
$t40 = $l6 + 96; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
$t41 = $l7 + 48; $t42 = unpack('P', $__astroPHP_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
$t43 = $l6 + 104; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = $l7 + 56; $t45 = unpack('V', $__astroPHP_M, $t43)[1]; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l6 + 36; $t47 = ($l8 + 1) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
do {
do {
$t48 = $l1 + 296; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
$l7 = ((unpack('P', $__astroPHP_M, $t48)[1]) & 0xFFFFFFFF);
$t49 = (($l2 & 255) === ($l7 & 255));
if ($t49) { break 1; }
$t50 = (($l7 & 255) < 2);
if ($t50) { break 1; }
$t51 = $l1 + 312; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = unpack('V', $__astroPHP_M, $t51)[1];
if ($t52) { break 1; }
$l9 = (int)((((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86));
$l7 = $l7;
$t53 = $l1 + 288; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$l11 = unpack('P', $__astroPHP_M, $t53)[1];
$l8 = ($l11 & 0xFFFFFFFF);
$l10 = ((__shru64($l11, 32)) & 0xFFFFFFFF);
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l10;
$l8 = $l8;
do {
$l7 = $l7;
$t54 = (($l3 & 255) === ($l7 & 255));
if ($t54) { break 1; }
C154::f154(($l6 + 24) & 0xFFFFFFFF, $l2);
C154::f154(($l6 + 16) & 0xFFFFFFFF, $l3);
C154::f154(($l6 + 8) & 0xFFFFFFFF, $l7);
$t55 = $l6 + 24; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = $l6 + 28; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = $l6 + 16; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = $l6 + 20; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = $l6 + 8; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$t60 = $l6 + 12; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = C163::f163(unpack('V', $__astroPHP_M, $t55)[1], unpack('V', $__astroPHP_M, $t56)[1], unpack('V', $__astroPHP_M, $t57)[1], unpack('V', $__astroPHP_M, $t58)[1], unpack('V', $__astroPHP_M, $t59)[1], unpack('V', $__astroPHP_M, $t60)[1], $l8, $l10, $l4, $l5);
C144::f144($l1, $t61);
$t62 = $l6 + 40; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
$t63 = $l0 + 8; $t64 = unpack('P', $__astroPHP_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
__st64($__astroPHP_M, $t63, $t64);
$t65 = $l6 + 32; if ($t65 < 0 || $t65 + 8 > $__astroPHP_N) __oob($t65);
$t66 = $l0; $t67 = unpack('P', $__astroPHP_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
__st64($__astroPHP_M, $t66, $t67);
$l7 = 16;
$l1 = 0;
break 5;
} while (false);
do {
$t68 = $l9;
if ($t68) { break 1; }
$t69 = $l1 + 298; if ($t69 < 0 || $t69 + 1 > $__astroPHP_N) __oob($t69);
$t70 = (((ord($__astroPHP_M[$t69])) & 1) === 0);
if ($t70) { break 1; }
C150::f150($l1, $l8, $l10);
} while (false);
$t71 = $l1 + 292; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = $l1 + 548; $t73 = unpack('V', $__astroPHP_M, $t71)[1]; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
C151::f151(($l6 + 48) & 0xFFFFFFFF, $l1);
$t74 = $l6 + 48; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
$l11 = unpack('P', $__astroPHP_M, $t74)[1];
$t75 = $l6 + 56; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
$l12 = unpack('P', $__astroPHP_M, $t75)[1];
$t76 = $l1 + 296; $t77 = $l12; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
__st64($__astroPHP_M, $t76, $t77);
$t78 = $l1 + 288; $t79 = $l11; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
__st64($__astroPHP_M, $t78, $t79);
$l8 = $l2 & 255;
$t80 = ($l8 === ((($l12 & 0xFFFFFFFF)) & 255));
if ($t80) { break 3; }
C186::f186(($l6 + 48) & 0xFFFFFFFF, $l1);
do {
$t81 = $l6 + 36; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$t82 = $l6 + 40; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l7 = unpack('V', $__astroPHP_M, $t82)[1];
$t83 = ((unpack('V', $__astroPHP_M, $t81)[1]) !== $l7);
if ($t83) { break 1; }
$t84 = C187::f187(($l6 + 32) & 0xFFFFFFFF, $l7, 1);
$l7 = $t84 & 255;
$t85 = ($l7 !== 2);
if ($t85) { break 7; }
} while (false);
$t86 = $l6 + 32; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$t87 = $l6 + 36; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l10 = unpack('V', $__astroPHP_M, $t87)[1];
$l7 = ((unpack('V', $__astroPHP_M, $t86)[1]) + (__mul32($l10, 60))) & 0xFFFFFFFF;
$t88 = $l6 + 48; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
$t89 = $l7; $t90 = unpack('P', $__astroPHP_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroPHP_N) __oob($t89);
__st64($__astroPHP_M, $t89, $t90);
$t91 = $l6 + 56; if ($t91 < 0 || $t91 + 8 > $__astroPHP_N) __oob($t91);
$t92 = $l7 + 8; $t93 = unpack('P', $__astroPHP_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroPHP_N) __oob($t92);
__st64($__astroPHP_M, $t92, $t93);
$t94 = $l6 + 64; if ($t94 < 0 || $t94 + 8 > $__astroPHP_N) __oob($t94);
$t95 = $l7 + 16; $t96 = unpack('P', $__astroPHP_M, $t94)[1]; if ($t95 < 0 || $t95 + 8 > $__astroPHP_N) __oob($t95);
__st64($__astroPHP_M, $t95, $t96);
$t97 = $l6 + 72; if ($t97 < 0 || $t97 + 8 > $__astroPHP_N) __oob($t97);
$t98 = $l7 + 24; $t99 = unpack('P', $__astroPHP_M, $t97)[1]; if ($t98 < 0 || $t98 + 8 > $__astroPHP_N) __oob($t98);
__st64($__astroPHP_M, $t98, $t99);
$t100 = $l6 + 80; if ($t100 < 0 || $t100 + 8 > $__astroPHP_N) __oob($t100);
$t101 = $l7 + 32; $t102 = unpack('P', $__astroPHP_M, $t100)[1]; if ($t101 < 0 || $t101 + 8 > $__astroPHP_N) __oob($t101);
__st64($__astroPHP_M, $t101, $t102);
$t103 = $l6 + 88; if ($t103 < 0 || $t103 + 8 > $__astroPHP_N) __oob($t103);
$t104 = $l7 + 40; $t105 = unpack('P', $__astroPHP_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
__st64($__astroPHP_M, $t104, $t105);
$t106 = $l6 + 96; if ($t106 < 0 || $t106 + 8 > $__astroPHP_N) __oob($t106);
$t107 = $l7 + 48; $t108 = unpack('P', $__astroPHP_M, $t106)[1]; if ($t107 < 0 || $t107 + 8 > $__astroPHP_N) __oob($t107);
__st64($__astroPHP_M, $t107, $t108);
$t109 = $l6 + 104; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$t110 = $l7 + 56; $t111 = unpack('V', $__astroPHP_M, $t109)[1]; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l6 + 36; $t113 = ($l10 + 1) & 0xFFFFFFFF; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l1 + 296; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$l10 = unpack('V', $__astroPHP_M, $t114)[1];
$l7 = $l10 & 255;
$t115 = ($l8 === $l7);
if ($t115) { break 2; }
$t116 = ($l7 < 2);
if ($t116) { break 2; }
$l7 = $l10;
$t117 = $l1 + 288; if ($t117 < 0 || $t117 + 8 > $__astroPHP_N) __oob($t117);
$l11 = unpack('P', $__astroPHP_M, $t117)[1];
$l8 = ($l11 & 0xFFFFFFFF);
$l10 = ((__shru64($l11, 32)) & 0xFFFFFFFF);
$t118 = $l1 + 312; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$t119 = ((unpack('V', $__astroPHP_M, $t118)[1]) === 0);
if ($t119) { continue 1; }
break;
}
} while (false);
$t120 = $l6 + 40; if ($t120 < 0 || $t120 + 8 > $__astroPHP_N) __oob($t120);
$t121 = $l0 + 8; $t122 = unpack('P', $__astroPHP_M, $t120)[1]; if ($t121 < 0 || $t121 + 8 > $__astroPHP_N) __oob($t121);
__st64($__astroPHP_M, $t121, $t122);
$t123 = $l6 + 32; if ($t123 < 0 || $t123 + 8 > $__astroPHP_N) __oob($t123);
$t124 = $l0; $t125 = unpack('P', $__astroPHP_M, $t123)[1]; if ($t124 < 0 || $t124 + 8 > $__astroPHP_N) __oob($t124);
__st64($__astroPHP_M, $t124, $t125);
$l7 = 16;
$l1 = 0;
break 2;
} while (false);
$t126 = $l6 + 32; if ($t126 < 0 || $t126 + 8 > $__astroPHP_N) __oob($t126);
$t127 = $l0; $t128 = unpack('P', $__astroPHP_M, $t126)[1]; if ($t127 < 0 || $t127 + 8 > $__astroPHP_N) __oob($t127);
__st64($__astroPHP_M, $t127, $t128);
$t129 = $l6 + 40; if ($t129 < 0 || $t129 + 8 > $__astroPHP_N) __oob($t129);
$t130 = $l0 + 8; $t131 = unpack('P', $__astroPHP_M, $t129)[1]; if ($t130 < 0 || $t130 + 8 > $__astroPHP_N) __oob($t130);
__st64($__astroPHP_M, $t130, $t131);
$t132 = $l0 + 16; $t133 = 1; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$__astroPHP_M[$t132] = chr($t133 & 255); $__astroPHP_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroPHP_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroPHP_M[$t132 + 3] = chr(($t133 >> 24) & 255);
$l7 = 20;
$t134 = $l1 + 548; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$l1 = ((unpack('V', $__astroPHP_M, $t134)[1]) + 4294967295) & 0xFFFFFFFF;
} while (false);
$t135 = (($l0 + $l7) & 0xFFFFFFFF); $t136 = $l1; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255); $__astroPHP_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroPHP_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroPHP_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$__astroPHP_G0 = ($l6 + 112) & 0xFFFFFFFF;
return;
} while (false);
C1790::f1790($l7 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l7 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
