<?php
namespace AstroPHP\Internal\Generated;
final class C1 {
public static function f1($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 128) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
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
$l4 = ((($l2 + 9) & 0xFFFFFFFF) + 3) & 0xFFFFFFFF;
$l5 = (($l2 + 64) & 0xFFFFFFFF) | 4;
$l6 = $l5;
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l7 = unpack('V', $__astroPHP_M, $t3)[1];
$l8 = ($l7 + 1) & 0xFFFFFFFF;
$l7 = __mul32($l7, 24);
$l9 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l7;
$l3 = $l8;
$l8 = $l9;
$l10 = ($l8 + 28) & 0xFFFFFFFF;
$t4 = $l0 + 4; $t5 = $l10; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l8 + 24; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l2 + 48; $t8 = unpack('V', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l8 + 16; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l2 + 40; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l8 + 8; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l2 + 32; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l8; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l2 + 24; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l2 + 60; $t19 = 0; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l2 + 52; $t21 = 0; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
C114::f114(($l2 + 104) & 0xFFFFFFFF, 4, 0, 1, 1);
$t22 = $l2 + 104; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = ((unpack('V', $__astroPHP_M, $t22)[1]) === 1);
if ($t23) { break 3; }
$t24 = $l2 + 108; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l8 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l2 + 112; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l9 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l9; $t27 = 1954047348; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l2 + 100; $t29 = 4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l2 + 96; $t31 = $l9; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l2 + 92; $t33 = $l8; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
do {
do {
$t34 = $l2 + 24; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = ((unpack('V', $__astroPHP_M, $t34)[1]) !== 4294967295);
if ($t35) { break 1; }
$l11 = 0;
break 2;
} while (false);
$t36 = $l2 + 28; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l11 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l2 + 32; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l8 = unpack('V', $__astroPHP_M, $t37)[1];
C114::f114(($l2 + 104) & 0xFFFFFFFF, $l8, 0, 1, 1);
$t38 = $l2 + 104; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = ((unpack('V', $__astroPHP_M, $t38)[1]) === 1);
if ($t39) { break 5; }
$t40 = $l2 + 112; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l9 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l2 + 108; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l12 = unpack('V', $__astroPHP_M, $t41)[1];
do {
do {
$t42 = $l8;
if ($t42) { break 1; }
$l8 = 0;
break 2;
} while (false);
do {
$t43 = ($l8 === 0);
if ($t43) { break 1; }
__copy($__astroPHP_M, $l9, $l11, $l8);
} while (false);
$l8 = $l8;
} while (false);
$l9 = $l9;
$l12 = $l12;
$l11 = 3;
} while (false);
$t44 = $l2 + 116; $t45 = $l8; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l2 + 112; $t47 = $l9; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l2 + 108; $t49 = $l12; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l2 + 104; $t51 = $l11; if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255);
C118::f118(($l2 + 64) & 0xFFFFFFFF, ($l2 + 52) & 0xFFFFFFFF, ($l2 + 92) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF);
do {
do {
do {
do {
$t52 = $l2 + 64; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$l8 = ord($__astroPHP_M[$t52]);
$t53 = $l8;
if ($t53 === 0) { break 4; } elseif ($t53 === 1) { break 4; } elseif ($t53 === 2) { break 4; } elseif ($t53 === 3) { break 2; } elseif ($t53 === 4) { break 3; } else { break 1; }
} while (false);
$t54 = ($l8 === 255);
if ($t54) { break 3; }
C119::f119($l6);
break 3;
} while (false);
C132::f132($l6);
C106::f106($l6);
break 2;
} while (false);
C105::f105($l5);
C121::f121($l5);
} while (false);
C114::f114(($l2 + 104) & 0xFFFFFFFF, 5, 0, 1, 1);
$t55 = $l2 + 104; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = ((unpack('V', $__astroPHP_M, $t55)[1]) === 1);
if ($t56) { break 5; }
$t57 = $l2 + 108; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l9 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = $l2 + 112; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l8 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = 0 + 1060048; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$t60 = $l8 + 4; $t61 = ord($__astroPHP_M[$t59]); if ($t60 < 0 || $t60 + 1 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255);
$t62 = 0 + 1060044; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$t63 = $l8; $t64 = unpack('V', $__astroPHP_M, $t62)[1]; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l2 + 100; $t66 = 5; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l2 + 96; $t68 = $l8; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l2 + 92; $t70 = $l9; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l2 + 36; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = $l2 + 120; $t73 = unpack('V', $__astroPHP_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroPHP_N) __oob($t72);
__st64($__astroPHP_M, $t72, $t73);
$t74 = $l2 + 112; $t75 = 0; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
__st64($__astroPHP_M, $t74, $t75);
$t76 = $l2 + 104; $t77 = 2; if ($t76 < 0 || $t76 + 1 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255);
C118::f118(($l2 + 64) & 0xFFFFFFFF, ($l2 + 52) & 0xFFFFFFFF, ($l2 + 92) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF);
do {
do {
do {
do {
$t78 = $l2 + 64; if ($t78 < 0 || $t78 + 1 > $__astroPHP_N) __oob($t78);
$l8 = ord($__astroPHP_M[$t78]);
$t79 = $l8;
if ($t79 === 0) { break 4; } elseif ($t79 === 1) { break 4; } elseif ($t79 === 2) { break 4; } elseif ($t79 === 3) { break 2; } elseif ($t79 === 4) { break 3; } else { break 1; }
} while (false);
$t80 = ($l8 === 255);
if ($t80) { break 3; }
C119::f119($l6);
break 3;
} while (false);
C132::f132($l6);
C106::f106($l6);
break 2;
} while (false);
C105::f105($l5);
C121::f121($l5);
} while (false);
C114::f114(($l2 + 104) & 0xFFFFFFFF, 3, 0, 1, 1);
$t81 = $l2 + 104; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$t82 = ((unpack('V', $__astroPHP_M, $t81)[1]) === 1);
if ($t82) { break 6; }
$t83 = $l2 + 108; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l9 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = $l2 + 112; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l8 = unpack('V', $__astroPHP_M, $t84)[1];
$t85 = 0 + 1060051; if ($t85 < 0 || $t85 + 1 > $__astroPHP_N) __oob($t85);
$t86 = $l8 + 2; $t87 = ord($__astroPHP_M[$t85]); if ($t86 < 0 || $t86 + 1 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255);
$t88 = 0 + 1060049; if ($t88 < 0 || $t88 + 2 > $__astroPHP_N) __oob($t88);
$t89 = $l8; $t90 = (ord($__astroPHP_M[$t88]) | (ord($__astroPHP_M[$t88 + 1]) << 8)); if ($t89 < 0 || $t89 + 2 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255);
$t91 = $l2 + 100; $t92 = 3; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l2 + 96; $t94 = $l8; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l2 + 92; $t96 = $l9; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l2 + 40; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$t98 = $l2 + 120; $t99 = unpack('V', $__astroPHP_M, $t97)[1]; if ($t98 < 0 || $t98 + 8 > $__astroPHP_N) __oob($t98);
__st64($__astroPHP_M, $t98, $t99);
$t100 = $l2 + 112; $t101 = 0; if ($t100 < 0 || $t100 + 8 > $__astroPHP_N) __oob($t100);
__st64($__astroPHP_M, $t100, $t101);
$t102 = $l2 + 104; $t103 = 2; if ($t102 < 0 || $t102 + 1 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255);
C118::f118(($l2 + 64) & 0xFFFFFFFF, ($l2 + 52) & 0xFFFFFFFF, ($l2 + 92) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF);
do {
do {
do {
do {
$t104 = $l2 + 64; if ($t104 < 0 || $t104 + 1 > $__astroPHP_N) __oob($t104);
$l8 = ord($__astroPHP_M[$t104]);
$t105 = $l8;
if ($t105 === 0) { break 4; } elseif ($t105 === 1) { break 4; } elseif ($t105 === 2) { break 4; } elseif ($t105 === 3) { break 2; } elseif ($t105 === 4) { break 3; } else { break 1; }
} while (false);
$t106 = ($l8 === 255);
if ($t106) { break 3; }
C119::f119($l6);
break 3;
} while (false);
C132::f132($l6);
C106::f106($l6);
break 2;
} while (false);
C105::f105($l5);
C121::f121($l5);
} while (false);
C114::f114(($l2 + 104) & 0xFFFFFFFF, 4, 0, 1, 1);
$t107 = $l2 + 104; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$t108 = ((unpack('V', $__astroPHP_M, $t107)[1]) === 1);
if ($t108) { break 7; }
$t109 = $l2 + 108; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$l8 = unpack('V', $__astroPHP_M, $t109)[1];
$t110 = $l2 + 112; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$l9 = unpack('V', $__astroPHP_M, $t110)[1];
$t111 = $l9; $t112 = 1701734764; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$__astroPHP_M[$t111] = chr($t112 & 255); $__astroPHP_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroPHP_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroPHP_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l2 + 96; $t114 = $l9; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255); $__astroPHP_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroPHP_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroPHP_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l2 + 92; $t116 = $l8; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255); $__astroPHP_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroPHP_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroPHP_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l2 + 100; $t118 = 4; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255); $__astroPHP_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroPHP_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroPHP_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l2 + 44; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$t120 = $l2 + 120; $t121 = unpack('V', $__astroPHP_M, $t119)[1]; if ($t120 < 0 || $t120 + 8 > $__astroPHP_N) __oob($t120);
__st64($__astroPHP_M, $t120, $t121);
$t122 = $l2 + 112; $t123 = 0; if ($t122 < 0 || $t122 + 8 > $__astroPHP_N) __oob($t122);
__st64($__astroPHP_M, $t122, $t123);
$t124 = $l2 + 104; $t125 = 2; if ($t124 < 0 || $t124 + 1 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255);
C118::f118(($l2 + 64) & 0xFFFFFFFF, ($l2 + 52) & 0xFFFFFFFF, ($l2 + 92) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF);
do {
do {
do {
do {
$t126 = $l2 + 64; if ($t126 < 0 || $t126 + 1 > $__astroPHP_N) __oob($t126);
$l8 = ord($__astroPHP_M[$t126]);
$t127 = $l8;
if ($t127 === 0) { break 4; } elseif ($t127 === 1) { break 4; } elseif ($t127 === 2) { break 4; } elseif ($t127 === 3) { break 2; } elseif ($t127 === 4) { break 3; } else { break 1; }
} while (false);
$t128 = ($l8 === 255);
if ($t128) { break 3; }
C119::f119($l6);
break 3;
} while (false);
C132::f132($l6);
C106::f106($l6);
break 2;
} while (false);
C105::f105($l5);
C121::f121($l5);
} while (false);
C114::f114(($l2 + 104) & 0xFFFFFFFF, 6, 0, 1, 1);
$t129 = $l2 + 104; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$t130 = ((unpack('V', $__astroPHP_M, $t129)[1]) === 1);
if ($t130) { break 8; }
$t131 = $l2 + 108; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$l9 = unpack('V', $__astroPHP_M, $t131)[1];
$t132 = $l2 + 112; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$l8 = unpack('V', $__astroPHP_M, $t132)[1];
$t133 = 0 + 1060056; if ($t133 < 0 || $t133 + 2 > $__astroPHP_N) __oob($t133);
$t134 = $l8 + 4; $t135 = (ord($__astroPHP_M[$t133]) | (ord($__astroPHP_M[$t133 + 1]) << 8)); if ($t134 < 0 || $t134 + 2 > $__astroPHP_N) __oob($t134);
$__astroPHP_M[$t134] = chr($t135 & 255); $__astroPHP_M[$t134 + 1] = chr(($t135 >> 8) & 255);
$t136 = 0 + 1060052; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$t137 = $l8; $t138 = unpack('V', $__astroPHP_M, $t136)[1]; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$__astroPHP_M[$t137] = chr($t138 & 255); $__astroPHP_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroPHP_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroPHP_M[$t137 + 3] = chr(($t138 >> 24) & 255);
$t139 = $l2 + 100; $t140 = 6; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$__astroPHP_M[$t139] = chr($t140 & 255); $__astroPHP_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroPHP_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroPHP_M[$t139 + 3] = chr(($t140 >> 24) & 255);
$t141 = $l2 + 96; $t142 = $l8; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$__astroPHP_M[$t141] = chr($t142 & 255); $__astroPHP_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroPHP_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroPHP_M[$t141 + 3] = chr(($t142 >> 24) & 255);
$t143 = $l2 + 92; $t144 = $l9; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$__astroPHP_M[$t143] = chr($t144 & 255); $__astroPHP_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroPHP_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroPHP_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$t145 = $l2 + 48; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$t146 = $l2 + 120; $t147 = unpack('V', $__astroPHP_M, $t145)[1]; if ($t146 < 0 || $t146 + 8 > $__astroPHP_N) __oob($t146);
__st64($__astroPHP_M, $t146, $t147);
$t148 = $l2 + 112; $t149 = 0; if ($t148 < 0 || $t148 + 8 > $__astroPHP_N) __oob($t148);
__st64($__astroPHP_M, $t148, $t149);
$t150 = $l2 + 104; $t151 = 2; if ($t150 < 0 || $t150 + 1 > $__astroPHP_N) __oob($t150);
$__astroPHP_M[$t150] = chr($t151 & 255);
C118::f118(($l2 + 64) & 0xFFFFFFFF, ($l2 + 52) & 0xFFFFFFFF, ($l2 + 92) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF);
do {
do {
do {
do {
$t152 = $l2 + 64; if ($t152 < 0 || $t152 + 1 > $__astroPHP_N) __oob($t152);
$l8 = ord($__astroPHP_M[$t152]);
$t153 = $l8;
if ($t153 === 0) { break 4; } elseif ($t153 === 1) { break 4; } elseif ($t153 === 2) { break 4; } elseif ($t153 === 3) { break 2; } elseif ($t153 === 4) { break 3; } else { break 1; }
} while (false);
$t154 = ($l8 === 255);
if ($t154) { break 3; }
C119::f119($l6);
break 3;
} while (false);
C132::f132($l6);
C106::f106($l6);
break 2;
} while (false);
C105::f105($l5);
C121::f121($l5);
} while (false);
$t155 = $l2 + 60; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$t156 = $l4 + 8; $t157 = unpack('V', $__astroPHP_M, $t155)[1]; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$__astroPHP_M[$t156] = chr($t157 & 255); $__astroPHP_M[$t156 + 1] = chr(($t157 >> 8) & 255); $__astroPHP_M[$t156 + 2] = chr(($t157 >> 16) & 255); $__astroPHP_M[$t156 + 3] = chr(($t157 >> 24) & 255);
$t158 = $l2 + 52; if ($t158 < 0 || $t158 + 8 > $__astroPHP_N) __oob($t158);
$t159 = $l4; $t160 = unpack('P', $__astroPHP_M, $t158)[1]; if ($t159 < 0 || $t159 + 8 > $__astroPHP_N) __oob($t159);
__st64($__astroPHP_M, $t159, $t160);
do {
$t161 = $l2 + 24; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$t162 = ((unpack('V', $__astroPHP_M, $t161)[1]) === 4294967295);
if ($t162) { break 1; }
C132::f132(($l2 + 24) & 0xFFFFFFFF);
C106::f106(($l2 + 24) & 0xFFFFFFFF);
} while (false);
$t163 = $l1 + 4; $t164 = $l3; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$__astroPHP_M[$t163] = chr($t164 & 255); $__astroPHP_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroPHP_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroPHP_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = $l1 + 8; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$l8 = ((unpack('V', $__astroPHP_M, $t165)[1]) + $l7) & 0xFFFFFFFF;
$t166 = $l8; $t167 = 5; if ($t166 < 0 || $t166 + 1 > $__astroPHP_N) __oob($t166);
$__astroPHP_M[$t166] = chr($t167 & 255);
$t168 = $l2 + 9; if ($t168 < 0 || $t168 + 8 > $__astroPHP_N) __oob($t168);
$t169 = (($l8 + 1) & 0xFFFFFFFF); $t170 = unpack('P', $__astroPHP_M, $t168)[1]; if ($t169 < 0 || $t169 + 8 > $__astroPHP_N) __oob($t169);
__st64($__astroPHP_M, $t169, $t170);
$t171 = $l2 + 16; if ($t171 < 0 || $t171 + 8 > $__astroPHP_N) __oob($t171);
$t172 = (($l8 + 8) & 0xFFFFFFFF); $t173 = unpack('P', $__astroPHP_M, $t171)[1]; if ($t172 < 0 || $t172 + 8 > $__astroPHP_N) __oob($t172);
__st64($__astroPHP_M, $t172, $t173);
$l8 = ($l3 + 1) & 0xFFFFFFFF;
$l7 = ($l7 + 24) & 0xFFFFFFFF;
$l9 = $l10;
$t174 = $l0 + 12; if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$t175 = ($l10 !== (unpack('V', $__astroPHP_M, $t174)[1]));
if ($t175) { continue 1; }
break;
}
} while (false);
$t176 = $l0 + 8; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$l8 = unpack('V', $__astroPHP_M, $t176)[1];
$t177 = $l0; if ($t177 < 0 || $t177 + 4 > $__astroPHP_N) __oob($t177);
$t178 = $l2 + 28; $t179 = unpack('V', $__astroPHP_M, $t177)[1]; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$__astroPHP_M[$t178] = chr($t179 & 255); $__astroPHP_M[$t178 + 1] = chr(($t179 >> 8) & 255); $__astroPHP_M[$t178 + 2] = chr(($t179 >> 16) & 255); $__astroPHP_M[$t178 + 3] = chr(($t179 >> 24) & 255);
$t180 = $l2 + 24; $t181 = $l8; if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$__astroPHP_M[$t180] = chr($t181 & 255); $__astroPHP_M[$t180 + 1] = chr(($t181 >> 8) & 255); $__astroPHP_M[$t180 + 2] = chr(($t181 >> 16) & 255); $__astroPHP_M[$t180 + 3] = chr(($t181 >> 24) & 255);
C112::f112(($l2 + 24) & 0xFFFFFFFF, 4, 28);
$t182 = $l1; if ($t182 < 0 || $t182 + 4 > $__astroPHP_N) __oob($t182);
$t183 = $l1 + 4; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$t184 = (unpack('V', $__astroPHP_M, $t182)[1]); $t185 = unpack('V', $__astroPHP_M, $t183)[1]; if ($t184 < 0 || $t184 + 4 > $__astroPHP_N) __oob($t184);
$__astroPHP_M[$t184] = chr($t185 & 255); $__astroPHP_M[$t184 + 1] = chr(($t185 >> 8) & 255); $__astroPHP_M[$t184 + 2] = chr(($t185 >> 16) & 255); $__astroPHP_M[$t184 + 3] = chr(($t185 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 128) & 0xFFFFFFFF;
return;
} while (false);
$t186 = $l2 + 108; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
$t187 = $l2 + 112; if ($t187 < 0 || $t187 + 4 > $__astroPHP_N) __oob($t187);
C1851::f1851(unpack('V', $__astroPHP_M, $t186)[1], unpack('V', $__astroPHP_M, $t187)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t188 = $l2 + 108; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$t189 = $l2 + 112; if ($t189 < 0 || $t189 + 4 > $__astroPHP_N) __oob($t189);
C1851::f1851(unpack('V', $__astroPHP_M, $t188)[1], unpack('V', $__astroPHP_M, $t189)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t190 = $l2 + 108; if ($t190 < 0 || $t190 + 4 > $__astroPHP_N) __oob($t190);
$t191 = $l2 + 112; if ($t191 < 0 || $t191 + 4 > $__astroPHP_N) __oob($t191);
C1851::f1851(unpack('V', $__astroPHP_M, $t190)[1], unpack('V', $__astroPHP_M, $t191)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t192 = $l2 + 108; if ($t192 < 0 || $t192 + 4 > $__astroPHP_N) __oob($t192);
$t193 = $l2 + 112; if ($t193 < 0 || $t193 + 4 > $__astroPHP_N) __oob($t193);
C1851::f1851(unpack('V', $__astroPHP_M, $t192)[1], unpack('V', $__astroPHP_M, $t193)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t194 = $l2 + 108; if ($t194 < 0 || $t194 + 4 > $__astroPHP_N) __oob($t194);
$t195 = $l2 + 112; if ($t195 < 0 || $t195 + 4 > $__astroPHP_N) __oob($t195);
C1851::f1851(unpack('V', $__astroPHP_M, $t194)[1], unpack('V', $__astroPHP_M, $t195)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t196 = $l2 + 108; if ($t196 < 0 || $t196 + 4 > $__astroPHP_N) __oob($t196);
$t197 = $l2 + 112; if ($t197 < 0 || $t197 + 4 > $__astroPHP_N) __oob($t197);
C1851::f1851(unpack('V', $__astroPHP_M, $t196)[1], unpack('V', $__astroPHP_M, $t197)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
