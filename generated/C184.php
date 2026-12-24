<?php
namespace AstroPHP\Internal\Generated;
final class C184 {
public static function f184($l0, $l1) {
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
$l16 = 0;
$l17 = 0;
$l2 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
$t0 = C755::f755($l1);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = $l1 + 288; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
C252::f252(($l2 + 40) & 0xFFFFFFFF, $l1, 119);
$t3 = $l2 + 44; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l2 + 40; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l5 = ord($__astroPHP_M[$t4]);
$t5 = $l1 + 553; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = (((ord($__astroPHP_M[$t5])) & 32) === 0);
if ($t6) { break 2; }
break 3;
} while (false);
C756::f756($l2, $l1);
$t7 = $l2; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l1 = ord($__astroPHP_M[$t7]);
$t8 = $l2 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l4 = unpack('V', $__astroPHP_M, $t8)[1];
break 3;
} while (false);
$t9 = $l1 + 296; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l16 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = (($l16 & 256) !== 0);
if ($t10) { break 1; }
$t11 = (((($l16 & 0xFFFFFFFF)) & 255) !== 19);
if ($t11) { break 1; }
do {
$t12 = $l1 + 298; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = ((ord($__astroPHP_M[$t12])) !== 1);
if ($t13) { break 1; }
$t14 = $l1 + 288; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$l16 = unpack('P', $__astroPHP_M, $t14)[1];
C150::f150($l1, ($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
} while (false);
$t15 = $l1 + 292; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l1 + 548; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
C151::f151(($l2 + 48) & 0xFFFFFFFF, $l1);
$t18 = $l2 + 48; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$l16 = unpack('P', $__astroPHP_M, $t18)[1];
$t19 = $l2 + 56; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l1 + 296; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = $l1 + 288; $t23 = $l16; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l1 + 553; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l6 = ord($__astroPHP_M[$t24]);
$t25 = $l1 + 553; $t26 = $l6 | 32; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255);
C184::f184(($l2 + 32) & 0xFFFFFFFF, $l1);
$t27 = $l2 + 36; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l7 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l2 + 32; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$l8 = ord($__astroPHP_M[$t28]);
$t29 = $l1 + 553; $t30 = $l6; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255);
$t31 = $l1 + 288; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$l17 = unpack('P', $__astroPHP_M, $t31)[1];
do {
$t32 = $l1 + 296; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$t33 = ((ord($__astroPHP_M[$t32])) === 126);
if ($t33) { break 1; }
C149::f149($l1, 126);
} while (false);
$t34 = $l1 + 292; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l1 + 548; $t36 = unpack('V', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
C151::f151(($l2 + 48) & 0xFFFFFFFF, $l1);
$t37 = $l2 + 48; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$l16 = unpack('P', $__astroPHP_M, $t37)[1];
$t38 = $l2 + 56; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$t39 = $l1 + 296; $t40 = unpack('P', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$t41 = $l1 + 288; $t42 = $l16; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
$t43 = $l1 + 553; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$l6 = ord($__astroPHP_M[$t43]);
$t44 = $l1 + 553; $t45 = $l6 & 223; if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255);
C184::f184(($l2 + 24) & 0xFFFFFFFF, $l1);
$t46 = $l2 + 28; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l9 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = $l2 + 24; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$l10 = ord($__astroPHP_M[$t47]);
$t48 = $l1 + 553; $t49 = $l6; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255);
do {
$t50 = $l1 + 296; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$l6 = ((unpack('P', $__astroPHP_M, $t50)[1]) & 0xFFFFFFFF);
$t51 = (($l6 & 255) === 99);
if ($t51) { break 1; }
C154::f154(($l2 + 16) & 0xFFFFFFFF, $l6);
$t52 = $l2 + 16; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = $l2 + 20; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l1 + 288; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
$l16 = unpack('P', $__astroPHP_M, $t54)[1];
$t55 = C581::f581(unpack('V', $__astroPHP_M, $t52)[1], unpack('V', $__astroPHP_M, $t53)[1], ($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF), ($l17 & 0xFFFFFFFF), ((__shru64($l17, 32)) & 0xFFFFFFFF));
C144::f144($l1, $t55);
} while (false);
do {
$t56 = $l1 + 296; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
$t57 = (((((((unpack('P', $__astroPHP_M, $t56)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t57) { break 1; }
$t58 = $l1 + 298; if ($t58 < 0 || $t58 + 1 > $__astroPHP_N) __oob($t58);
$t59 = (((ord($__astroPHP_M[$t58])) & 1) === 0);
if ($t59) { break 1; }
$t60 = $l1 + 288; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
$l16 = unpack('P', $__astroPHP_M, $t60)[1];
C150::f150($l1, ($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
} while (false);
$t61 = $l1 + 292; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = $l1 + 548; $t63 = unpack('V', $__astroPHP_M, $t61)[1]; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
C151::f151(($l2 + 48) & 0xFFFFFFFF, $l1);
$t64 = $l2 + 48; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
$l16 = unpack('P', $__astroPHP_M, $t64)[1];
$t65 = $l2 + 56; if ($t65 < 0 || $t65 + 8 > $__astroPHP_N) __oob($t65);
$t66 = $l1 + 296; $t67 = unpack('P', $__astroPHP_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
__st64($__astroPHP_M, $t66, $t67);
$t68 = $l1 + 288; $t69 = $l16; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
__st64($__astroPHP_M, $t68, $t69);
$t70 = $l1 + 553; if ($t70 < 0 || $t70 + 1 > $__astroPHP_N) __oob($t70);
$l6 = ord($__astroPHP_M[$t70]);
$t71 = $l1 + 553; $t72 = $l6 & 223; if ($t71 < 0 || $t71 + 1 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255);
C184::f184(($l2 + 8) & 0xFFFFFFFF, $l1);
$t73 = $l2 + 12; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l11 = unpack('V', $__astroPHP_M, $t73)[1];
$t74 = $l2 + 8; if ($t74 < 0 || $t74 + 1 > $__astroPHP_N) __oob($t74);
$l12 = ord($__astroPHP_M[$t74]);
$t75 = $l1 + 553; $t76 = $l6; if ($t75 < 0 || $t75 + 1 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255);
$t77 = $l1 + 548; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l13 = unpack('V', $__astroPHP_M, $t77)[1];
do {
do {
$t78 = $l1 + 544; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$l14 = unpack('V', $__astroPHP_M, $t78)[1];
$t79 = $l14 + 8; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l6 = unpack('V', $__astroPHP_M, $t79)[1];
$t80 = $l6 + 16; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l15 = unpack('V', $__astroPHP_M, $t80)[1];
$t81 = ($l15 >= 48);
if ($t81) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l15 = (($l15 + 4294967248) & 0xFFFFFFFF) & 4294967292;
$t82 = $l6; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$t83 = ($l15 < (unpack('V', $__astroPHP_M, $t82)[1]));
if ($t83) { break 1; }
$t84 = $l6 + 16; $t85 = $l15; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$l1 = $l15;
} while (false);
$l6 = $l1;
$l1 = $l6;
do {
$t86 = $l6;
if ($t86) { break 1; }
$t87 = C1786::f1786($l14, 4, 48);
$l1 = $t87;
} while (false);
do {
$l6 = $l1;
$t88 = ($l6 === 0);
if ($t88) { break 1; }
$t89 = $l6 + 40; $t90 = 4294967295; if ($t89 < 0 || $t89 + 8 > $__astroPHP_N) __oob($t89);
__st64($__astroPHP_M, $t89, $t90);
$t91 = $l6 + 36; $t92 = $l11; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l6 + 32; $t94 = $l12; if ($t93 < 0 || $t93 + 1 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255);
$t95 = $l6 + 28; $t96 = $l9; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l6 + 24; $t98 = $l10; if ($t97 < 0 || $t97 + 1 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255);
$t99 = $l6 + 20; $t100 = $l7; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l6 + 16; $t102 = $l8; if ($t101 < 0 || $t101 + 1 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255);
$t103 = $l6 + 12; $t104 = $l4; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255); $__astroPHP_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroPHP_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroPHP_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l6 + 8; $t106 = $l5; if ($t105 < 0 || $t105 + 1 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255);
$t107 = $l6 + 4; $t108 = $l13; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$__astroPHP_M[$t107] = chr($t108 & 255); $__astroPHP_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroPHP_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroPHP_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$t109 = $l6; $t110 = $l3; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$__astroPHP_M[$t109] = chr($t110 & 255); $__astroPHP_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroPHP_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroPHP_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$l1 = 15;
$l4 = $l6;
break 3;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = $l5;
$l4 = $l4;
} while (false);
$t111 = $l0; $t112 = $l1; if ($t111 < 0 || $t111 + 1 > $__astroPHP_N) __oob($t111);
$__astroPHP_M[$t111] = chr($t112 & 255);
$t113 = $l0 + 4; $t114 = $l4; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255); $__astroPHP_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroPHP_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroPHP_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
