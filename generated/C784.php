<?php
namespace AstroPHP\Internal\Generated;
final class C784 {
public static function f784($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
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
$l1 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l14 = unpack('P', $__astroPHP_M, $t0)[1];
do {
$t1 = $l0 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$t2 = (((((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF)) & 255) === 109);
if ($t2) { break 1; }
C149::f149($l0, 109);
} while (false);
$t3 = $l0 + 292; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l0 + 548; $t5 = unpack('V', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
C151::f151(($l1 + 16) & 0xFFFFFFFF, $l0);
$t6 = $l1 + 16; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l15 = unpack('P', $__astroPHP_M, $t6)[1];
$t7 = $l1 + 24; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l16 = unpack('P', $__astroPHP_M, $t7)[1];
$t8 = $l0 + 296; $t9 = $l16; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = $l0 + 288; $t11 = $l15; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
do {
do {
do {
$t12 = (((($l16 & 0xFFFFFFFF)) & 255) + 4294967258) & 0xFFFFFFFF;
if ($t12 === 0) { break 1; } elseif ($t12 === 1) { break 2; } elseif ($t12 === 2) { break 2; } elseif ($t12 === 3) { break 2; } elseif ($t12 === 4) { break 2; } elseif ($t12 === 5) { break 2; } elseif ($t12 === 6) { break 2; } elseif ($t12 === 7) { break 2; } elseif ($t12 === 8) { break 2; } elseif ($t12 === 9) { break 2; } elseif ($t12 === 10) { break 2; } elseif ($t12 === 11) { break 2; } elseif ($t12 === 12) { break 2; } elseif ($t12 === 13) { break 2; } elseif ($t12 === 14) { break 1; } else { break 2; }
} while (false);
$t13 = (($l16 & 65536) === 0);
if ($t13) { break 2; }
} while (false);
$t14 = C793::f793(($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
$l2 = $t14;
do {
$t15 = $l0 + 328; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l3 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l0 + 320; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = ($l3 !== (unpack('V', $__astroPHP_M, $t16)[1]));
if ($t17) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t18 = $l0 + 324; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = (((unpack('V', $__astroPHP_M, $t18)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t20 = $l2; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 328; $t22 = ($l3 + 1) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
} while (false);
$t23 = $l0 + 288; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l0 + 296; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
C468::f468(($l1 + 8) & 0xFFFFFFFF, $l0, unpack('P', $__astroPHP_M, $t23)[1], unpack('P', $__astroPHP_M, $t24)[1]);
$t25 = $l0 + 288; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$l16 = unpack('P', $__astroPHP_M, $t25)[1];
$l4 = ($l16 & 0xFFFFFFFF);
$t26 = $l1 + 12; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l3 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = $l1 + 8; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l5 = unpack('V', $__astroPHP_M, $t27)[1];
do {
$t28 = $l0 + 296; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$t29 = (((((((unpack('P', $__astroPHP_M, $t28)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t29) { break 1; }
$t30 = $l0 + 298; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$t31 = (((ord($__astroPHP_M[$t30])) & 1) === 0);
if ($t31) { break 1; }
C150::f150($l0, $l4, ((__shru64($l16, 32)) & 0xFFFFFFFF));
} while (false);
$t32 = $l0 + 292; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l0 + 548; $t34 = unpack('V', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
C151::f151(($l1 + 16) & 0xFFFFFFFF, $l0);
$t35 = $l1 + 16; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$l16 = unpack('P', $__astroPHP_M, $t35)[1];
$t36 = $l1 + 24; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
$t37 = $l0 + 296; $t38 = unpack('P', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
$t39 = $l0 + 288; $t40 = $l16; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$t41 = $l0 + 548; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l6 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = C249::f249($l5, $l3);
$l7 = $t42;
do {
$t43 = $l0 + 296; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$t44 = ((ord($__astroPHP_M[$t43])) === 99);
if ($t44) { break 1; }
C149::f149($l0, 99);
} while (false);
$t45 = $l0 + 292; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = $l0 + 548; $t47 = unpack('V', $__astroPHP_M, $t45)[1]; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
C151::f151(($l1 + 16) & 0xFFFFFFFF, $l0);
$t48 = $l1 + 16; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
$l16 = unpack('P', $__astroPHP_M, $t48)[1];
$t49 = $l1 + 24; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$l15 = unpack('P', $__astroPHP_M, $t49)[1];
$t50 = $l0 + 296; $t51 = $l15; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
__st64($__astroPHP_M, $t50, $t51);
$t52 = $l0 + 288; $t53 = $l16; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
do {
do {
do {
$t54 = (((($l15 & 0xFFFFFFFF)) & 255) === 109);
if ($t54) { break 1; }
C177::f177($l1, $l0, 1);
$t55 = $l1 + 4; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l2 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = $l1; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$l8 = ord($__astroPHP_M[$t56]);
break 2;
} while (false);
C794::f794(($l1 + 16) & 0xFFFFFFFF, $l0);
do {
do {
$t57 = $l0 + 544; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l9 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = $l9 + 8; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l8 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = $l8 + 16; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l10 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = ($l10 >= 28);
if ($t60) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l2 = 0;
$l10 = (($l10 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t61 = $l8; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = ($l10 < (unpack('V', $__astroPHP_M, $t61)[1]));
if ($t62) { break 1; }
$t63 = $l8 + 16; $t64 = $l10; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$l2 = $l10;
} while (false);
$l8 = $l2;
$l2 = $l8;
do {
$t65 = $l8;
if ($t65) { break 1; }
$t66 = C1786::f1786($l9, 4, 28);
$l2 = $t66;
} while (false);
$l2 = $l2;
$t67 = ($l2 === 0);
if ($t67) { break 2; }
$t68 = $l1 + 40; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$t69 = $l2 + 24; $t70 = unpack('V', $__astroPHP_M, $t68)[1]; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l1 + 32; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
$t72 = $l2 + 16; $t73 = unpack('P', $__astroPHP_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroPHP_N) __oob($t72);
__st64($__astroPHP_M, $t72, $t73);
$t74 = $l1 + 24; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
$t75 = $l2 + 8; $t76 = unpack('P', $__astroPHP_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
__st64($__astroPHP_M, $t75, $t76);
$t77 = $l1 + 16; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
$t78 = $l2; $t79 = unpack('P', $__astroPHP_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
__st64($__astroPHP_M, $t78, $t79);
$l2 = $l2;
$l8 = 23;
} while (false);
$l9 = $l8;
$l11 = $l2;
$t80 = $l0 + 548; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l12 = unpack('V', $__astroPHP_M, $t80)[1];
do {
do {
$t81 = $l0 + 544; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l8 = unpack('V', $__astroPHP_M, $t81)[1];
$t82 = $l8 + 8; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l10 = unpack('V', $__astroPHP_M, $t82)[1];
$t83 = $l10 + 16; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l13 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = ($l13 >= 24);
if ($t84) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l2 = 0;
$l13 = (($l13 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t85 = $l10; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$t86 = ($l13 < (unpack('V', $__astroPHP_M, $t85)[1]));
if ($t86) { break 1; }
$t87 = $l10 + 16; $t88 = $l13; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255); $__astroPHP_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroPHP_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroPHP_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$l2 = $l13;
} while (false);
$l10 = $l2;
$l2 = $l10;
do {
$t89 = $l10;
if ($t89) { break 1; }
$t90 = C1786::f1786($l8, 4, 24);
$l2 = $t90;
} while (false);
$l2 = $l2;
$t91 = ($l2 === 0);
if ($t91) { break 1; }
$t92 = $l2 + 20; $t93 = 4294967295; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l2 + 16; $t95 = $l7; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l2 + 12; $t97 = $l3; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l2 + 8; $t99 = $l5; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l2 + 4; $t101 = $l6; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l2; $t103 = $l4; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
do {
do {
$t104 = $l8 + 8; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$l5 = unpack('V', $__astroPHP_M, $t104)[1];
$t105 = $l5 + 16; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$l10 = unpack('V', $__astroPHP_M, $t105)[1];
$t106 = ($l10 >= 32);
if ($t106) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 0;
$l10 = (($l10 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t107 = $l5; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$t108 = ($l10 < (unpack('V', $__astroPHP_M, $t107)[1]));
if ($t108) { break 1; }
$t109 = $l5 + 16; $t110 = $l10; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$__astroPHP_M[$t109] = chr($t110 & 255); $__astroPHP_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroPHP_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroPHP_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$l3 = $l10;
} while (false);
$l5 = $l3;
$l3 = $l5;
do {
$t111 = $l5;
if ($t111) { break 1; }
$t112 = C1786::f1786($l8, 4, 32);
$l3 = $t112;
} while (false);
$l3 = $l3;
$t113 = ($l3 === 0);
if ($t113) { break 1; }
$t114 = $l3 + 24; $t115 = 4294967295; if ($t114 < 0 || $t114 + 8 > $__astroPHP_N) __oob($t114);
__st64($__astroPHP_M, $t114, $t115);
$t116 = $l3 + 20; $t117 = $l11; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255); $__astroPHP_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroPHP_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroPHP_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l3 + 16; $t119 = $l9; if ($t118 < 0 || $t118 + 1 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255);
$t120 = $l3 + 12; $t121 = $l2; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255); $__astroPHP_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroPHP_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroPHP_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l3 + 8; $t123 = 64; if ($t122 < 0 || $t122 + 1 > $__astroPHP_N) __oob($t122);
$__astroPHP_M[$t122] = chr($t123 & 255);
$t124 = $l3 + 4; $t125 = $l12; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255); $__astroPHP_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroPHP_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroPHP_M[$t124 + 3] = chr(($t125 >> 24) & 255);
$t126 = $l3; $t127 = $l4; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255); $__astroPHP_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroPHP_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroPHP_M[$t126 + 3] = chr(($t127 >> 24) & 255);
do {
do {
$t128 = $l0 + 544; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$l4 = unpack('V', $__astroPHP_M, $t128)[1];
$t129 = $l4 + 8; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$l5 = unpack('V', $__astroPHP_M, $t129)[1];
$t130 = $l5 + 16; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$l8 = unpack('V', $__astroPHP_M, $t130)[1];
$t131 = ($l8 >= 8);
if ($t131) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l2 = 0;
$l8 = (($l8 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t132 = $l5; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$t133 = ($l8 < (unpack('V', $__astroPHP_M, $t132)[1]));
if ($t133) { break 1; }
$t134 = $l5 + 16; $t135 = $l8; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$__astroPHP_M[$t134] = chr($t135 & 255); $__astroPHP_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroPHP_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroPHP_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$l2 = $l8;
} while (false);
$l5 = $l2;
$l2 = $l5;
do {
$t136 = $l5;
if ($t136) { break 1; }
$t137 = C1786::f1786($l4, 4, 8);
$l2 = $t137;
} while (false);
$l2 = $l2;
$t138 = ($l2 === 0);
if ($t138) { break 1; }
$t139 = $l2 + 4; $t140 = $l3; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$__astroPHP_M[$t139] = chr($t140 & 255); $__astroPHP_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroPHP_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroPHP_M[$t139 + 3] = chr(($t140 >> 24) & 255);
$t141 = $l2; $t142 = 0; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$__astroPHP_M[$t141] = chr($t142 & 255); $__astroPHP_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroPHP_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroPHP_M[$t141 + 3] = chr(($t142 >> 24) & 255);
do {
$t143 = $l0 + 296; if ($t143 < 0 || $t143 + 8 > $__astroPHP_N) __oob($t143);
$t144 = (((((unpack('P', $__astroPHP_M, $t143)[1]) & 0xFFFFFFFF)) & 255) !== 100);
if ($t144) { break 1; }
$t145 = $l0 + 288; if ($t145 < 0 || $t145 + 8 > $__astroPHP_N) __oob($t145);
$t146 = $l0 + 548; $t147 = __shru64((unpack('P', $__astroPHP_M, $t145)[1]), 32); if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$__astroPHP_M[$t146] = chr($t147 & 255); $__astroPHP_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroPHP_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroPHP_M[$t146 + 3] = chr(($t147 >> 24) & 255);
C151::f151(($l1 + 16) & 0xFFFFFFFF, $l0);
$t148 = $l1 + 16; if ($t148 < 0 || $t148 + 8 > $__astroPHP_N) __oob($t148);
$l16 = unpack('P', $__astroPHP_M, $t148)[1];
$t149 = $l1 + 24; if ($t149 < 0 || $t149 + 8 > $__astroPHP_N) __oob($t149);
$t150 = $l0 + 296; $t151 = unpack('P', $__astroPHP_M, $t149)[1]; if ($t150 < 0 || $t150 + 8 > $__astroPHP_N) __oob($t150);
__st64($__astroPHP_M, $t150, $t151);
$t152 = $l0 + 288; $t153 = $l16; if ($t152 < 0 || $t152 + 8 > $__astroPHP_N) __oob($t152);
__st64($__astroPHP_M, $t152, $t153);
} while (false);
do {
$t154 = $l0 + 296; if ($t154 < 0 || $t154 + 1 > $__astroPHP_N) __oob($t154);
$t155 = ((ord($__astroPHP_M[$t154])) === 132);
if ($t155) { break 1; }
C149::f149($l0, 132);
} while (false);
$t156 = $l0 + 292; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$t157 = $l0 + 548; $t158 = unpack('V', $__astroPHP_M, $t156)[1]; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$__astroPHP_M[$t157] = chr($t158 & 255); $__astroPHP_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroPHP_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroPHP_M[$t157 + 3] = chr(($t158 >> 24) & 255);
C151::f151(($l1 + 16) & 0xFFFFFFFF, $l0);
$t159 = $l1 + 16; if ($t159 < 0 || $t159 + 8 > $__astroPHP_N) __oob($t159);
$l16 = unpack('P', $__astroPHP_M, $t159)[1];
$t160 = $l1 + 24; if ($t160 < 0 || $t160 + 8 > $__astroPHP_N) __oob($t160);
$t161 = $l0 + 296; $t162 = unpack('P', $__astroPHP_M, $t160)[1]; if ($t161 < 0 || $t161 + 8 > $__astroPHP_N) __oob($t161);
__st64($__astroPHP_M, $t161, $t162);
$t163 = $l0 + 288; $t164 = $l16; if ($t163 < 0 || $t163 + 8 > $__astroPHP_N) __oob($t163);
__st64($__astroPHP_M, $t163, $t164);
$t165 = $l0 + 548; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$l5 = unpack('V', $__astroPHP_M, $t165)[1];
do {
do {
$t166 = $l0 + 544; if ($t166 < 0 || $t166 + 4 > $__astroPHP_N) __oob($t166);
$l10 = unpack('V', $__astroPHP_M, $t166)[1];
$t167 = $l10 + 8; if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
$l3 = unpack('V', $__astroPHP_M, $t167)[1];
$t168 = $l3 + 16; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$l8 = unpack('V', $__astroPHP_M, $t168)[1];
$t169 = ($l8 >= 28);
if ($t169) { break 1; }
$l0 = 0;
break 2;
} while (false);
$l0 = 0;
$l8 = (($l8 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t170 = $l3; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$t171 = ($l8 < (unpack('V', $__astroPHP_M, $t170)[1]));
if ($t171) { break 1; }
$t172 = $l3 + 16; $t173 = $l8; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$__astroPHP_M[$t172] = chr($t173 & 255); $__astroPHP_M[$t172 + 1] = chr(($t173 >> 8) & 255); $__astroPHP_M[$t172 + 2] = chr(($t173 >> 16) & 255); $__astroPHP_M[$t172 + 3] = chr(($t173 >> 24) & 255);
$l0 = $l8;
} while (false);
$l3 = $l0;
$l0 = $l3;
do {
$t174 = $l3;
if ($t174) { break 1; }
$t175 = C1786::f1786($l10, 4, 28);
$l0 = $t175;
} while (false);
$l0 = $l0;
$t176 = ($l0 === 0);
if ($t176) { break 1; }
$t177 = $l0 + 24; $t178 = 4294967295; if ($t177 < 0 || $t177 + 4 > $__astroPHP_N) __oob($t177);
$__astroPHP_M[$t177] = chr($t178 & 255); $__astroPHP_M[$t177 + 1] = chr(($t178 >> 8) & 255); $__astroPHP_M[$t177 + 2] = chr(($t178 >> 16) & 255); $__astroPHP_M[$t177 + 3] = chr(($t178 >> 24) & 255);
$t179 = $l0 + 20; $t180 = $l4; if ($t179 < 0 || $t179 + 4 > $__astroPHP_N) __oob($t179);
$__astroPHP_M[$t179] = chr($t180 & 255); $__astroPHP_M[$t179 + 1] = chr(($t180 >> 8) & 255); $__astroPHP_M[$t179 + 2] = chr(($t180 >> 16) & 255); $__astroPHP_M[$t179 + 3] = chr(($t180 >> 24) & 255);
$t181 = $l0 + 12; $t182 = 4294967297; if ($t181 < 0 || $t181 + 8 > $__astroPHP_N) __oob($t181);
__st64($__astroPHP_M, $t181, $t182);
$t183 = $l0 + 8; $t184 = $l2; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$__astroPHP_M[$t183] = chr($t184 & 255); $__astroPHP_M[$t183 + 1] = chr(($t184 >> 8) & 255); $__astroPHP_M[$t183 + 2] = chr(($t184 >> 16) & 255); $__astroPHP_M[$t183 + 3] = chr(($t184 >> 24) & 255);
$t185 = $l0 + 4; $t186 = $l5; if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$__astroPHP_M[$t185] = chr($t186 & 255); $__astroPHP_M[$t185 + 1] = chr(($t186 >> 8) & 255); $__astroPHP_M[$t185 + 2] = chr(($t186 >> 16) & 255); $__astroPHP_M[$t185 + 3] = chr(($t186 >> 24) & 255);
$t187 = $l0; $t188 = $l14; if ($t187 < 0 || $t187 + 4 > $__astroPHP_N) __oob($t187);
$__astroPHP_M[$t187] = chr($t188 & 255); $__astroPHP_M[$t187 + 1] = chr(($t188 >> 8) & 255); $__astroPHP_M[$t187 + 2] = chr(($t188 >> 16) & 255); $__astroPHP_M[$t187 + 3] = chr(($t188 >> 24) & 255);
$__astroPHP_G0 = ($l1 + 48) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
