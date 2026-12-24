<?php
namespace AstroPHP\Internal\Generated;
final class C680 {
public static function f680($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 112) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = C693::f693($l0);
$l3 = $t0;
do {
$t1 = $l0 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$t2 = (((((((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t2) { break 1; }
$t3 = $l0 + 298; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = (((ord($__astroPHP_M[$t3])) & 1) === 0);
if ($t4) { break 1; }
$t5 = $l0 + 288; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l10 = unpack('P', $__astroPHP_M, $t5)[1];
C150::f150($l0, ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF));
} while (false);
$t6 = $l0 + 292; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l0 + 548; $t8 = unpack('V', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
C151::f151($l2, $l0);
$t9 = $l2; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l10 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = $l2 + 8; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l11 = unpack('P', $__astroPHP_M, $t10)[1];
$t11 = $l0 + 296; $t12 = $l11; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$t13 = $l0 + 288; $t14 = $l10; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
do {
do {
$t15 = (((($l11 & 0xFFFFFFFF)) & 255) !== 50);
if ($t15) { break 1; }
do {
$t16 = $l0 + 298; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = ((ord($__astroPHP_M[$t16])) !== 1);
if ($t17) { break 1; }
C150::f150($l0, ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF));
} while (false);
$t18 = $l0 + 292; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l0 + 548; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
C151::f151($l2, $l0);
$t21 = $l2; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$l10 = unpack('P', $__astroPHP_M, $t21)[1];
$t22 = $l2 + 8; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l0 + 296; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l0 + 288; $t26 = $l10; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
C691::f691($l2, $l0);
break 2;
} while (false);
$t27 = $l2; $t28 = 255; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255);
} while (false);
do {
$t29 = $l0 + 296; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$t30 = ((ord($__astroPHP_M[$t29])) === 40);
if ($t30) { break 1; }
C149::f149($l0, 40);
} while (false);
do {
$t31 = $l0 + 298; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$t32 = ((ord($__astroPHP_M[$t31])) !== 1);
if ($t32) { break 1; }
$t33 = $l0 + 288; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$l10 = unpack('P', $__astroPHP_M, $t33)[1];
C150::f150($l0, ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF));
} while (false);
$t34 = $l0 + 292; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l0 + 548; $t36 = unpack('V', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
C151::f151(($l2 + 80) & 0xFFFFFFFF, $l0);
$t37 = $l2 + 80; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$l10 = unpack('P', $__astroPHP_M, $t37)[1];
$t38 = $l2 + 88; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$t39 = $l0 + 296; $t40 = unpack('P', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$t41 = $l0 + 288; $t42 = $l10; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
C235::f235(($l2 + 48) & 0xFFFFFFFF, $l0);
C669::f669(($l2 + 80) & 0xFFFFFFFF, $l0);
C480::f480($l0);
$t43 = $l0 + 544; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l4 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = $l0 + 548; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l5 = unpack('V', $__astroPHP_M, $t44)[1];
$l6 = 0;
do {
do {
$t45 = $l2 + 108; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$t46 = ((ord($__astroPHP_M[$t45])) === 2);
if ($t46) { break 1; }
do {
do {
$t47 = $l4 + 8; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l7 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l7 + 16; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l8 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = ($l8 >= 32);
if ($t49) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l6 = 0;
$l8 = (($l8 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t50 = $l7; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = ($l8 < (unpack('V', $__astroPHP_M, $t50)[1]));
if ($t51) { break 1; }
$t52 = $l7 + 16; $t53 = $l8; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$l6 = $l8;
} while (false);
$l7 = $l6;
$l6 = $l7;
do {
$t54 = $l7;
if ($t54) { break 1; }
$t55 = C1786::f1786($l4, 4, 32);
$l6 = $t55;
} while (false);
$l6 = $l6;
$t56 = ($l6 === 0);
if ($t56) { break 2; }
$t57 = $l2 + 104; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
$t58 = $l6 + 24; $t59 = unpack('P', $__astroPHP_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
__st64($__astroPHP_M, $t58, $t59);
$t60 = $l2 + 96; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
$t61 = $l6 + 16; $t62 = unpack('P', $__astroPHP_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
__st64($__astroPHP_M, $t61, $t62);
$t63 = $l2 + 88; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
$t64 = $l6 + 8; $t65 = unpack('P', $__astroPHP_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
__st64($__astroPHP_M, $t64, $t65);
$t66 = $l2 + 80; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
$t67 = $l6; $t68 = unpack('P', $__astroPHP_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
__st64($__astroPHP_M, $t67, $t68);
$l6 = $l6;
} while (false);
$l8 = $l6;
do {
do {
$t69 = $l4 + 8; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l7 = unpack('V', $__astroPHP_M, $t69)[1];
$t70 = $l7 + 16; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l9 = unpack('V', $__astroPHP_M, $t70)[1];
$t71 = ($l9 >= 88);
if ($t71) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l6 = 0;
$l9 = (($l9 + 4294967208) & 0xFFFFFFFF) & 4294967292;
$t72 = $l7; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = ($l9 < (unpack('V', $__astroPHP_M, $t72)[1]));
if ($t73) { break 1; }
$t74 = $l7 + 16; $t75 = $l9; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$l6 = $l9;
} while (false);
$l7 = $l6;
$l6 = $l7;
do {
$t76 = $l7;
if ($t76) { break 1; }
$t77 = C1786::f1786($l4, 4, 88);
$l6 = $t77;
} while (false);
$l6 = $l6;
$t78 = ($l6 === 0);
if ($t78) { break 1; }
$t79 = $l6 + 4; $t80 = $l5; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l6; $t82 = $l1; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255); $__astroPHP_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroPHP_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroPHP_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l2; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
$t84 = $l6 + 8; $t85 = unpack('P', $__astroPHP_M, $t83)[1]; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
__st64($__astroPHP_M, $t84, $t85);
$t86 = $l2 + 8; if ($t86 < 0 || $t86 + 8 > $__astroPHP_N) __oob($t86);
$t87 = $l6 + 16; $t88 = unpack('P', $__astroPHP_M, $t86)[1]; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
__st64($__astroPHP_M, $t87, $t88);
$t89 = $l2 + 16; if ($t89 < 0 || $t89 + 8 > $__astroPHP_N) __oob($t89);
$t90 = $l6 + 24; $t91 = unpack('P', $__astroPHP_M, $t89)[1]; if ($t90 < 0 || $t90 + 8 > $__astroPHP_N) __oob($t90);
__st64($__astroPHP_M, $t90, $t91);
$t92 = $l2 + 24; if ($t92 < 0 || $t92 + 8 > $__astroPHP_N) __oob($t92);
$t93 = $l6 + 32; $t94 = unpack('P', $__astroPHP_M, $t92)[1]; if ($t93 < 0 || $t93 + 8 > $__astroPHP_N) __oob($t93);
__st64($__astroPHP_M, $t93, $t94);
$t95 = $l2 + 32; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$t96 = $l6 + 40; $t97 = unpack('V', $__astroPHP_M, $t95)[1]; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l2 + 48; if ($t98 < 0 || $t98 + 8 > $__astroPHP_N) __oob($t98);
$t99 = $l6 + 44; $t100 = unpack('P', $__astroPHP_M, $t98)[1]; if ($t99 < 0 || $t99 + 8 > $__astroPHP_N) __oob($t99);
__st64($__astroPHP_M, $t99, $t100);
$t101 = $l2 + 56; if ($t101 < 0 || $t101 + 8 > $__astroPHP_N) __oob($t101);
$t102 = $l6 + 52; $t103 = unpack('P', $__astroPHP_M, $t101)[1]; if ($t102 < 0 || $t102 + 8 > $__astroPHP_N) __oob($t102);
__st64($__astroPHP_M, $t102, $t103);
$t104 = $l2 + 64; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
$t105 = $l6 + 60; $t106 = unpack('P', $__astroPHP_M, $t104)[1]; if ($t105 < 0 || $t105 + 8 > $__astroPHP_N) __oob($t105);
__st64($__astroPHP_M, $t105, $t106);
$t107 = $l2 + 72; if ($t107 < 0 || $t107 + 8 > $__astroPHP_N) __oob($t107);
$t108 = $l6 + 68; $t109 = unpack('P', $__astroPHP_M, $t107)[1]; if ($t108 < 0 || $t108 + 8 > $__astroPHP_N) __oob($t108);
__st64($__astroPHP_M, $t108, $t109);
$t110 = $l6 + 84; $t111 = $l3; if ($t110 < 0 || $t110 + 1 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255);
$t112 = $l6 + 80; $t113 = 4294967295; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l6 + 76; $t115 = $l8; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255); $__astroPHP_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroPHP_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroPHP_M[$t114 + 3] = chr(($t115 >> 24) & 255);
do {
$t116 = $l0 + 553; if ($t116 < 0 || $t116 + 1 > $__astroPHP_N) __oob($t116);
$t117 = (__s32((__s8_32(ord($__astroPHP_M[$t116])))) > __s32(4294967295));
if ($t117) { break 1; }
C444::f444(($l0 + 360) & 0xFFFFFFFF, $l6);
} while (false);
$__astroPHP_G0 = ($l2 + 112) & 0xFFFFFFFF;
$s0 = $l6;
return $s0;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
