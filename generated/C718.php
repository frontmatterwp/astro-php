<?php
namespace AstroPHP\Internal\Generated;
final class C718 {
public static function f718($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l8 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l8;
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 134);
if ($t1) { break 1; }
C149::f149($l1, 134);
} while (false);
$t2 = $l1 + 292; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l1 + 548; $t4 = unpack('V', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
C151::f151(($l8 + 48) & 0xFFFFFFFF, $l1);
$t5 = $l8 + 48; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l16 = unpack('P', $__astroPHP_M, $t5)[1];
$t6 = $l8 + 56; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$t7 = $l1 + 296; $t8 = unpack('P', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l1 + 288; $t10 = $l16; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
do {
$t11 = (($l5 & 255) !== 64);
if ($t11) { break 1; }
C1615::f1615(($l8 + 40) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF);
$t12 = $l8 + 44; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l9 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = ($l9 === 0);
if ($t13) { break 1; }
$l9 = __mul32($l9, 36);
$t14 = $l8 + 40; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l10 = unpack('V', $__astroPHP_M, $t14)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l10;
C597::f597($l1, $l10);
$l11 = ($l9 + 4294967260) & 0xFFFFFFFF;
$l9 = $l11;
$l10 = ($l10 + 36) & 0xFFFFFFFF;
$t15 = $l11;
if ($t15) { continue 1; }
break;
}
} while (false);
$l9 = 0;
$l10 = 255;
do {
$t16 = $l1 + 296; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = (((((ord($__astroPHP_M[$t16])) + 123) & 0xFFFFFFFF) & 255) < 2);
if ($t17) { break 1; }
$t18 = $l1 + 553; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l9 = ord($__astroPHP_M[$t18]);
$t19 = $l1 + 553; $t20 = $l9 | 1; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
C451::f451(($l8 + 32) & 0xFFFFFFFF, $l1);
$t21 = $l8 + 36; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l10 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l8 + 32; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$l11 = ord($__astroPHP_M[$t22]);
$t23 = $l1 + 553; $t24 = $l9; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255);
$l9 = $l10;
$l10 = $l11;
} while (false);
$l11 = $l10;
$l12 = $l9;
do {
$t25 = $l1 + 296; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$t26 = ((ord($__astroPHP_M[$t25])) === 134);
if ($t26) { break 1; }
C149::f149($l1, 134);
} while (false);
$t27 = $l1 + 292; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l1 + 548; $t29 = unpack('V', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
C151::f151(($l8 + 48) & 0xFFFFFFFF, $l1);
$t30 = $l8 + 48; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
$l16 = unpack('P', $__astroPHP_M, $t30)[1];
$t31 = $l8 + 56; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$l17 = unpack('P', $__astroPHP_M, $t31)[1];
$t32 = $l1 + 296; $t33 = $l17; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
$t34 = $l1 + 288; $t35 = $l16; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
$l9 = 255;
$l10 = 0;
do {
$t36 = (((($l17 & 0xFFFFFFFF)) & 255) === 133);
if ($t36) { break 1; }
$t37 = $l1 + 553; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$l9 = ord($__astroPHP_M[$t37]);
$t38 = $l1 + 553; $t39 = $l9 | 1; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255);
C451::f451(($l8 + 24) & 0xFFFFFFFF, $l1);
$t40 = $l8 + 28; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l10 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l8 + 24; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$l13 = ord($__astroPHP_M[$t41]);
$t42 = $l1 + 553; $t43 = $l9; if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255);
$l9 = $l13;
$l10 = $l10;
} while (false);
$l10 = $l10;
$l13 = $l9;
do {
$t44 = $l1 + 296; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$l9 = ((unpack('P', $__astroPHP_M, $t44)[1]) & 0xFFFFFFFF);
$t45 = (($l9 & 255) === 133);
if ($t45) { break 1; }
C154::f154(($l8 + 16) & 0xFFFFFFFF, $l9);
$t46 = $l8 + 16; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = $l8 + 20; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = $l1 + 288; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
$l16 = unpack('P', $__astroPHP_M, $t48)[1];
$t49 = C155::f155(1081287, 1, unpack('V', $__astroPHP_M, $t46)[1], unpack('V', $__astroPHP_M, $t47)[1], ($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF), $l3, $l4);
C144::f144($l1, $t49);
} while (false);
$t50 = $l1 + 292; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = $l1 + 548; $t52 = unpack('V', $__astroPHP_M, $t50)[1]; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
C151::f151(($l8 + 48) & 0xFFFFFFFF, $l1);
$t53 = $l8 + 48; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$l16 = unpack('P', $__astroPHP_M, $t53)[1];
$t54 = $l8 + 56; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
$t55 = $l1 + 296; $t56 = unpack('P', $__astroPHP_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
__st64($__astroPHP_M, $t55, $t56);
$t57 = $l1 + 288; $t58 = $l16; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
__st64($__astroPHP_M, $t57, $t58);
do {
$t59 = ($l7 === 0);
if ($t59) { break 1; }
$t60 = $l1 + 548; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = C719::f719($l2, unpack('V', $__astroPHP_M, $t60)[1]);
$l7 = $t61;
do {
$t62 = $l1 + 328; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l9 = unpack('V', $__astroPHP_M, $t62)[1];
$t63 = $l1 + 320; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$t64 = ($l9 !== (unpack('V', $__astroPHP_M, $t63)[1]));
if ($t64) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t65 = $l1 + 324; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = (((unpack('V', $__astroPHP_M, $t65)[1]) + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t67 = $l7; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l1 + 328; $t69 = ($l9 + 1) & 0xFFFFFFFF; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
} while (false);
C152::f152(($l8 + 8) & 0xFFFFFFFF, $l1, 6);
$t70 = $l1 + 548; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l7 = unpack('V', $__astroPHP_M, $t70)[1];
$t71 = $l8 + 12; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l4 = unpack('V', $__astroPHP_M, $t71)[1];
$t72 = $l8 + 8; if ($t72 < 0 || $t72 + 1 > $__astroPHP_N) __oob($t72);
$l3 = ord($__astroPHP_M[$t72]);
do {
do {
$t73 = $l1 + 544; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l14 = unpack('V', $__astroPHP_M, $t73)[1];
$t74 = $l14 + 8; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l9 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = $l9 + 16; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l15 = unpack('V', $__astroPHP_M, $t75)[1];
$t76 = ($l15 >= 48);
if ($t76) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l15 = (($l15 + 4294967248) & 0xFFFFFFFF) & 4294967292;
$t77 = $l9; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$t78 = ($l15 < (unpack('V', $__astroPHP_M, $t77)[1]));
if ($t78) { break 1; }
$t79 = $l9 + 16; $t80 = $l15; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$l1 = $l15;
} while (false);
$l9 = $l1;
$l1 = $l9;
do {
$t81 = $l9;
if ($t81) { break 1; }
$t82 = C1786::f1786($l14, 4, 48);
$l1 = $t82;
} while (false);
do {
$l1 = $l1;
$t83 = ($l1 === 0);
if ($t83) { break 1; }
$t84 = $l1 + 40; $t85 = 4294967295; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
__st64($__astroPHP_M, $t84, $t85);
$t86 = $l1 + 32; $t87 = $l3; if ($t86 < 0 || $t86 + 1 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255);
$t88 = $l1 + 28; $t89 = $l10; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l1 + 24; $t91 = $l13; if ($t90 < 0 || $t90 + 1 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255);
$t92 = $l1 + 20; $t93 = $l12; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l1 + 16; $t95 = $l11; if ($t94 < 0 || $t94 + 1 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255);
$t96 = $l1 + 12; $t97 = $l6; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l1 + 8; $t99 = $l5; if ($t98 < 0 || $t98 + 1 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255);
$t100 = $l1 + 4; $t101 = $l7; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l1; $t103 = $l2; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l1 + 36; $t105 = $l4; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255); $__astroPHP_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroPHP_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroPHP_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l0 + 4; $t107 = $l1; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l0; $t109 = 9; if ($t108 < 0 || $t108 + 1 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255);
$__astroPHP_G0 = ($l8 + 64) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
