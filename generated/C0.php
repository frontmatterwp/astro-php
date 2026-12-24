<?php
namespace AstroPHP\Internal\Generated;
final class C0 {
public static function f0($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 176) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l3 === (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$l4 = ((($l2 + 1) & 0xFFFFFFFF) + 3) & 0xFFFFFFFF;
$l5 = ($l2 + 28) & 0xFFFFFFFF;
$l6 = (($l2 + 72) & 0xFFFFFFFF) | 4;
$l7 = $l6;
$l8 = (($l2 + 112) & 0xFFFFFFFF) | 4;
$l9 = $l8;
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l10 = unpack('V', $__astroPHP_M, $t3)[1];
$l11 = ($l10 + 1) & 0xFFFFFFFF;
$l10 = __mul32($l10, 24);
$l12 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l10;
$l3 = $l11;
$l11 = $l12;
$l13 = ($l11 + 40) & 0xFFFFFFFF;
$t4 = $l0 + 4; $t5 = $l13; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l11 + 32; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$t7 = $l2 + 48; $t8 = unpack('P', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l11 + 24; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l2 + 40; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l11 + 16; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l2 + 32; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l11 + 8; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l2 + 24; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l11; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l2 + 16; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l2 + 68; $t22 = 0; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l2 + 60; $t24 = 0; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
C114::f114(($l2 + 136) & 0xFFFFFFFF, 8, 0, 1, 1);
$t25 = $l2 + 136; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = ((unpack('V', $__astroPHP_M, $t25)[1]) === 1);
if ($t26) { break 3; }
$t27 = $l2 + 140; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l11 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l2 + 144; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l12 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l12; $t30 = 8751735915937162611; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
$t31 = $l2 + 80; $t32 = 8; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l2 + 76; $t34 = $l12; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l2 + 72; $t36 = $l11; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l2 + 52; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$l14 = ord($__astroPHP_M[$t37]);
$t38 = $l14 + 1060460; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$l11 = ord($__astroPHP_M[$t38]);
C114::f114(($l2 + 136) & 0xFFFFFFFF, $l11, 0, 1, 1);
$t39 = $l2 + 136; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = ((unpack('V', $__astroPHP_M, $t39)[1]) === 1);
if ($t40) { break 4; }
$t41 = $l2 + 140; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l15 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = $l2 + 144; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l12 = unpack('V', $__astroPHP_M, $t42)[1];
do {
$t43 = ($l11 === 0);
if ($t43) { break 1; }
$t44 = (($l14 << (2 & 31)) & 0xFFFFFFFF) + 1060444; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
__copy($__astroPHP_M, $l12, unpack('V', $__astroPHP_M, $t44)[1], $l11);
} while (false);
$t45 = $l2 + 148; $t46 = $l11; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l2 + 144; $t48 = $l12; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l2 + 140; $t50 = $l15; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l2 + 136; $t52 = 3; if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255);
C118::f118(($l2 + 112) & 0xFFFFFFFF, ($l2 + 60) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF);
do {
do {
do {
do {
$t53 = $l2 + 112; if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$l11 = ord($__astroPHP_M[$t53]);
$t54 = $l11;
if ($t54 === 0) { break 4; } elseif ($t54 === 1) { break 4; } elseif ($t54 === 2) { break 4; } elseif ($t54 === 3) { break 2; } elseif ($t54 === 4) { break 3; } else { break 1; }
} while (false);
$t55 = ($l11 === 255);
if ($t55) { break 3; }
C119::f119($l9);
break 3;
} while (false);
C132::f132($l9);
C106::f106($l9);
break 2;
} while (false);
C105::f105($l8);
C121::f121($l8);
} while (false);
C114::f114(($l2 + 136) & 0xFFFFFFFF, 4, 0, 1, 1);
$t56 = $l2 + 136; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = ((unpack('V', $__astroPHP_M, $t56)[1]) === 1);
if ($t57) { break 5; }
$t58 = $l2 + 140; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l11 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = $l2 + 144; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l12 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = $l12; $t61 = 1954047348; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l2 + 80; $t63 = 4; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l2 + 76; $t65 = $l12; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l2 + 72; $t67 = $l11; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l2 + 20; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l14 = unpack('V', $__astroPHP_M, $t68)[1];
$t69 = $l2 + 24; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l11 = unpack('V', $__astroPHP_M, $t69)[1];
C114::f114(($l2 + 136) & 0xFFFFFFFF, $l11, 0, 1, 1);
$t70 = $l2 + 136; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = ((unpack('V', $__astroPHP_M, $t70)[1]) === 1);
if ($t71) { break 6; }
$t72 = $l2 + 144; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l12 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = $l2 + 140; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l15 = unpack('V', $__astroPHP_M, $t73)[1];
do {
do {
$t74 = $l11;
if ($t74) { break 1; }
$l11 = 0;
break 2;
} while (false);
do {
$t75 = ($l11 === 0);
if ($t75) { break 1; }
__copy($__astroPHP_M, $l12, $l14, $l11);
} while (false);
$l11 = $l11;
} while (false);
$t76 = $l2 + 148; $t77 = $l11; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l2 + 144; $t79 = $l12; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l2 + 140; $t81 = $l15; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l2 + 136; $t83 = 3; if ($t82 < 0 || $t82 + 1 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255);
C118::f118(($l2 + 112) & 0xFFFFFFFF, ($l2 + 60) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF);
do {
do {
do {
do {
$t84 = $l2 + 112; if ($t84 < 0 || $t84 + 1 > $__astroPHP_N) __oob($t84);
$l11 = ord($__astroPHP_M[$t84]);
$t85 = $l11;
if ($t85 === 0) { break 4; } elseif ($t85 === 1) { break 4; } elseif ($t85 === 2) { break 4; } elseif ($t85 === 3) { break 2; } elseif ($t85 === 4) { break 3; } else { break 1; }
} while (false);
$t86 = ($l11 === 255);
if ($t86) { break 3; }
C119::f119($l9);
break 3;
} while (false);
C132::f132($l9);
C106::f106($l9);
break 2;
} while (false);
C105::f105($l8);
C121::f121($l8);
} while (false);
C114::f114(($l2 + 136) & 0xFFFFFFFF, 4, 0, 1, 1);
$t87 = $l2 + 136; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$t88 = ((unpack('V', $__astroPHP_M, $t87)[1]) === 1);
if ($t88) { break 7; }
$t89 = $l2 + 140; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$l11 = unpack('V', $__astroPHP_M, $t89)[1];
$t90 = $l2 + 144; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l12 = unpack('V', $__astroPHP_M, $t90)[1];
$t91 = $l12; $t92 = 1953393000; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l2 + 80; $t94 = 4; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l2 + 76; $t96 = $l12; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l2 + 72; $t98 = $l11; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroPHP_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroPHP_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l2 + 32; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l14 = unpack('V', $__astroPHP_M, $t99)[1];
$t100 = $l2 + 36; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$l11 = unpack('V', $__astroPHP_M, $t100)[1];
C114::f114(($l2 + 136) & 0xFFFFFFFF, $l11, 0, 1, 1);
$t101 = $l2 + 136; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$t102 = ((unpack('V', $__astroPHP_M, $t101)[1]) === 1);
if ($t102) { break 8; }
$t103 = $l2 + 144; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$l12 = unpack('V', $__astroPHP_M, $t103)[1];
$t104 = $l2 + 140; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$l15 = unpack('V', $__astroPHP_M, $t104)[1];
do {
do {
$t105 = $l11;
if ($t105) { break 1; }
$l11 = 0;
break 2;
} while (false);
do {
$t106 = ($l11 === 0);
if ($t106) { break 1; }
__copy($__astroPHP_M, $l12, $l14, $l11);
} while (false);
$l11 = $l11;
} while (false);
$t107 = $l2 + 148; $t108 = $l11; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$__astroPHP_M[$t107] = chr($t108 & 255); $__astroPHP_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroPHP_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroPHP_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$t109 = $l2 + 144; $t110 = $l12; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$__astroPHP_M[$t109] = chr($t110 & 255); $__astroPHP_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroPHP_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroPHP_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$t111 = $l2 + 140; $t112 = $l15; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$__astroPHP_M[$t111] = chr($t112 & 255); $__astroPHP_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroPHP_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroPHP_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l2 + 136; $t114 = 3; if ($t113 < 0 || $t113 + 1 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255);
C118::f118(($l2 + 112) & 0xFFFFFFFF, ($l2 + 60) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF);
do {
do {
do {
do {
$t115 = $l2 + 112; if ($t115 < 0 || $t115 + 1 > $__astroPHP_N) __oob($t115);
$l11 = ord($__astroPHP_M[$t115]);
$t116 = $l11;
if ($t116 === 0) { break 4; } elseif ($t116 === 1) { break 4; } elseif ($t116 === 2) { break 4; } elseif ($t116 === 3) { break 2; } elseif ($t116 === 4) { break 3; } else { break 1; }
} while (false);
$t117 = ($l11 === 255);
if ($t117) { break 3; }
C119::f119($l9);
break 3;
} while (false);
C132::f132($l9);
C106::f106($l9);
break 2;
} while (false);
C105::f105($l8);
C121::f121($l8);
} while (false);
C114::f114(($l2 + 136) & 0xFFFFFFFF, 6, 0, 1, 1);
$t118 = $l2 + 136; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$t119 = ((unpack('V', $__astroPHP_M, $t118)[1]) === 1);
if ($t119) { break 9; }
$t120 = $l2 + 140; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$l12 = unpack('V', $__astroPHP_M, $t120)[1];
$t121 = $l2 + 144; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$l11 = unpack('V', $__astroPHP_M, $t121)[1];
$t122 = 0 + 1060107; if ($t122 < 0 || $t122 + 2 > $__astroPHP_N) __oob($t122);
$t123 = $l11 + 4; $t124 = (ord($__astroPHP_M[$t122]) | (ord($__astroPHP_M[$t122 + 1]) << 8)); if ($t123 < 0 || $t123 + 2 > $__astroPHP_N) __oob($t123);
$__astroPHP_M[$t123] = chr($t124 & 255); $__astroPHP_M[$t123 + 1] = chr(($t124 >> 8) & 255);
$t125 = 0 + 1060103; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$t126 = $l11; $t127 = unpack('V', $__astroPHP_M, $t125)[1]; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255); $__astroPHP_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroPHP_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroPHP_M[$t126 + 3] = chr(($t127 >> 24) & 255);
$t128 = $l2 + 108; $t129 = 6; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$__astroPHP_M[$t128] = chr($t129 & 255); $__astroPHP_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroPHP_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroPHP_M[$t128 + 3] = chr(($t129 >> 24) & 255);
$t130 = $l2 + 104; $t131 = $l11; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$__astroPHP_M[$t130] = chr($t131 & 255); $__astroPHP_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroPHP_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroPHP_M[$t130 + 3] = chr(($t131 >> 24) & 255);
$t132 = $l2 + 100; $t133 = $l12; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$__astroPHP_M[$t132] = chr($t133 & 255); $__astroPHP_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroPHP_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroPHP_M[$t132 + 3] = chr(($t133 >> 24) & 255);
$t134 = $l2 + 44; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$l11 = unpack('V', $__astroPHP_M, $t134)[1];
$t135 = $l2 + 48; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$t136 = $l2 + 148; $t137 = ($l11 + (__mul32((unpack('V', $__astroPHP_M, $t135)[1]), 28))) & 0xFFFFFFFF; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$__astroPHP_M[$t136] = chr($t137 & 255); $__astroPHP_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroPHP_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroPHP_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$t138 = $l2 + 40; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$t139 = $l2 + 144; $t140 = unpack('V', $__astroPHP_M, $t138)[1]; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$__astroPHP_M[$t139] = chr($t140 & 255); $__astroPHP_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroPHP_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroPHP_M[$t139 + 3] = chr(($t140 >> 24) & 255);
$t141 = $l2 + 140; $t142 = $l11; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$__astroPHP_M[$t141] = chr($t142 & 255); $__astroPHP_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroPHP_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroPHP_M[$t141 + 3] = chr(($t142 >> 24) & 255);
$t143 = $l2 + 136; $t144 = $l11; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$__astroPHP_M[$t143] = chr($t144 & 255); $__astroPHP_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroPHP_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroPHP_M[$t143 + 3] = chr(($t144 >> 24) & 255);
C72::f72(($l2 + 164) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF);
C6::f6(($l2 + 136) & 0xFFFFFFFF, ($l2 + 164) & 0xFFFFFFFF);
$t145 = $l2 + 136; if ($t145 < 0 || $t145 + 1 > $__astroPHP_N) __oob($t145);
$t146 = ((ord($__astroPHP_M[$t145])) === 255);
if ($t146) { break 10; }
$t147 = $l2 + 152; if ($t147 < 0 || $t147 + 8 > $__astroPHP_N) __oob($t147);
$t148 = $l2 + 128; $t149 = unpack('P', $__astroPHP_M, $t147)[1]; if ($t148 < 0 || $t148 + 8 > $__astroPHP_N) __oob($t148);
__st64($__astroPHP_M, $t148, $t149);
$t150 = $l2 + 144; if ($t150 < 0 || $t150 + 8 > $__astroPHP_N) __oob($t150);
$t151 = $l2 + 120; $t152 = unpack('P', $__astroPHP_M, $t150)[1]; if ($t151 < 0 || $t151 + 8 > $__astroPHP_N) __oob($t151);
__st64($__astroPHP_M, $t151, $t152);
$t153 = $l2 + 136; if ($t153 < 0 || $t153 + 8 > $__astroPHP_N) __oob($t153);
$t154 = $l2 + 112; $t155 = unpack('P', $__astroPHP_M, $t153)[1]; if ($t154 < 0 || $t154 + 8 > $__astroPHP_N) __oob($t154);
__st64($__astroPHP_M, $t154, $t155);
C118::f118(($l2 + 72) & 0xFFFFFFFF, ($l2 + 60) & 0xFFFFFFFF, ($l2 + 100) & 0xFFFFFFFF, ($l2 + 112) & 0xFFFFFFFF);
do {
do {
do {
do {
$t156 = $l2 + 72; if ($t156 < 0 || $t156 + 1 > $__astroPHP_N) __oob($t156);
$l11 = ord($__astroPHP_M[$t156]);
$t157 = $l11;
if ($t157 === 0) { break 4; } elseif ($t157 === 1) { break 4; } elseif ($t157 === 2) { break 4; } elseif ($t157 === 3) { break 2; } elseif ($t157 === 4) { break 3; } else { break 1; }
} while (false);
$t158 = ($l11 === 255);
if ($t158) { break 3; }
C119::f119($l7);
break 3;
} while (false);
C132::f132($l7);
C106::f106($l7);
break 2;
} while (false);
C105::f105($l6);
C121::f121($l6);
} while (false);
C105::f105(($l2 + 164) & 0xFFFFFFFF);
C121::f121(($l2 + 164) & 0xFFFFFFFF);
$t159 = $l2 + 68; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$t160 = $l4 + 8; $t161 = unpack('V', $__astroPHP_M, $t159)[1]; if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
$__astroPHP_M[$t160] = chr($t161 & 255); $__astroPHP_M[$t160 + 1] = chr(($t161 >> 8) & 255); $__astroPHP_M[$t160 + 2] = chr(($t161 >> 16) & 255); $__astroPHP_M[$t160 + 3] = chr(($t161 >> 24) & 255);
$t162 = $l2 + 60; if ($t162 < 0 || $t162 + 8 > $__astroPHP_N) __oob($t162);
$t163 = $l4; $t164 = unpack('P', $__astroPHP_M, $t162)[1]; if ($t163 < 0 || $t163 + 8 > $__astroPHP_N) __oob($t163);
__st64($__astroPHP_M, $t163, $t164);
C132::f132(($l2 + 16) & 0xFFFFFFFF);
C106::f106(($l2 + 16) & 0xFFFFFFFF);
C132::f132($l5);
C106::f106($l5);
$t165 = $l1 + 4; $t166 = $l3; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$__astroPHP_M[$t165] = chr($t166 & 255); $__astroPHP_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroPHP_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroPHP_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$t167 = $l1 + 8; if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
$l11 = ((unpack('V', $__astroPHP_M, $t167)[1]) + $l10) & 0xFFFFFFFF;
$t168 = $l11; $t169 = 5; if ($t168 < 0 || $t168 + 1 > $__astroPHP_N) __oob($t168);
$__astroPHP_M[$t168] = chr($t169 & 255);
$t170 = $l2 + 1; if ($t170 < 0 || $t170 + 8 > $__astroPHP_N) __oob($t170);
$t171 = (($l11 + 1) & 0xFFFFFFFF); $t172 = unpack('P', $__astroPHP_M, $t170)[1]; if ($t171 < 0 || $t171 + 8 > $__astroPHP_N) __oob($t171);
__st64($__astroPHP_M, $t171, $t172);
$t173 = $l2 + 8; if ($t173 < 0 || $t173 + 8 > $__astroPHP_N) __oob($t173);
$t174 = (($l11 + 8) & 0xFFFFFFFF); $t175 = unpack('P', $__astroPHP_M, $t173)[1]; if ($t174 < 0 || $t174 + 8 > $__astroPHP_N) __oob($t174);
__st64($__astroPHP_M, $t174, $t175);
$l11 = ($l3 + 1) & 0xFFFFFFFF;
$l10 = ($l10 + 24) & 0xFFFFFFFF;
$l12 = $l13;
$t176 = $l0 + 12; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$t177 = ($l13 !== (unpack('V', $__astroPHP_M, $t176)[1]));
if ($t177) { continue 1; }
break;
}
} while (false);
$t178 = $l0 + 8; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$l11 = unpack('V', $__astroPHP_M, $t178)[1];
$t179 = $l0; if ($t179 < 0 || $t179 + 4 > $__astroPHP_N) __oob($t179);
$t180 = $l2 + 20; $t181 = unpack('V', $__astroPHP_M, $t179)[1]; if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$__astroPHP_M[$t180] = chr($t181 & 255); $__astroPHP_M[$t180 + 1] = chr(($t181 >> 8) & 255); $__astroPHP_M[$t180 + 2] = chr(($t181 >> 16) & 255); $__astroPHP_M[$t180 + 3] = chr(($t181 >> 24) & 255);
$t182 = $l2 + 16; $t183 = $l11; if ($t182 < 0 || $t182 + 4 > $__astroPHP_N) __oob($t182);
$__astroPHP_M[$t182] = chr($t183 & 255); $__astroPHP_M[$t182 + 1] = chr(($t183 >> 8) & 255); $__astroPHP_M[$t182 + 2] = chr(($t183 >> 16) & 255); $__astroPHP_M[$t182 + 3] = chr(($t183 >> 24) & 255);
C112::f112(($l2 + 16) & 0xFFFFFFFF, 4, 40);
$t184 = $l1; if ($t184 < 0 || $t184 + 4 > $__astroPHP_N) __oob($t184);
$t185 = $l1 + 4; if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$t186 = (unpack('V', $__astroPHP_M, $t184)[1]); $t187 = unpack('V', $__astroPHP_M, $t185)[1]; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
$__astroPHP_M[$t186] = chr($t187 & 255); $__astroPHP_M[$t186 + 1] = chr(($t187 >> 8) & 255); $__astroPHP_M[$t186 + 2] = chr(($t187 >> 16) & 255); $__astroPHP_M[$t186 + 3] = chr(($t187 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 176) & 0xFFFFFFFF;
return;
} while (false);
$t188 = $l2 + 140; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$t189 = $l2 + 144; if ($t189 < 0 || $t189 + 4 > $__astroPHP_N) __oob($t189);
C1851::f1851(unpack('V', $__astroPHP_M, $t188)[1], unpack('V', $__astroPHP_M, $t189)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t190 = $l2 + 140; if ($t190 < 0 || $t190 + 4 > $__astroPHP_N) __oob($t190);
$t191 = $l2 + 144; if ($t191 < 0 || $t191 + 4 > $__astroPHP_N) __oob($t191);
C1851::f1851(unpack('V', $__astroPHP_M, $t190)[1], unpack('V', $__astroPHP_M, $t191)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t192 = $l2 + 140; if ($t192 < 0 || $t192 + 4 > $__astroPHP_N) __oob($t192);
$t193 = $l2 + 144; if ($t193 < 0 || $t193 + 4 > $__astroPHP_N) __oob($t193);
C1851::f1851(unpack('V', $__astroPHP_M, $t192)[1], unpack('V', $__astroPHP_M, $t193)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t194 = $l2 + 140; if ($t194 < 0 || $t194 + 4 > $__astroPHP_N) __oob($t194);
$t195 = $l2 + 144; if ($t195 < 0 || $t195 + 4 > $__astroPHP_N) __oob($t195);
C1851::f1851(unpack('V', $__astroPHP_M, $t194)[1], unpack('V', $__astroPHP_M, $t195)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t196 = $l2 + 140; if ($t196 < 0 || $t196 + 4 > $__astroPHP_N) __oob($t196);
$t197 = $l2 + 144; if ($t197 < 0 || $t197 + 4 > $__astroPHP_N) __oob($t197);
C1851::f1851(unpack('V', $__astroPHP_M, $t196)[1], unpack('V', $__astroPHP_M, $t197)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t198 = $l2 + 140; if ($t198 < 0 || $t198 + 4 > $__astroPHP_N) __oob($t198);
$t199 = $l2 + 144; if ($t199 < 0 || $t199 + 4 > $__astroPHP_N) __oob($t199);
C1851::f1851(unpack('V', $__astroPHP_M, $t198)[1], unpack('V', $__astroPHP_M, $t199)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t200 = $l2 + 140; if ($t200 < 0 || $t200 + 4 > $__astroPHP_N) __oob($t200);
$t201 = $l2 + 144; if ($t201 < 0 || $t201 + 4 > $__astroPHP_N) __oob($t201);
C1851::f1851(unpack('V', $__astroPHP_M, $t200)[1], unpack('V', $__astroPHP_M, $t201)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t202 = $l2 + 140; if ($t202 < 0 || $t202 + 4 > $__astroPHP_N) __oob($t202);
$t203 = $l2 + 112; $t204 = unpack('V', $__astroPHP_M, $t202)[1]; if ($t203 < 0 || $t203 + 4 > $__astroPHP_N) __oob($t203);
$__astroPHP_M[$t203] = chr($t204 & 255); $__astroPHP_M[$t203 + 1] = chr(($t204 >> 8) & 255); $__astroPHP_M[$t203 + 2] = chr(($t204 >> 16) & 255); $__astroPHP_M[$t203 + 3] = chr(($t204 >> 24) & 255);
C1904::f1904(1060144, 43, ($l2 + 112) & 0xFFFFFFFF, 1060128, 1060060);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
