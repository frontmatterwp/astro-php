<?php
namespace AstroPHP\Internal\Generated;
final class C785 {
public static function f785($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
C515::f515(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
do {
$t1 = $l1 + 544; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l4 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l5 + 16; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l6 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l6 >= 24);
if ($t4) { break 1; }
$l7 = 0;
break 2;
} while (false);
$l7 = 0;
$l6 = (($l6 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t5 = $l5; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = ($l6 < (unpack('V', $__astroPHP_M, $t5)[1]));
if ($t6) { break 1; }
$t7 = $l5 + 16; $t8 = $l6; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l7 = $l6;
} while (false);
$t9 = $l2 + 12; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l6 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l2 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l8 = unpack('V', $__astroPHP_M, $t10)[1];
$l5 = $l7;
$l7 = $l5;
do {
$t11 = $l5;
if ($t11) { break 1; }
$t12 = C1786::f1786($l4, 4, 24);
$l7 = $t12;
} while (false);
do {
$l7 = $l7;
$t13 = ($l7 === 0);
if ($t13) { break 1; }
$t14 = $l7 + 4; $t15 = $l6; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l7; $t17 = $l8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l7 + 20; $t19 = 4294967295; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$l5 = ($l2 + 16) & 0xFFFFFFFF;
$t20 = $l5 + 8; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l7 + 16; $t22 = unpack('V', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l5; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l7 + 8; $t25 = unpack('P', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
do {
do {
$t26 = $l1 + 296; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$l9 = (((unpack('P', $__astroPHP_M, $t26)[1]) & 0xFFFFFFFF)) & 255;
$t27 = ($l9 === 101);
if ($t27) { break 1; }
$l7 = $l7;
break 2;
} while (false);
$t28 = $l1 + 288; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$t29 = $l1 + 548; $t30 = __shru64((unpack('P', $__astroPHP_M, $t28)[1]), 32); if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
$t31 = $l2 + 32; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$l11 = unpack('P', $__astroPHP_M, $t31)[1];
$t32 = $l2 + 40; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$t33 = $l1 + 296; $t34 = unpack('P', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
__st64($__astroPHP_M, $t33, $t34);
$t35 = $l1 + 288; $t36 = $l11; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
C515::f515(($l2 + 32) & 0xFFFFFFFF, $l1);
$t37 = $l1 + 548; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l8 = unpack('V', $__astroPHP_M, $t37)[1];
do {
do {
$t38 = $l1 + 544; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l10 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = $l10 + 8; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l6 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l6 + 16; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l4 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = ($l4 >= 44);
if ($t41) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l5 = 0;
$l4 = (($l4 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t42 = $l6; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = ($l4 < (unpack('V', $__astroPHP_M, $t42)[1]));
if ($t43) { break 1; }
$t44 = $l6 + 16; $t45 = $l4; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$l5 = $l4;
} while (false);
$l6 = $l5;
$l5 = $l6;
do {
$t46 = $l6;
if ($t46) { break 1; }
$t47 = C1786::f1786($l10, 4, 44);
$l5 = $t47;
} while (false);
$l6 = $l5;
$t48 = ($l6 === 0);
if ($t48) { break 2; }
$t49 = $l6 + 4; $t50 = $l8; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l6; $t52 = $l3; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l6 + 12; $t54 = $l7; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l6 + 8; $t56 = 0; if ($t55 < 0 || $t55 + 1 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255);
$t57 = $l6 + 40; $t58 = 4294967295; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l2 + 32; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
$t60 = $l6 + 16; $t61 = unpack('P', $__astroPHP_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
__st64($__astroPHP_M, $t60, $t61);
$t62 = $l2 + 40; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
$t63 = $l6 + 24; $t64 = unpack('P', $__astroPHP_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
__st64($__astroPHP_M, $t63, $t64);
$t65 = $l2 + 48; if ($t65 < 0 || $t65 + 8 > $__astroPHP_N) __oob($t65);
$t66 = $l6 + 32; $t67 = unpack('P', $__astroPHP_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
__st64($__astroPHP_M, $t66, $t67);
do {
$t68 = $l1 + 296; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
$t69 = (((((unpack('P', $__astroPHP_M, $t68)[1]) & 0xFFFFFFFF)) & 255) === 101);
if ($t69) { break 1; }
$l7 = $l6;
break 2;
} while (false);
$t70 = $l1 + 288; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
$l5 = ((__shru64((unpack('P', $__astroPHP_M, $t70)[1]), 32)) & 0xFFFFFFFF);
$l6 = $l6;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
$t71 = $l1 + 548; $t72 = $l5; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
$t73 = $l2 + 32; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
$l11 = unpack('P', $__astroPHP_M, $t73)[1];
$t74 = $l2 + 40; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
$t75 = $l1 + 296; $t76 = unpack('P', $__astroPHP_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
__st64($__astroPHP_M, $t75, $t76);
$t77 = $l1 + 288; $t78 = $l11; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
__st64($__astroPHP_M, $t77, $t78);
C515::f515(($l2 + 32) & 0xFFFFFFFF, $l1);
$t79 = $l1 + 548; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l8 = unpack('V', $__astroPHP_M, $t79)[1];
do {
do {
$t80 = $l1 + 544; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l10 = unpack('V', $__astroPHP_M, $t80)[1];
$t81 = $l10 + 8; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l5 = unpack('V', $__astroPHP_M, $t81)[1];
$t82 = $l5 + 16; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l4 = unpack('V', $__astroPHP_M, $t82)[1];
$t83 = ($l4 >= 44);
if ($t83) { break 1; }
$l7 = 0;
break 2;
} while (false);
$l7 = 0;
$l4 = (($l4 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t84 = $l5; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$t85 = ($l4 < (unpack('V', $__astroPHP_M, $t84)[1]));
if ($t85) { break 1; }
$t86 = $l5 + 16; $t87 = $l4; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255); $__astroPHP_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroPHP_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroPHP_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$l7 = $l4;
} while (false);
$l5 = $l7;
$l7 = $l5;
do {
$t88 = $l5;
if ($t88) { break 1; }
$t89 = C1786::f1786($l10, 4, 44);
$l7 = $t89;
} while (false);
$l7 = $l7;
$t90 = ($l7 === 0);
if ($t90) { break 3; }
$t91 = $l7 + 4; $t92 = $l8; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l7; $t94 = $l3; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l7 + 12; $t96 = $l6; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l7 + 8; $t98 = 1; if ($t97 < 0 || $t97 + 1 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255);
$t99 = $l7 + 40; $t100 = 4294967295; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l2 + 32; if ($t101 < 0 || $t101 + 8 > $__astroPHP_N) __oob($t101);
$t102 = $l7 + 16; $t103 = unpack('P', $__astroPHP_M, $t101)[1]; if ($t102 < 0 || $t102 + 8 > $__astroPHP_N) __oob($t102);
__st64($__astroPHP_M, $t102, $t103);
$t104 = $l2 + 40; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
$t105 = $l7 + 24; $t106 = unpack('P', $__astroPHP_M, $t104)[1]; if ($t105 < 0 || $t105 + 8 > $__astroPHP_N) __oob($t105);
__st64($__astroPHP_M, $t105, $t106);
$t107 = $l2 + 48; if ($t107 < 0 || $t107 + 8 > $__astroPHP_N) __oob($t107);
$t108 = $l7 + 32; $t109 = unpack('P', $__astroPHP_M, $t107)[1]; if ($t108 < 0 || $t108 + 8 > $__astroPHP_N) __oob($t108);
__st64($__astroPHP_M, $t108, $t109);
$t110 = $l1 + 292; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$l5 = unpack('V', $__astroPHP_M, $t110)[1];
$l6 = $l7;
$l7 = $l7;
$t111 = $l1 + 296; if ($t111 < 0 || $t111 + 1 > $__astroPHP_N) __oob($t111);
$t112 = ((ord($__astroPHP_M[$t111])) === 101);
if ($t112) { continue 1; }
break;
}
} while (false);
$t113 = $l0 + 4; $t114 = $l7; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255); $__astroPHP_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroPHP_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroPHP_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l0; $t116 = (int)(($l9 === 101)); if ($t115 < 0 || $t115 + 1 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255);
$__astroPHP_G0 = ($l2 + 64) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
