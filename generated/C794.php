<?php
namespace AstroPHP\Internal\Generated;
final class C794 {
public static function f794($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l15 = unpack('P', $__astroPHP_M, $t0)[1];
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$t2 = (((((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF)) & 255) === 109);
if ($t2) { break 1; }
C149::f149($l1, 109);
} while (false);
$t3 = $l1 + 292; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l1 + 548; $t5 = unpack('V', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
C151::f151(($l2 + 48) & 0xFFFFFFFF, $l1);
$t6 = $l2 + 48; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l16 = unpack('P', $__astroPHP_M, $t6)[1];
$t7 = $l2 + 56; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = $l1 + 296; $t9 = unpack('P', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = $l1 + 288; $t11 = $l16; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l2 + 40; $t13 = 0; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l2 + 32; $t15 = 4; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l1 + 544; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l2 + 44; $t18 = unpack('V', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$l3 = ($l1 + 320) & 0xFFFFFFFF;
$l4 = $l3;
$l5 = 1;
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l5;
do {
do {
do {
do {
do {
do {
$t19 = $l1 + 296; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$l5 = ord($__astroPHP_M[$t19]);
$t20 = ($l5 === 0);
if ($t20) { break 1; }
$t21 = ($l5 === 132);
if ($t21) { break 1; }
do {
$t22 = $l6 & 1;
if ($t22) { break 1; }
do {
$t23 = ($l5 === 100);
if ($t23) { break 1; }
C149::f149($l1, 100);
} while (false);
$t24 = $l1 + 292; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = $l1 + 548; $t26 = unpack('V', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
C151::f151(($l2 + 48) & 0xFFFFFFFF, $l1);
$t27 = $l2 + 48; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$l16 = unpack('P', $__astroPHP_M, $t27)[1];
$t28 = $l2 + 56; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$l17 = unpack('P', $__astroPHP_M, $t28)[1];
$t29 = $l1 + 296; $t30 = $l17; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
$t31 = $l1 + 288; $t32 = $l16; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
$t33 = (((($l17 & 0xFFFFFFFF)) & 255) === 132);
if ($t33) { break 2; }
} while (false);
$t34 = $l1 + 288; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$l16 = unpack('P', $__astroPHP_M, $t34)[1];
$l6 = ($l16 & 0xFFFFFFFF);
$t35 = $l1 + 296; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$l5 = (((unpack('P', $__astroPHP_M, $t35)[1]) & 0xFFFFFFFF)) & 255;
$t36 = ($l5 === 160);
if ($t36) { break 5; }
$t37 = ($l5 + 4294967194) & 0xFFFFFFFF;
if ($t37 === 0) { break 2; } elseif ($t37 === 1) { break 4; } elseif ($t37 === 2) { break 4; } elseif ($t37 === 3) { break 4; } elseif ($t37 === 4) { break 4; } elseif ($t37 === 5) { break 4; } elseif ($t37 === 6) { break 3; } else { break 4; }
} while (false);
do {
$t38 = $l1 + 296; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$t39 = ((ord($__astroPHP_M[$t38])) === 132);
if ($t39) { break 1; }
C149::f149($l1, 132);
} while (false);
$t40 = $l1 + 292; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = $l1 + 548; $t42 = unpack('V', $__astroPHP_M, $t40)[1]; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
C151::f151(($l2 + 48) & 0xFFFFFFFF, $l1);
$t43 = $l2 + 48; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
$l16 = unpack('P', $__astroPHP_M, $t43)[1];
$t44 = $l2 + 56; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$t45 = $l1 + 296; $t46 = unpack('P', $__astroPHP_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
__st64($__astroPHP_M, $t45, $t46);
$t47 = $l1 + 288; $t48 = $l16; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
__st64($__astroPHP_M, $t47, $t48);
$t49 = $l2 + 32; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$t50 = $l0 + 8; $t51 = unpack('P', $__astroPHP_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
__st64($__astroPHP_M, $t50, $t51);
$t52 = $l2 + 40; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
$t53 = $l0 + 16; $t54 = unpack('P', $__astroPHP_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
__st64($__astroPHP_M, $t53, $t54);
$t55 = $l0 + 24; $t56 = 4294967295; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l0; $t58 = $l15; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l1 + 548; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$t60 = $l0 + 4; $t61 = unpack('V', $__astroPHP_M, $t59)[1]; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 80) & 0xFFFFFFFF;
return;
} while (false);
$t62 = C797::f797($l6, ((__shru64($l16, 32)) & 0xFFFFFFFF));
$l6 = $t62;
do {
$t63 = $l1 + 328; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l5 = unpack('V', $__astroPHP_M, $t63)[1];
$t64 = $l1 + 320; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = ($l5 !== (unpack('V', $__astroPHP_M, $t64)[1]));
if ($t65) { break 1; }
C201::f201($l3);
} while (false);
$t66 = $l1 + 324; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$t67 = (((unpack('V', $__astroPHP_M, $t66)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t68 = $l6; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l1 + 328; $t70 = ($l5 + 1) & 0xFFFFFFFF; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
C484::f484($l1);
C177::f177(($l2 + 8) & 0xFFFFFFFF, $l1, 1);
$l5 = 0;
continue 5;
} while (false);
$l7 = ((__shru64($l16, 32)) & 0xFFFFFFFF);
$t71 = C798::f798($l6, $l7);
$l8 = $t71;
do {
$t72 = $l1 + 328; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l5 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = $l1 + 320; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$t74 = ($l5 !== (unpack('V', $__astroPHP_M, $t73)[1]));
if ($t74) { break 1; }
C201::f201($l4);
} while (false);
$t75 = $l1 + 324; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$t76 = (((unpack('V', $__astroPHP_M, $t75)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t77 = $l8; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l1 + 328; $t79 = ($l5 + 1) & 0xFFFFFFFF; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
C484::f484($l1);
C177::f177(($l2 + 24) & 0xFFFFFFFF, $l1, 1);
C483::f483($l1, 131);
C483::f483($l1, 99);
C177::f177(($l2 + 16) & 0xFFFFFFFF, $l1, 1);
$t80 = $l2 + 20; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l5 = unpack('V', $__astroPHP_M, $t80)[1];
$t81 = $l2 + 16; if ($t81 < 0 || $t81 + 1 > $__astroPHP_N) __oob($t81);
$l8 = ord($__astroPHP_M[$t81]);
$t82 = $l2 + 76; $t83 = 0; if ($t82 < 0 || $t82 + 1 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255);
$t84 = $l2 + 72; $t85 = 4294967295; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l2 + 64; $t87 = 0; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255); $__astroPHP_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroPHP_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroPHP_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l2 + 56; $t89 = 1; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
__st64($__astroPHP_M, $t88, $t89);
$t90 = $l2 + 52; $t91 = $l7; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l2 + 48; $t93 = $l6; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = C258::f258($l1, ($l2 + 48) & 0xFFFFFFFF);
$l7 = $t94;
$t95 = $l1 + 544; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$t96 = $l1 + 548; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$t97 = C489::f489(unpack('V', $__astroPHP_M, $t95)[1], $l6, unpack('V', $__astroPHP_M, $t96)[1], 0, 5, $l7, $l8, $l5, 0, 0, 1);
C485::f485(($l2 + 32) & 0xFFFFFFFF, 0, $t97);
$l5 = 0;
continue 4;
} while (false);
C515::f515(($l2 + 48) & 0xFFFFFFFF, $l1);
do {
do {
$t98 = $l1 + 544; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$l9 = unpack('V', $__astroPHP_M, $t98)[1];
$t99 = $l9 + 8; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l7 = unpack('V', $__astroPHP_M, $t99)[1];
$t100 = $l7 + 16; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$l8 = unpack('V', $__astroPHP_M, $t100)[1];
$t101 = ($l8 >= 24);
if ($t101) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l5 = 0;
$l8 = (($l8 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t102 = $l7; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$t103 = ($l8 < (unpack('V', $__astroPHP_M, $t102)[1]));
if ($t103) { break 1; }
$t104 = $l7 + 16; $t105 = $l8; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255); $__astroPHP_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroPHP_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroPHP_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$l5 = $l8;
} while (false);
$l7 = $l5;
$l5 = $l7;
do {
$t106 = $l7;
if ($t106) { break 1; }
$t107 = C1786::f1786($l9, 4, 24);
$l5 = $t107;
} while (false);
$l5 = $l5;
$t108 = ($l5 === 0);
if ($t108) { break 4; }
$t109 = $l2 + 64; if ($t109 < 0 || $t109 + 8 > $__astroPHP_N) __oob($t109);
$t110 = $l5 + 16; $t111 = unpack('P', $__astroPHP_M, $t109)[1]; if ($t110 < 0 || $t110 + 8 > $__astroPHP_N) __oob($t110);
__st64($__astroPHP_M, $t110, $t111);
$t112 = $l2 + 56; if ($t112 < 0 || $t112 + 8 > $__astroPHP_N) __oob($t112);
$t113 = $l5 + 8; $t114 = unpack('P', $__astroPHP_M, $t112)[1]; if ($t113 < 0 || $t113 + 8 > $__astroPHP_N) __oob($t113);
__st64($__astroPHP_M, $t113, $t114);
$t115 = $l2 + 48; if ($t115 < 0 || $t115 + 8 > $__astroPHP_N) __oob($t115);
$t116 = $l5; $t117 = unpack('P', $__astroPHP_M, $t115)[1]; if ($t116 < 0 || $t116 + 8 > $__astroPHP_N) __oob($t116);
__st64($__astroPHP_M, $t116, $t117);
$l5 = $l5;
$l7 = 64;
break 2;
} while (false);
C235::f235(($l2 + 48) & 0xFFFFFFFF, $l1);
do {
do {
$t118 = $l1 + 544; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$l9 = unpack('V', $__astroPHP_M, $t118)[1];
$t119 = $l9 + 8; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$l7 = unpack('V', $__astroPHP_M, $t119)[1];
$t120 = $l7 + 16; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$l8 = unpack('V', $__astroPHP_M, $t120)[1];
$t121 = ($l8 >= 32);
if ($t121) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l5 = 0;
$l8 = (($l8 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t122 = $l7; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$t123 = ($l8 < (unpack('V', $__astroPHP_M, $t122)[1]));
if ($t123) { break 1; }
$t124 = $l7 + 16; $t125 = $l8; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255); $__astroPHP_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroPHP_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroPHP_M[$t124 + 3] = chr(($t125 >> 24) & 255);
$l5 = $l8;
} while (false);
$l7 = $l5;
$l5 = $l7;
do {
$t126 = $l7;
if ($t126) { break 1; }
$t127 = C1786::f1786($l9, 4, 32);
$l5 = $t127;
} while (false);
$l5 = $l5;
$t128 = ($l5 === 0);
if ($t128) { break 3; }
$t129 = $l2 + 72; if ($t129 < 0 || $t129 + 8 > $__astroPHP_N) __oob($t129);
$t130 = $l5 + 24; $t131 = unpack('P', $__astroPHP_M, $t129)[1]; if ($t130 < 0 || $t130 + 8 > $__astroPHP_N) __oob($t130);
__st64($__astroPHP_M, $t130, $t131);
$t132 = $l2 + 64; if ($t132 < 0 || $t132 + 8 > $__astroPHP_N) __oob($t132);
$t133 = $l5 + 16; $t134 = unpack('P', $__astroPHP_M, $t132)[1]; if ($t133 < 0 || $t133 + 8 > $__astroPHP_N) __oob($t133);
__st64($__astroPHP_M, $t133, $t134);
$t135 = $l2 + 56; if ($t135 < 0 || $t135 + 8 > $__astroPHP_N) __oob($t135);
$t136 = $l5 + 8; $t137 = unpack('P', $__astroPHP_M, $t135)[1]; if ($t136 < 0 || $t136 + 8 > $__astroPHP_N) __oob($t136);
__st64($__astroPHP_M, $t136, $t137);
$t138 = $l2 + 48; if ($t138 < 0 || $t138 + 8 > $__astroPHP_N) __oob($t138);
$t139 = $l5; $t140 = unpack('P', $__astroPHP_M, $t138)[1]; if ($t139 < 0 || $t139 + 8 > $__astroPHP_N) __oob($t139);
__st64($__astroPHP_M, $t139, $t140);
$l5 = $l5;
$l7 = 5;
} while (false);
$l8 = $l7;
$l9 = $l5;
do {
$t141 = $l1 + 296; if ($t141 < 0 || $t141 + 1 > $__astroPHP_N) __oob($t141);
$t142 = ((ord($__astroPHP_M[$t141])) === 99);
if ($t142) { break 1; }
C149::f149($l1, 99);
} while (false);
$t143 = $l1 + 292; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$t144 = $l1 + 548; $t145 = unpack('V', $__astroPHP_M, $t143)[1]; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$__astroPHP_M[$t144] = chr($t145 & 255); $__astroPHP_M[$t144 + 1] = chr(($t145 >> 8) & 255); $__astroPHP_M[$t144 + 2] = chr(($t145 >> 16) & 255); $__astroPHP_M[$t144 + 3] = chr(($t145 >> 24) & 255);
C151::f151(($l2 + 48) & 0xFFFFFFFF, $l1);
$t146 = $l2 + 48; if ($t146 < 0 || $t146 + 8 > $__astroPHP_N) __oob($t146);
$l16 = unpack('P', $__astroPHP_M, $t146)[1];
$t147 = $l2 + 56; if ($t147 < 0 || $t147 + 8 > $__astroPHP_N) __oob($t147);
$t148 = $l1 + 296; $t149 = unpack('P', $__astroPHP_M, $t147)[1]; if ($t148 < 0 || $t148 + 8 > $__astroPHP_N) __oob($t148);
__st64($__astroPHP_M, $t148, $t149);
$t150 = $l1 + 288; $t151 = $l16; if ($t150 < 0 || $t150 + 8 > $__astroPHP_N) __oob($t150);
__st64($__astroPHP_M, $t150, $t151);
C177::f177($l2, $l1, 1);
$t152 = $l1 + 548; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$l10 = unpack('V', $__astroPHP_M, $t152)[1];
$t153 = $l2 + 4; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$l11 = unpack('V', $__astroPHP_M, $t153)[1];
$t154 = $l2; if ($t154 < 0 || $t154 + 1 > $__astroPHP_N) __oob($t154);
$l12 = ord($__astroPHP_M[$t154]);
do {
do {
$t155 = $l1 + 544; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$l13 = unpack('V', $__astroPHP_M, $t155)[1];
$t156 = $l13 + 8; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$l7 = unpack('V', $__astroPHP_M, $t156)[1];
$t157 = $l7 + 16; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$l14 = unpack('V', $__astroPHP_M, $t157)[1];
$t158 = ($l14 >= 32);
if ($t158) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l5 = 0;
$l14 = (($l14 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t159 = $l7; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$t160 = ($l14 < (unpack('V', $__astroPHP_M, $t159)[1]));
if ($t160) { break 1; }
$t161 = $l7 + 16; $t162 = $l14; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$__astroPHP_M[$t161] = chr($t162 & 255); $__astroPHP_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroPHP_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroPHP_M[$t161 + 3] = chr(($t162 >> 24) & 255);
$l5 = $l14;
} while (false);
$l7 = $l5;
$l5 = $l7;
do {
$t163 = $l7;
if ($t163) { break 1; }
$t164 = C1786::f1786($l13, 4, 32);
$l5 = $t164;
} while (false);
$l5 = $l5;
$t165 = ($l5 === 0);
if ($t165) { break 2; }
$t166 = $l5 + 8; $t167 = $l8; if ($t166 < 0 || $t166 + 1 > $__astroPHP_N) __oob($t166);
$__astroPHP_M[$t166] = chr($t167 & 255);
$t168 = $l5 + 4; $t169 = $l10; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$__astroPHP_M[$t168] = chr($t169 & 255); $__astroPHP_M[$t168 + 1] = chr(($t169 >> 8) & 255); $__astroPHP_M[$t168 + 2] = chr(($t169 >> 16) & 255); $__astroPHP_M[$t168 + 3] = chr(($t169 >> 24) & 255);
$t170 = $l5; $t171 = $l6; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$__astroPHP_M[$t170] = chr($t171 & 255); $__astroPHP_M[$t170 + 1] = chr(($t171 >> 8) & 255); $__astroPHP_M[$t170 + 2] = chr(($t171 >> 16) & 255); $__astroPHP_M[$t170 + 3] = chr(($t171 >> 24) & 255);
$t172 = $l5 + 24; $t173 = 4294967295; if ($t172 < 0 || $t172 + 8 > $__astroPHP_N) __oob($t172);
__st64($__astroPHP_M, $t172, $t173);
$t174 = $l5 + 20; $t175 = $l11; if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$__astroPHP_M[$t174] = chr($t175 & 255); $__astroPHP_M[$t174 + 1] = chr(($t175 >> 8) & 255); $__astroPHP_M[$t174 + 2] = chr(($t175 >> 16) & 255); $__astroPHP_M[$t174 + 3] = chr(($t175 >> 24) & 255);
$t176 = $l5 + 16; $t177 = $l12; if ($t176 < 0 || $t176 + 1 > $__astroPHP_N) __oob($t176);
$__astroPHP_M[$t176] = chr($t177 & 255);
$t178 = $l5 + 12; $t179 = $l9; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$__astroPHP_M[$t178] = chr($t179 & 255); $__astroPHP_M[$t178 + 1] = chr(($t179 >> 8) & 255); $__astroPHP_M[$t178 + 2] = chr(($t179 >> 16) & 255); $__astroPHP_M[$t178 + 3] = chr(($t179 >> 24) & 255);
do {
$t180 = $l2 + 36; if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$t181 = $l2 + 40; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$l6 = unpack('V', $__astroPHP_M, $t181)[1];
$t182 = ((unpack('V', $__astroPHP_M, $t180)[1]) !== $l6);
if ($t182) { break 1; }
$t183 = C153::f153(($l2 + 32) & 0xFFFFFFFF, $l6, 1);
$l6 = $t183 & 255;
$t184 = ($l6 !== 2);
if ($t184) { break 4; }
} while (false);
$t185 = $l2 + 32; if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$t186 = $l2 + 36; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
$l6 = unpack('V', $__astroPHP_M, $t186)[1];
$l7 = ((unpack('V', $__astroPHP_M, $t185)[1]) + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t187 = $l7 + 4; $t188 = $l5; if ($t187 < 0 || $t187 + 4 > $__astroPHP_N) __oob($t187);
$__astroPHP_M[$t187] = chr($t188 & 255); $__astroPHP_M[$t187 + 1] = chr(($t188 >> 8) & 255); $__astroPHP_M[$t187 + 2] = chr(($t188 >> 16) & 255); $__astroPHP_M[$t187 + 3] = chr(($t188 >> 24) & 255);
$t189 = $l7; $t190 = 0; if ($t189 < 0 || $t189 + 1 > $__astroPHP_N) __oob($t189);
$__astroPHP_M[$t189] = chr($t190 & 255);
$t191 = $l2 + 36; $t192 = ($l6 + 1) & 0xFFFFFFFF; if ($t191 < 0 || $t191 + 4 > $__astroPHP_N) __oob($t191);
$__astroPHP_M[$t191] = chr($t192 & 255); $__astroPHP_M[$t191 + 1] = chr(($t192 >> 8) & 255); $__astroPHP_M[$t191 + 2] = chr(($t192 >> 16) & 255); $__astroPHP_M[$t191 + 3] = chr(($t192 >> 24) & 255);
$l5 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l6 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
