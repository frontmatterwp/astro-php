<?php
namespace AstroPHP\Internal\Generated;
final class C910 {
public static function f910($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
C919::f919(($l4 + 16) & 0xFFFFFFFF, $l1);
$t0 = $l4 + 20; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l4 + 28; $t2 = $l5; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l4 + 16; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l6 = ord($__astroPHP_M[$t3]);
$t4 = $l4 + 24; $t5 = $l6; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
$l7 = 0;
do {
$t6 = $l1 + 552; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = ((ord($__astroPHP_M[$t6])) !== 1);
if ($t7) { break 1; }
$t8 = C629::f629($l1);
$l7 = $t8;
} while (false);
$l8 = $l7;
C458::f458(($l4 + 32) & 0xFFFFFFFF, $l1);
do {
do {
$t9 = $l1 + 296; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l9 = ((unpack('P', $__astroPHP_M, $t9)[1]) & 0xFFFFFFFF);
$t10 = (($l9 & 255) !== 141);
if ($t10) { break 1; }
$t11 = $l1 + 288; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l1 + 548; $t13 = __shru64((unpack('P', $__astroPHP_M, $t11)[1]), 32); if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
C151::f151(($l4 + 48) & 0xFFFFFFFF, $l1);
$t14 = $l4 + 48; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$l14 = unpack('P', $__astroPHP_M, $t14)[1];
$t15 = $l4 + 56; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l1 + 296; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l1 + 288; $t19 = $l14; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$l7 = 1;
break 2;
} while (false);
$t20 = C907::f907(($l4 + 24) & 0xFFFFFFFF);
$l7 = $t20;
} while (false);
$l7 = $l7;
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
$l10 = $l6 & 255;
$t21 = $l10;
if ($t21) { break 1; }
$t22 = $l5 + 12; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = ((unpack('V', $__astroPHP_M, $t22)[1]) !== 5);
if ($t23) { break 1; }
$t24 = $l5 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l11 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l11; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = (($l11 + 4) & 0xFFFFFFFF); if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$t27 = ((((unpack('V', $__astroPHP_M, $t25)[1]) ^ 1819898995) | ((ord($__astroPHP_M[$t26])) ^ 101)) === 0);
if ($t27) { break 2; }
} while (false);
C1615::f1615(($l4 + 8) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
$t28 = $l4 + 8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l4 + 12; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = C905::f905(unpack('V', $__astroPHP_M, $t28)[1], unpack('V', $__astroPHP_M, $t29)[1]);
$l11 = $t30;
do {
do {
$t31 = ($l10 === 0);
if ($t31) { break 1; }
$l10 = 1;
break 2;
} while (false);
$l10 = 1;
$t32 = $l5 + 12; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = ((unpack('V', $__astroPHP_M, $t32)[1]) !== 4);
if ($t33) { break 1; }
$t34 = $l5 + 8; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = (unpack('V', $__astroPHP_M, $t34)[1]); if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l10 = (int)(((unpack('V', $__astroPHP_M, $t35)[1]) !== 1752457581));
} while (false);
$t36 = $l1 + 221; if ($t36 < 0 || $t36 + 1 > $__astroPHP_N) __oob($t36);
$l12 = ord($__astroPHP_M[$t36]);
$t37 = $l10;
if ($t37) { break 5; }
$t38 = ($l7 === 0);
if ($t38) { break 2; }
break 5;
} while (false);
$l11 = 1;
do {
$t39 = $l5 + 12; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = ((unpack('V', $__astroPHP_M, $t39)[1]) !== 4);
if ($t40) { break 1; }
$t41 = $l5 + 8; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = (unpack('V', $__astroPHP_M, $t41)[1]); if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l11 = (int)(((unpack('V', $__astroPHP_M, $t42)[1]) !== 1752457581));
} while (false);
$t43 = $l1 + 221; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$l10 = ord($__astroPHP_M[$t43]);
$t44 = $l11;
if ($t44) { break 3; }
$t45 = ($l7 === 0);
if ($t45) { break 2; }
break 3;
} while (false);
$t46 = $l1 + 221; $t47 = 1; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255);
break 3;
} while (false);
$t48 = $l1 + 221; $t49 = 1; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255);
} while (false);
$l10 = $l10;
$l12 = 1;
$t50 = (($l9 & 255) === 141);
if ($t50) { break 2; }
break 3;
} while (false);
$l10 = $l12;
$l12 = $l11;
$t51 = ((int)((($l9 & 255) !== 141))) & $l11;
if ($t51) { break 2; }
} while (false);
$l9 = $l12;
$l11 = $l10;
do {
$t52 = $l3;
if ($t52) { break 1; }
$t53 = $l7;
if ($t53) { break 3; }
} while (false);
C452::f452($l1, 130);
break 3;
} while (false);
$l9 = $l12;
$l11 = $l10;
do {
$t54 = $l1 + 296; if ($t54 < 0 || $t54 + 1 > $__astroPHP_N) __oob($t54);
$t55 = ((ord($__astroPHP_M[$t54])) === 130);
if ($t55) { break 1; }
C149::f149($l1, 130);
} while (false);
$t56 = $l1 + 292; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = $l1 + 548; $t58 = unpack('V', $__astroPHP_M, $t56)[1]; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$l11 = $l11;
$l10 = $l9;
break 3;
} while (false);
do {
$t59 = $l1 + 296; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$t60 = ((ord($__astroPHP_M[$t59])) === 130);
if ($t60) { break 1; }
C149::f149($l1, 130);
} while (false);
$t61 = $l1 + 292; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = $l1 + 548; $t63 = unpack('V', $__astroPHP_M, $t61)[1]; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
C151::f151(($l4 + 48) & 0xFFFFFFFF, $l1);
$t64 = $l4 + 48; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
$l14 = unpack('P', $__astroPHP_M, $t64)[1];
$t65 = $l4 + 56; if ($t65 < 0 || $t65 + 8 > $__astroPHP_N) __oob($t65);
$t66 = $l1 + 296; $t67 = unpack('P', $__astroPHP_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
__st64($__astroPHP_M, $t66, $t67);
$t68 = $l1 + 288; $t69 = $l14; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
__st64($__astroPHP_M, $t68, $t69);
} while (false);
$l11 = $l11;
$l10 = $l9;
} while (false);
$l9 = $l10;
$l12 = $l11;
$t70 = $l1 + 548; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l3 = unpack('V', $__astroPHP_M, $t70)[1];
$t71 = $l1 + 544; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l11 = unpack('V', $__astroPHP_M, $t71)[1];
$t72 = $l4 + 40; if ($t72 < 0 || $t72 + 8 > $__astroPHP_N) __oob($t72);
$t73 = $l4 + 56; $t74 = unpack('P', $__astroPHP_M, $t72)[1]; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
__st64($__astroPHP_M, $t73, $t74);
$t75 = $l4 + 32; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
$t76 = $l4 + 48; $t77 = unpack('P', $__astroPHP_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
__st64($__astroPHP_M, $t76, $t77);
do {
do {
$t78 = $l11 + 8; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$l10 = unpack('V', $__astroPHP_M, $t78)[1];
$t79 = $l10 + 16; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l13 = unpack('V', $__astroPHP_M, $t79)[1];
$t80 = ($l13 >= 40);
if ($t80) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l13 = (($l13 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t81 = $l10; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$t82 = ($l13 < (unpack('V', $__astroPHP_M, $t81)[1]));
if ($t82) { break 1; }
$t83 = $l10 + 16; $t84 = $l13; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$l1 = $l13;
} while (false);
$l10 = $l1;
$l1 = $l10;
do {
$t85 = $l10;
if ($t85) { break 1; }
$t86 = C1786::f1786($l11, 4, 40);
$l1 = $t86;
} while (false);
do {
$l1 = $l1;
$t87 = ($l1 === 0);
if ($t87) { break 1; }
$t88 = $l1 + 4; $t89 = $l3; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l1; $t91 = $l2; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l1 + 12; $t93 = $l5; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l1 + 8; $t95 = $l6; if ($t94 < 0 || $t94 + 1 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255);
$t96 = $l1 + 16; $t97 = $l8; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l1 + 36; $t99 = 4294967295; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l4 + 48; if ($t100 < 0 || $t100 + 8 > $__astroPHP_N) __oob($t100);
$t101 = $l1 + 20; $t102 = unpack('P', $__astroPHP_M, $t100)[1]; if ($t101 < 0 || $t101 + 8 > $__astroPHP_N) __oob($t101);
__st64($__astroPHP_M, $t101, $t102);
$t103 = $l4 + 56; if ($t103 < 0 || $t103 + 8 > $__astroPHP_N) __oob($t103);
$t104 = $l1 + 28; $t105 = unpack('P', $__astroPHP_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
__st64($__astroPHP_M, $t104, $t105);
$t106 = $l0 + 6; $t107 = $l12; if ($t106 < 0 || $t106 + 1 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255);
$t108 = $l0 + 5; $t109 = $l9; if ($t108 < 0 || $t108 + 1 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255);
$t110 = $l0 + 4; $t111 = $l7; if ($t110 < 0 || $t110 + 1 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255);
$t112 = $l0; $t113 = $l1; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 64) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
