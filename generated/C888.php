<?php
namespace AstroPHP\Internal\Generated;
final class C888 {
public static function f888($l0, $l1, $l2) {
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
$l14 = 0;
$l15 = 0;
$l3 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
do {
do {
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) !== 4);
if ($t1) { break 1; }
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = (unpack('V', $__astroPHP_M, $t2)[1]); if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ((unpack('V', $__astroPHP_M, $t3)[1]) === 1936287860);
if ($t4) { break 2; }
} while (false);
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l5 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l0 + 544; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l6 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l2 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l7 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l2 + 12; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l8 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = C249::f249($l7, $l8);
$l9 = $t10;
do {
do {
$t11 = $l6 + 8; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l10 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l10 + 16; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l11 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = ($l11 >= 28);
if ($t13) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l2 = 0;
$l11 = (($l11 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t14 = $l10; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ($l11 < (unpack('V', $__astroPHP_M, $t14)[1]));
if ($t15) { break 1; }
$t16 = $l10 + 16; $t17 = $l11; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$l2 = $l11;
} while (false);
$l10 = $l2;
$l2 = $l10;
do {
$t18 = $l10;
if ($t18) { break 1; }
$t19 = C1786::f1786($l6, 4, 28);
$l2 = $t19;
} while (false);
$l2 = $l2;
$t20 = ($l2 === 0);
if ($t20) { break 3; }
$t21 = $l2 + 20; $t22 = 4294967295; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l2 + 16; $t24 = $l9; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l2 + 12; $t26 = $l8; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l2 + 8; $t28 = $l7; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l2 + 4; $t30 = $l4; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l2; $t32 = $l5; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$l2 = $l2;
$l6 = 0;
break 2;
} while (false);
$t33 = $l2 + 4; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l10 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = $l2; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l4 = unpack('V', $__astroPHP_M, $t34)[1];
do {
do {
$t35 = $l0 + 544; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l7 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = $l7 + 8; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l6 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l6 + 16; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l5 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = ($l5 >= 12);
if ($t38) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l2 = 0;
$l5 = (($l5 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t39 = $l6; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = ($l5 < (unpack('V', $__astroPHP_M, $t39)[1]));
if ($t40) { break 1; }
$t41 = $l6 + 16; $t42 = $l5; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$l2 = $l5;
} while (false);
$l6 = $l2;
$l2 = $l6;
do {
$t43 = $l6;
if ($t43) { break 1; }
$t44 = C1786::f1786($l7, 4, 12);
$l2 = $t44;
} while (false);
$l2 = $l2;
$t45 = ($l2 === 0);
if ($t45) { break 2; }
$t46 = $l2 + 8; $t47 = 4294967295; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l2 + 4; $t49 = $l10; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l2; $t51 = $l4; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$l2 = $l2;
$l6 = 2;
} while (false);
$l6 = $l6;
$l2 = $l2;
do {
do {
do {
$t52 = $l0 + 296; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
$t53 = (((((unpack('P', $__astroPHP_M, $t52)[1]) & 0xFFFFFFFF)) & 255) === 101);
if ($t53) { break 1; }
$l4 = 0;
$l2 = $l2;
$l6 = $l6;
break 2;
} while (false);
$t54 = $l0 + 288; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
$l4 = ((__shru64((unpack('P', $__astroPHP_M, $t54)[1]), 32)) & 0xFFFFFFFF);
$l5 = $l6;
$l7 = $l2;
$l8 = 0;
$l9 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = $l9;
$l12 = $l12;
$l6 = $l8;
$l13 = $l14;
$l10 = $l7;
$l5 = $l5;
$t55 = $l0 + 548; $t56 = $l4; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
C151::f151(($l3 + 16) & 0xFFFFFFFF, $l0);
$t57 = $l3 + 16; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
$l14 = unpack('P', $__astroPHP_M, $t57)[1];
$t58 = $l3 + 24; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
$t59 = $l0 + 296; $t60 = unpack('P', $__astroPHP_M, $t58)[1]; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
__st64($__astroPHP_M, $t59, $t60);
$t61 = $l0 + 288; $t62 = $l14; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
__st64($__astroPHP_M, $t61, $t62);
do {
$t63 = $l0 + 312; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$t64 = ((unpack('V', $__astroPHP_M, $t63)[1]) === 0);
if ($t64) { break 1; }
$l15 = $l12;
$l2 = $l6;
$l13 = $l13;
$l10 = $l10;
$l6 = $l5;
break 3;
} while (false);
do {
do {
$t65 = $l6;
if ($t65) { break 1; }
$l2 = $l10;
$l6 = $l5;
break 2;
} while (false);
do {
do {
$t66 = $l0 + 544; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l8 = unpack('V', $__astroPHP_M, $t66)[1];
$t67 = $l8 + 8; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l4 = unpack('V', $__astroPHP_M, $t67)[1];
$t68 = $l4 + 16; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l7 = unpack('V', $__astroPHP_M, $t68)[1];
$t69 = ($l7 >= 40);
if ($t69) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l2 = 0;
$l7 = (($l7 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t70 = $l4; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = ($l7 < (unpack('V', $__astroPHP_M, $t70)[1]));
if ($t71) { break 1; }
$t72 = $l4 + 16; $t73 = $l7; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$l2 = $l7;
} while (false);
$l4 = $l2;
$l2 = $l4;
do {
$t74 = $l4;
if ($t74) { break 1; }
$t75 = C1786::f1786($l8, 4, 40);
$l2 = $t75;
} while (false);
$l2 = $l2;
$t76 = ($l2 === 0);
if ($t76) { break 6; }
$t77 = $l2 + 36; $t78 = 4294967295; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l2 + 28; $t80 = $l12; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
__st64($__astroPHP_M, $t79, $t80);
$t81 = $l2 + 24; $t82 = $l6; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255); $__astroPHP_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroPHP_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroPHP_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l2 + 16; $t84 = $l13; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
__st64($__astroPHP_M, $t83, $t84);
$t85 = $l2 + 12; $t86 = $l10; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l2 + 8; $t88 = $l5; if ($t87 < 0 || $t87 + 1 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255);
$t89 = $l2 + 4; $t90 = $l9; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l2; $t92 = $l1; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$l2 = $l2;
$l6 = 1;
} while (false);
$l6 = $l6;
$l10 = $l2;
C886::f886(($l3 + 16) & 0xFFFFFFFF, $l0);
$t93 = $l3 + 24; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$l2 = unpack('V', $__astroPHP_M, $t93)[1];
do {
do {
do {
do {
$t94 = $l3 + 28; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l4 = unpack('V', $__astroPHP_M, $t94)[1];
$t95 = ($l4 > 7);
if ($t95) { break 1; }
$t96 = ($l4 === 0);
if ($t96) { break 4; }
$t97 = $l2; if ($t97 < 0 || $t97 + 1 > $__astroPHP_N) __oob($t97);
$t98 = ((ord($__astroPHP_M[$t97])) !== 45);
if ($t98) { break 2; }
$l4 = 1;
break 3;
} while (false);
C1908::f1908(($l3 + 8) & 0xFFFFFFFF, 45, $l2, $l4);
$t99 = $l3 + 8; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l5 = unpack('V', $__astroPHP_M, $t99)[1];
$l4 = $l5;
$t100 = ($l5 !== 1);
if ($t100) { break 3; }
break 2;
} while (false);
$t101 = ($l4 === 1);
if ($t101) { break 2; }
do {
$t102 = $l2 + 1; if ($t102 < 0 || $t102 + 1 > $__astroPHP_N) __oob($t102);
$t103 = ((ord($__astroPHP_M[$t102])) !== 45);
if ($t103) { break 1; }
$l4 = 1;
break 2;
} while (false);
$t104 = ($l4 === 2);
if ($t104) { break 2; }
do {
$t105 = $l2 + 2; if ($t105 < 0 || $t105 + 1 > $__astroPHP_N) __oob($t105);
$t106 = ((ord($__astroPHP_M[$t105])) !== 45);
if ($t106) { break 1; }
$l4 = 1;
break 2;
} while (false);
$t107 = ($l4 === 3);
if ($t107) { break 2; }
do {
$t108 = $l2 + 3; if ($t108 < 0 || $t108 + 1 > $__astroPHP_N) __oob($t108);
$t109 = ((ord($__astroPHP_M[$t108])) !== 45);
if ($t109) { break 1; }
$l4 = 1;
break 2;
} while (false);
$t110 = ($l4 === 4);
if ($t110) { break 2; }
do {
$t111 = $l2 + 4; if ($t111 < 0 || $t111 + 1 > $__astroPHP_N) __oob($t111);
$t112 = ((ord($__astroPHP_M[$t111])) !== 45);
if ($t112) { break 1; }
$l4 = 1;
break 2;
} while (false);
$t113 = ($l4 === 5);
if ($t113) { break 2; }
do {
$t114 = $l2 + 5; if ($t114 < 0 || $t114 + 1 > $__astroPHP_N) __oob($t114);
$t115 = ((ord($__astroPHP_M[$t114])) !== 45);
if ($t115) { break 1; }
$l4 = 1;
break 2;
} while (false);
$t116 = ($l4 === 6);
if ($t116) { break 2; }
$l4 = 1;
$t117 = $l2 + 6; if ($t117 < 0 || $t117 + 1 > $__astroPHP_N) __oob($t117);
$t118 = ((ord($__astroPHP_M[$t117])) !== 45);
if ($t118) { break 2; }
} while (false);
$t119 = ($l4 !== 1);
if ($t119) { break 1; }
$t120 = $l3 + 16; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$t121 = $l3 + 20; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$t122 = C891::f891(unpack('V', $__astroPHP_M, $t120)[1], unpack('V', $__astroPHP_M, $t121)[1]);
$t123 = C147::f147($l0, $t122);
$l0 = $t123;
break 5;
} while (false);
$t124 = $l0 + 292; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$l4 = unpack('V', $__astroPHP_M, $t124)[1];
$l5 = $l6;
$l7 = $l10;
$t125 = $l3 + 16; if ($t125 < 0 || $t125 + 8 > $__astroPHP_N) __oob($t125);
$l13 = unpack('P', $__astroPHP_M, $t125)[1];
$l14 = $l13;
$l8 = $l2;
$t126 = $l3 + 28; if ($t126 < 0 || $t126 + 8 > $__astroPHP_N) __oob($t126);
$l15 = unpack('P', $__astroPHP_M, $t126)[1];
$l12 = $l15;
$t127 = $l0 + 548; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$l9 = unpack('V', $__astroPHP_M, $t127)[1];
$l15 = $l15;
$l2 = $l2;
$l13 = $l13;
$l10 = $l10;
$l6 = $l6;
$t128 = $l0 + 296; if ($t128 < 0 || $t128 + 1 > $__astroPHP_N) __oob($t128);
$t129 = ((ord($__astroPHP_M[$t128])) === 101);
if ($t129) { continue 1; }
break;
}
} while (false);
$l14 = $l15;
$l4 = $l2;
$l12 = $l13;
$l2 = $l10;
$l6 = $l6;
} while (false);
$l6 = $l6;
$l2 = $l2;
$l12 = $l12;
$l14 = $l14;
do {
$l10 = $l4;
$t130 = ($l10 === 0);
if ($t130) { break 1; }
$t131 = $l0 + 548; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$l5 = unpack('V', $__astroPHP_M, $t131)[1];
do {
do {
$t132 = $l0 + 544; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$l8 = unpack('V', $__astroPHP_M, $t132)[1];
$t133 = $l8 + 8; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$l4 = unpack('V', $__astroPHP_M, $t133)[1];
$t134 = $l4 + 16; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$l7 = unpack('V', $__astroPHP_M, $t134)[1];
$t135 = ($l7 >= 40);
if ($t135) { break 1; }
$l0 = 0;
break 2;
} while (false);
$l0 = 0;
$l7 = (($l7 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t136 = $l4; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$t137 = ($l7 < (unpack('V', $__astroPHP_M, $t136)[1]));
if ($t137) { break 1; }
$t138 = $l4 + 16; $t139 = $l7; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$__astroPHP_M[$t138] = chr($t139 & 255); $__astroPHP_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroPHP_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroPHP_M[$t138 + 3] = chr(($t139 >> 24) & 255);
$l0 = $l7;
} while (false);
$l4 = $l0;
$l0 = $l4;
do {
$t140 = $l4;
if ($t140) { break 1; }
$t141 = C1786::f1786($l8, 4, 40);
$l0 = $t141;
} while (false);
$l0 = $l0;
$t142 = ($l0 === 0);
if ($t142) { break 3; }
$t143 = $l0 + 36; $t144 = 4294967295; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$__astroPHP_M[$t143] = chr($t144 & 255); $__astroPHP_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroPHP_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroPHP_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$t145 = $l0 + 28; $t146 = $l14; if ($t145 < 0 || $t145 + 8 > $__astroPHP_N) __oob($t145);
__st64($__astroPHP_M, $t145, $t146);
$t147 = $l0 + 24; $t148 = $l10; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$__astroPHP_M[$t147] = chr($t148 & 255); $__astroPHP_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroPHP_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroPHP_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$t149 = $l0 + 16; $t150 = $l12; if ($t149 < 0 || $t149 + 8 > $__astroPHP_N) __oob($t149);
__st64($__astroPHP_M, $t149, $t150);
$t151 = $l0 + 12; $t152 = $l2; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
$__astroPHP_M[$t151] = chr($t152 & 255); $__astroPHP_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroPHP_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroPHP_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$t153 = $l0 + 8; $t154 = $l6; if ($t153 < 0 || $t153 + 1 > $__astroPHP_N) __oob($t153);
$__astroPHP_M[$t153] = chr($t154 & 255);
$t155 = $l0 + 4; $t156 = $l5; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$__astroPHP_M[$t155] = chr($t156 & 255); $__astroPHP_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroPHP_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroPHP_M[$t155 + 3] = chr(($t156 >> 24) & 255);
$t157 = $l0; $t158 = $l1; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$__astroPHP_M[$t157] = chr($t158 & 255); $__astroPHP_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroPHP_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroPHP_M[$t157 + 3] = chr(($t158 >> 24) & 255);
$l0 = $l0;
break 2;
} while (false);
$t159 = C141::f141($l0);
$l0 = $t159;
} while (false);
$__astroPHP_G0 = ($l3 + 48) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
