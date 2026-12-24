<?php
namespace AstroPHP\Internal\Generated;
final class C239 {
public static function f239($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l9 = unpack('P', $__astroPHP_M, $t0)[1];
$l3 = ($l9 & 0xFFFFFFFF);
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
do {
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l4 = ((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF);
$t2 = (($l4 & 255) + 4294967243) & 0xFFFFFFFF;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 13; } elseif ($t2 === 3) { break 13; } elseif ($t2 === 4) { break 13; } elseif ($t2 === 5) { break 13; } elseif ($t2 === 6) { break 13; } elseif ($t2 === 7) { break 13; } elseif ($t2 === 8) { break 13; } elseif ($t2 === 9) { break 13; } elseif ($t2 === 10) { break 3; } elseif ($t2 === 11) { break 13; } elseif ($t2 === 12) { break 13; } elseif ($t2 === 13) { break 13; } elseif ($t2 === 14) { break 4; } elseif ($t2 === 15) { break 5; } elseif ($t2 === 16) { break 13; } elseif ($t2 === 17) { break 6; } elseif ($t2 === 18) { break 7; } elseif ($t2 === 19) { break 13; } elseif ($t2 === 20) { break 8; } elseif ($t2 === 21) { break 13; } elseif ($t2 === 22) { break 13; } elseif ($t2 === 23) { break 9; } elseif ($t2 === 24) { break 13; } elseif ($t2 === 25) { break 10; } elseif ($t2 === 26) { break 13; } elseif ($t2 === 27) { break 13; } elseif ($t2 === 28) { break 13; } elseif ($t2 === 29) { break 13; } elseif ($t2 === 30) { break 13; } elseif ($t2 === 31) { break 13; } elseif ($t2 === 32) { break 13; } elseif ($t2 === 33) { break 13; } elseif ($t2 === 34) { break 13; } elseif ($t2 === 35) { break 13; } elseif ($t2 === 36) { break 13; } elseif ($t2 === 37) { break 13; } elseif ($t2 === 38) { break 11; } else { break 13; }
} while (false);
do {
$t3 = (((($l4 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t3) { break 1; }
$t4 = $l1 + 298; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = (((ord($__astroPHP_M[$t4])) & 1) === 0);
if ($t5) { break 1; }
C150::f150($l1, $l3, ((__shru64($l9, 32)) & 0xFFFFFFFF));
} while (false);
$t6 = $l1 + 292; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l1 + 548; $t8 = unpack('V', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t9 = $l2 + 16; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l9 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = $l2 + 24; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$t11 = $l1 + 296; $t12 = unpack('P', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$t13 = $l1 + 288; $t14 = $l9; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l1 + 548; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l5 = unpack('V', $__astroPHP_M, $t15)[1];
do {
do {
$t16 = $l1 + 544; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l6 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l6 + 8; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l7 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l7 + 16; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l8 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = ($l8 >= 12);
if ($t19) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l8 = (($l8 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t20 = $l7; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = ($l8 < (unpack('V', $__astroPHP_M, $t20)[1]));
if ($t21) { break 1; }
$t22 = $l7 + 16; $t23 = $l8; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$l4 = $l8;
} while (false);
$l7 = $l4;
$l4 = $l7;
do {
$t24 = $l7;
if ($t24) { break 1; }
$t25 = C1786::f1786($l6, 4, 12);
$l4 = $t25;
} while (false);
$l4 = $l4;
$t26 = ($l4 === 0);
if ($t26) { break 14; }
$l4 = $l4;
$l7 = $l5;
$l5 = 0;
break 11;
} while (false);
do {
$t27 = (((($l4 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t27) { break 1; }
$t28 = $l1 + 298; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$t29 = (((ord($__astroPHP_M[$t28])) & 1) === 0);
if ($t29) { break 1; }
C150::f150($l1, $l3, ((__shru64($l9, 32)) & 0xFFFFFFFF));
} while (false);
$t30 = $l1 + 292; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = $l1 + 548; $t32 = unpack('V', $__astroPHP_M, $t30)[1]; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t33 = $l2 + 16; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$l9 = unpack('P', $__astroPHP_M, $t33)[1];
$t34 = $l2 + 24; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l1 + 296; $t36 = unpack('P', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$t37 = $l1 + 288; $t38 = $l9; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
$t39 = $l1 + 548; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l5 = unpack('V', $__astroPHP_M, $t39)[1];
do {
do {
$t40 = $l1 + 544; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l6 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l6 + 8; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l7 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = $l7 + 16; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l8 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = ($l8 >= 12);
if ($t43) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l8 = (($l8 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t44 = $l7; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = ($l8 < (unpack('V', $__astroPHP_M, $t44)[1]));
if ($t45) { break 1; }
$t46 = $l7 + 16; $t47 = $l8; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$l4 = $l8;
} while (false);
$l7 = $l4;
$l4 = $l7;
do {
$t48 = $l7;
if ($t48) { break 1; }
$t49 = C1786::f1786($l6, 4, 12);
$l4 = $t49;
} while (false);
$l4 = $l4;
$t50 = ($l4 === 0);
if ($t50) { break 13; }
$l4 = $l4;
$l7 = $l5;
$l5 = 2;
break 10;
} while (false);
do {
$t51 = (((($l4 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t51) { break 1; }
$t52 = $l1 + 298; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$t53 = (((ord($__astroPHP_M[$t52])) & 1) === 0);
if ($t53) { break 1; }
C150::f150($l1, $l3, ((__shru64($l9, 32)) & 0xFFFFFFFF));
} while (false);
$t54 = $l1 + 292; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = $l1 + 548; $t56 = unpack('V', $__astroPHP_M, $t54)[1]; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t57 = $l2 + 16; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
$l9 = unpack('P', $__astroPHP_M, $t57)[1];
$t58 = $l2 + 24; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
$t59 = $l1 + 296; $t60 = unpack('P', $__astroPHP_M, $t58)[1]; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
__st64($__astroPHP_M, $t59, $t60);
$t61 = $l1 + 288; $t62 = $l9; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
__st64($__astroPHP_M, $t61, $t62);
$t63 = $l1 + 548; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l5 = unpack('V', $__astroPHP_M, $t63)[1];
do {
do {
$t64 = $l1 + 544; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l6 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = $l6 + 8; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l7 = unpack('V', $__astroPHP_M, $t65)[1];
$t66 = $l7 + 16; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l8 = unpack('V', $__astroPHP_M, $t66)[1];
$t67 = ($l8 >= 12);
if ($t67) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l8 = (($l8 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t68 = $l7; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$t69 = ($l8 < (unpack('V', $__astroPHP_M, $t68)[1]));
if ($t69) { break 1; }
$t70 = $l7 + 16; $t71 = $l8; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$l4 = $l8;
} while (false);
$l7 = $l4;
$l4 = $l7;
do {
$t72 = $l7;
if ($t72) { break 1; }
$t73 = C1786::f1786($l6, 4, 12);
$l4 = $t73;
} while (false);
$l4 = $l4;
$t74 = ($l4 === 0);
if ($t74) { break 12; }
$l4 = $l4;
$l7 = $l5;
$l5 = 4;
break 9;
} while (false);
do {
$t75 = (((($l4 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t75) { break 1; }
$t76 = $l1 + 298; if ($t76 < 0 || $t76 + 1 > $__astroPHP_N) __oob($t76);
$t77 = (((ord($__astroPHP_M[$t76])) & 1) === 0);
if ($t77) { break 1; }
C150::f150($l1, $l3, ((__shru64($l9, 32)) & 0xFFFFFFFF));
} while (false);
$t78 = $l1 + 292; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$t79 = $l1 + 548; $t80 = unpack('V', $__astroPHP_M, $t78)[1]; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t81 = $l2 + 16; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
$l9 = unpack('P', $__astroPHP_M, $t81)[1];
$t82 = $l2 + 24; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
$t83 = $l1 + 296; $t84 = unpack('P', $__astroPHP_M, $t82)[1]; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
__st64($__astroPHP_M, $t83, $t84);
$t85 = $l1 + 288; $t86 = $l9; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
__st64($__astroPHP_M, $t85, $t86);
$t87 = $l1 + 548; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l5 = unpack('V', $__astroPHP_M, $t87)[1];
do {
do {
$t88 = $l1 + 544; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$l6 = unpack('V', $__astroPHP_M, $t88)[1];
$t89 = $l6 + 8; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$l7 = unpack('V', $__astroPHP_M, $t89)[1];
$t90 = $l7 + 16; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l8 = unpack('V', $__astroPHP_M, $t90)[1];
$t91 = ($l8 >= 12);
if ($t91) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l8 = (($l8 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t92 = $l7; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$t93 = ($l8 < (unpack('V', $__astroPHP_M, $t92)[1]));
if ($t93) { break 1; }
$t94 = $l7 + 16; $t95 = $l8; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$l4 = $l8;
} while (false);
$l7 = $l4;
$l4 = $l7;
do {
$t96 = $l7;
if ($t96) { break 1; }
$t97 = C1786::f1786($l6, 4, 12);
$l4 = $t97;
} while (false);
$l4 = $l4;
$t98 = ($l4 === 0);
if ($t98) { break 11; }
$l4 = $l4;
$l7 = $l5;
$l5 = 6;
break 8;
} while (false);
do {
$t99 = (((($l4 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t99) { break 1; }
$t100 = $l1 + 298; if ($t100 < 0 || $t100 + 1 > $__astroPHP_N) __oob($t100);
$t101 = (((ord($__astroPHP_M[$t100])) & 1) === 0);
if ($t101) { break 1; }
C150::f150($l1, $l3, ((__shru64($l9, 32)) & 0xFFFFFFFF));
} while (false);
$t102 = $l1 + 292; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$t103 = $l1 + 548; $t104 = unpack('V', $__astroPHP_M, $t102)[1]; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255); $__astroPHP_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroPHP_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroPHP_M[$t103 + 3] = chr(($t104 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t105 = $l2 + 16; if ($t105 < 0 || $t105 + 8 > $__astroPHP_N) __oob($t105);
$l9 = unpack('P', $__astroPHP_M, $t105)[1];
$t106 = $l2 + 24; if ($t106 < 0 || $t106 + 8 > $__astroPHP_N) __oob($t106);
$t107 = $l1 + 296; $t108 = unpack('P', $__astroPHP_M, $t106)[1]; if ($t107 < 0 || $t107 + 8 > $__astroPHP_N) __oob($t107);
__st64($__astroPHP_M, $t107, $t108);
$t109 = $l1 + 288; $t110 = $l9; if ($t109 < 0 || $t109 + 8 > $__astroPHP_N) __oob($t109);
__st64($__astroPHP_M, $t109, $t110);
$t111 = $l1 + 548; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$l5 = unpack('V', $__astroPHP_M, $t111)[1];
do {
do {
$t112 = $l1 + 544; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$l6 = unpack('V', $__astroPHP_M, $t112)[1];
$t113 = $l6 + 8; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$l7 = unpack('V', $__astroPHP_M, $t113)[1];
$t114 = $l7 + 16; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$l8 = unpack('V', $__astroPHP_M, $t114)[1];
$t115 = ($l8 >= 12);
if ($t115) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l8 = (($l8 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t116 = $l7; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$t117 = ($l8 < (unpack('V', $__astroPHP_M, $t116)[1]));
if ($t117) { break 1; }
$t118 = $l7 + 16; $t119 = $l8; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255); $__astroPHP_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroPHP_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroPHP_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$l4 = $l8;
} while (false);
$l7 = $l4;
$l4 = $l7;
do {
$t120 = $l7;
if ($t120) { break 1; }
$t121 = C1786::f1786($l6, 4, 12);
$l4 = $t121;
} while (false);
$l4 = $l4;
$t122 = ($l4 === 0);
if ($t122) { break 10; }
$l4 = $l4;
$l7 = $l5;
$l5 = 7;
break 7;
} while (false);
do {
$t123 = (((($l4 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t123) { break 1; }
$t124 = $l1 + 298; if ($t124 < 0 || $t124 + 1 > $__astroPHP_N) __oob($t124);
$t125 = (((ord($__astroPHP_M[$t124])) & 1) === 0);
if ($t125) { break 1; }
C150::f150($l1, $l3, ((__shru64($l9, 32)) & 0xFFFFFFFF));
} while (false);
$t126 = $l1 + 292; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$t127 = $l1 + 548; $t128 = unpack('V', $__astroPHP_M, $t126)[1]; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$__astroPHP_M[$t127] = chr($t128 & 255); $__astroPHP_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroPHP_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroPHP_M[$t127 + 3] = chr(($t128 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t129 = $l2 + 16; if ($t129 < 0 || $t129 + 8 > $__astroPHP_N) __oob($t129);
$l9 = unpack('P', $__astroPHP_M, $t129)[1];
$t130 = $l2 + 24; if ($t130 < 0 || $t130 + 8 > $__astroPHP_N) __oob($t130);
$t131 = $l1 + 296; $t132 = unpack('P', $__astroPHP_M, $t130)[1]; if ($t131 < 0 || $t131 + 8 > $__astroPHP_N) __oob($t131);
__st64($__astroPHP_M, $t131, $t132);
$t133 = $l1 + 288; $t134 = $l9; if ($t133 < 0 || $t133 + 8 > $__astroPHP_N) __oob($t133);
__st64($__astroPHP_M, $t133, $t134);
$t135 = $l1 + 548; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$l5 = unpack('V', $__astroPHP_M, $t135)[1];
do {
do {
$t136 = $l1 + 544; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$l6 = unpack('V', $__astroPHP_M, $t136)[1];
$t137 = $l6 + 8; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$l7 = unpack('V', $__astroPHP_M, $t137)[1];
$t138 = $l7 + 16; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$l8 = unpack('V', $__astroPHP_M, $t138)[1];
$t139 = ($l8 >= 12);
if ($t139) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l8 = (($l8 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t140 = $l7; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$t141 = ($l8 < (unpack('V', $__astroPHP_M, $t140)[1]));
if ($t141) { break 1; }
$t142 = $l7 + 16; $t143 = $l8; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$__astroPHP_M[$t142] = chr($t143 & 255); $__astroPHP_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroPHP_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroPHP_M[$t142 + 3] = chr(($t143 >> 24) & 255);
$l4 = $l8;
} while (false);
$l7 = $l4;
$l4 = $l7;
do {
$t144 = $l7;
if ($t144) { break 1; }
$t145 = C1786::f1786($l6, 4, 12);
$l4 = $t145;
} while (false);
$l4 = $l4;
$t146 = ($l4 === 0);
if ($t146) { break 9; }
$l4 = $l4;
$l7 = $l5;
$l5 = 8;
break 6;
} while (false);
do {
$t147 = (((($l4 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t147) { break 1; }
$t148 = $l1 + 298; if ($t148 < 0 || $t148 + 1 > $__astroPHP_N) __oob($t148);
$t149 = (((ord($__astroPHP_M[$t148])) & 1) === 0);
if ($t149) { break 1; }
C150::f150($l1, $l3, ((__shru64($l9, 32)) & 0xFFFFFFFF));
} while (false);
$t150 = $l1 + 292; if ($t150 < 0 || $t150 + 4 > $__astroPHP_N) __oob($t150);
$t151 = $l1 + 548; $t152 = unpack('V', $__astroPHP_M, $t150)[1]; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
$__astroPHP_M[$t151] = chr($t152 & 255); $__astroPHP_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroPHP_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroPHP_M[$t151 + 3] = chr(($t152 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t153 = $l2 + 16; if ($t153 < 0 || $t153 + 8 > $__astroPHP_N) __oob($t153);
$l9 = unpack('P', $__astroPHP_M, $t153)[1];
$t154 = $l2 + 24; if ($t154 < 0 || $t154 + 8 > $__astroPHP_N) __oob($t154);
$t155 = $l1 + 296; $t156 = unpack('P', $__astroPHP_M, $t154)[1]; if ($t155 < 0 || $t155 + 8 > $__astroPHP_N) __oob($t155);
__st64($__astroPHP_M, $t155, $t156);
$t157 = $l1 + 288; $t158 = $l9; if ($t157 < 0 || $t157 + 8 > $__astroPHP_N) __oob($t157);
__st64($__astroPHP_M, $t157, $t158);
$t159 = $l1 + 548; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$l5 = unpack('V', $__astroPHP_M, $t159)[1];
do {
do {
$t160 = $l1 + 544; if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
$l6 = unpack('V', $__astroPHP_M, $t160)[1];
$t161 = $l6 + 8; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$l7 = unpack('V', $__astroPHP_M, $t161)[1];
$t162 = $l7 + 16; if ($t162 < 0 || $t162 + 4 > $__astroPHP_N) __oob($t162);
$l8 = unpack('V', $__astroPHP_M, $t162)[1];
$t163 = ($l8 >= 12);
if ($t163) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l8 = (($l8 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t164 = $l7; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$t165 = ($l8 < (unpack('V', $__astroPHP_M, $t164)[1]));
if ($t165) { break 1; }
$t166 = $l7 + 16; $t167 = $l8; if ($t166 < 0 || $t166 + 4 > $__astroPHP_N) __oob($t166);
$__astroPHP_M[$t166] = chr($t167 & 255); $__astroPHP_M[$t166 + 1] = chr(($t167 >> 8) & 255); $__astroPHP_M[$t166 + 2] = chr(($t167 >> 16) & 255); $__astroPHP_M[$t166 + 3] = chr(($t167 >> 24) & 255);
$l4 = $l8;
} while (false);
$l7 = $l4;
$l4 = $l7;
do {
$t168 = $l7;
if ($t168) { break 1; }
$t169 = C1786::f1786($l6, 4, 12);
$l4 = $t169;
} while (false);
$l4 = $l4;
$t170 = ($l4 === 0);
if ($t170) { break 8; }
$l4 = $l4;
$l7 = $l5;
$l5 = 9;
break 5;
} while (false);
do {
$t171 = (((($l4 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t171) { break 1; }
$t172 = $l1 + 298; if ($t172 < 0 || $t172 + 1 > $__astroPHP_N) __oob($t172);
$t173 = (((ord($__astroPHP_M[$t172])) & 1) === 0);
if ($t173) { break 1; }
C150::f150($l1, $l3, ((__shru64($l9, 32)) & 0xFFFFFFFF));
} while (false);
$t174 = $l1 + 292; if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$t175 = $l1 + 548; $t176 = unpack('V', $__astroPHP_M, $t174)[1]; if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
$__astroPHP_M[$t175] = chr($t176 & 255); $__astroPHP_M[$t175 + 1] = chr(($t176 >> 8) & 255); $__astroPHP_M[$t175 + 2] = chr(($t176 >> 16) & 255); $__astroPHP_M[$t175 + 3] = chr(($t176 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t177 = $l2 + 16; if ($t177 < 0 || $t177 + 8 > $__astroPHP_N) __oob($t177);
$l9 = unpack('P', $__astroPHP_M, $t177)[1];
$t178 = $l2 + 24; if ($t178 < 0 || $t178 + 8 > $__astroPHP_N) __oob($t178);
$t179 = $l1 + 296; $t180 = unpack('P', $__astroPHP_M, $t178)[1]; if ($t179 < 0 || $t179 + 8 > $__astroPHP_N) __oob($t179);
__st64($__astroPHP_M, $t179, $t180);
$t181 = $l1 + 288; $t182 = $l9; if ($t181 < 0 || $t181 + 8 > $__astroPHP_N) __oob($t181);
__st64($__astroPHP_M, $t181, $t182);
$t183 = $l1 + 548; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$l5 = unpack('V', $__astroPHP_M, $t183)[1];
do {
do {
$t184 = $l1 + 544; if ($t184 < 0 || $t184 + 4 > $__astroPHP_N) __oob($t184);
$l6 = unpack('V', $__astroPHP_M, $t184)[1];
$t185 = $l6 + 8; if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$l7 = unpack('V', $__astroPHP_M, $t185)[1];
$t186 = $l7 + 16; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
$l8 = unpack('V', $__astroPHP_M, $t186)[1];
$t187 = ($l8 >= 12);
if ($t187) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l8 = (($l8 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t188 = $l7; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$t189 = ($l8 < (unpack('V', $__astroPHP_M, $t188)[1]));
if ($t189) { break 1; }
$t190 = $l7 + 16; $t191 = $l8; if ($t190 < 0 || $t190 + 4 > $__astroPHP_N) __oob($t190);
$__astroPHP_M[$t190] = chr($t191 & 255); $__astroPHP_M[$t190 + 1] = chr(($t191 >> 8) & 255); $__astroPHP_M[$t190 + 2] = chr(($t191 >> 16) & 255); $__astroPHP_M[$t190 + 3] = chr(($t191 >> 24) & 255);
$l4 = $l8;
} while (false);
$l7 = $l4;
$l4 = $l7;
do {
$t192 = $l7;
if ($t192) { break 1; }
$t193 = C1786::f1786($l6, 4, 12);
$l4 = $t193;
} while (false);
$l4 = $l4;
$t194 = ($l4 === 0);
if ($t194) { break 7; }
$l4 = $l4;
$l7 = $l5;
$l5 = 11;
break 4;
} while (false);
do {
$t195 = (((($l4 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t195) { break 1; }
$t196 = $l1 + 298; if ($t196 < 0 || $t196 + 1 > $__astroPHP_N) __oob($t196);
$t197 = (((ord($__astroPHP_M[$t196])) & 1) === 0);
if ($t197) { break 1; }
C150::f150($l1, $l3, ((__shru64($l9, 32)) & 0xFFFFFFFF));
} while (false);
$t198 = $l1 + 292; if ($t198 < 0 || $t198 + 4 > $__astroPHP_N) __oob($t198);
$t199 = $l1 + 548; $t200 = unpack('V', $__astroPHP_M, $t198)[1]; if ($t199 < 0 || $t199 + 4 > $__astroPHP_N) __oob($t199);
$__astroPHP_M[$t199] = chr($t200 & 255); $__astroPHP_M[$t199 + 1] = chr(($t200 >> 8) & 255); $__astroPHP_M[$t199 + 2] = chr(($t200 >> 16) & 255); $__astroPHP_M[$t199 + 3] = chr(($t200 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t201 = $l2 + 16; if ($t201 < 0 || $t201 + 8 > $__astroPHP_N) __oob($t201);
$l9 = unpack('P', $__astroPHP_M, $t201)[1];
$t202 = $l2 + 24; if ($t202 < 0 || $t202 + 8 > $__astroPHP_N) __oob($t202);
$t203 = $l1 + 296; $t204 = unpack('P', $__astroPHP_M, $t202)[1]; if ($t203 < 0 || $t203 + 8 > $__astroPHP_N) __oob($t203);
__st64($__astroPHP_M, $t203, $t204);
$t205 = $l1 + 288; $t206 = $l9; if ($t205 < 0 || $t205 + 8 > $__astroPHP_N) __oob($t205);
__st64($__astroPHP_M, $t205, $t206);
$t207 = $l1 + 548; if ($t207 < 0 || $t207 + 4 > $__astroPHP_N) __oob($t207);
$l5 = unpack('V', $__astroPHP_M, $t207)[1];
do {
do {
$t208 = $l1 + 544; if ($t208 < 0 || $t208 + 4 > $__astroPHP_N) __oob($t208);
$l6 = unpack('V', $__astroPHP_M, $t208)[1];
$t209 = $l6 + 8; if ($t209 < 0 || $t209 + 4 > $__astroPHP_N) __oob($t209);
$l7 = unpack('V', $__astroPHP_M, $t209)[1];
$t210 = $l7 + 16; if ($t210 < 0 || $t210 + 4 > $__astroPHP_N) __oob($t210);
$l8 = unpack('V', $__astroPHP_M, $t210)[1];
$t211 = ($l8 >= 12);
if ($t211) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l8 = (($l8 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t212 = $l7; if ($t212 < 0 || $t212 + 4 > $__astroPHP_N) __oob($t212);
$t213 = ($l8 < (unpack('V', $__astroPHP_M, $t212)[1]));
if ($t213) { break 1; }
$t214 = $l7 + 16; $t215 = $l8; if ($t214 < 0 || $t214 + 4 > $__astroPHP_N) __oob($t214);
$__astroPHP_M[$t214] = chr($t215 & 255); $__astroPHP_M[$t214 + 1] = chr(($t215 >> 8) & 255); $__astroPHP_M[$t214 + 2] = chr(($t215 >> 16) & 255); $__astroPHP_M[$t214 + 3] = chr(($t215 >> 24) & 255);
$l4 = $l8;
} while (false);
$l7 = $l4;
$l4 = $l7;
do {
$t216 = $l7;
if ($t216) { break 1; }
$t217 = C1786::f1786($l6, 4, 12);
$l4 = $t217;
} while (false);
$l4 = $l4;
$t218 = ($l4 === 0);
if ($t218) { break 6; }
$l4 = $l4;
$l7 = $l5;
$l5 = 12;
break 3;
} while (false);
do {
$t219 = (((($l4 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t219) { break 1; }
$t220 = $l1 + 298; if ($t220 < 0 || $t220 + 1 > $__astroPHP_N) __oob($t220);
$t221 = (((ord($__astroPHP_M[$t220])) & 1) === 0);
if ($t221) { break 1; }
C150::f150($l1, $l3, ((__shru64($l9, 32)) & 0xFFFFFFFF));
} while (false);
$t222 = $l1 + 292; if ($t222 < 0 || $t222 + 4 > $__astroPHP_N) __oob($t222);
$t223 = $l1 + 548; $t224 = unpack('V', $__astroPHP_M, $t222)[1]; if ($t223 < 0 || $t223 + 4 > $__astroPHP_N) __oob($t223);
$__astroPHP_M[$t223] = chr($t224 & 255); $__astroPHP_M[$t223 + 1] = chr(($t224 >> 8) & 255); $__astroPHP_M[$t223 + 2] = chr(($t224 >> 16) & 255); $__astroPHP_M[$t223 + 3] = chr(($t224 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t225 = $l2 + 16; if ($t225 < 0 || $t225 + 8 > $__astroPHP_N) __oob($t225);
$l9 = unpack('P', $__astroPHP_M, $t225)[1];
$t226 = $l2 + 24; if ($t226 < 0 || $t226 + 8 > $__astroPHP_N) __oob($t226);
$t227 = $l1 + 296; $t228 = unpack('P', $__astroPHP_M, $t226)[1]; if ($t227 < 0 || $t227 + 8 > $__astroPHP_N) __oob($t227);
__st64($__astroPHP_M, $t227, $t228);
$t229 = $l1 + 288; $t230 = $l9; if ($t229 < 0 || $t229 + 8 > $__astroPHP_N) __oob($t229);
__st64($__astroPHP_M, $t229, $t230);
$t231 = $l1 + 548; if ($t231 < 0 || $t231 + 4 > $__astroPHP_N) __oob($t231);
$l5 = unpack('V', $__astroPHP_M, $t231)[1];
do {
do {
$t232 = $l1 + 544; if ($t232 < 0 || $t232 + 4 > $__astroPHP_N) __oob($t232);
$l6 = unpack('V', $__astroPHP_M, $t232)[1];
$t233 = $l6 + 8; if ($t233 < 0 || $t233 + 4 > $__astroPHP_N) __oob($t233);
$l7 = unpack('V', $__astroPHP_M, $t233)[1];
$t234 = $l7 + 16; if ($t234 < 0 || $t234 + 4 > $__astroPHP_N) __oob($t234);
$l8 = unpack('V', $__astroPHP_M, $t234)[1];
$t235 = ($l8 >= 12);
if ($t235) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l8 = (($l8 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t236 = $l7; if ($t236 < 0 || $t236 + 4 > $__astroPHP_N) __oob($t236);
$t237 = ($l8 < (unpack('V', $__astroPHP_M, $t236)[1]));
if ($t237) { break 1; }
$t238 = $l7 + 16; $t239 = $l8; if ($t238 < 0 || $t238 + 4 > $__astroPHP_N) __oob($t238);
$__astroPHP_M[$t238] = chr($t239 & 255); $__astroPHP_M[$t238 + 1] = chr(($t239 >> 8) & 255); $__astroPHP_M[$t238 + 2] = chr(($t239 >> 16) & 255); $__astroPHP_M[$t238 + 3] = chr(($t239 >> 24) & 255);
$l4 = $l8;
} while (false);
$l7 = $l4;
$l4 = $l7;
do {
$t240 = $l7;
if ($t240) { break 1; }
$t241 = C1786::f1786($l6, 4, 12);
$l4 = $t241;
} while (false);
$l4 = $l4;
$t242 = ($l4 === 0);
if ($t242) { break 5; }
$l4 = $l4;
$l7 = $l5;
$l5 = 1;
break 2;
} while (false);
do {
$t243 = (((($l4 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t243) { break 1; }
$t244 = $l1 + 298; if ($t244 < 0 || $t244 + 1 > $__astroPHP_N) __oob($t244);
$t245 = (((ord($__astroPHP_M[$t244])) & 1) === 0);
if ($t245) { break 1; }
C150::f150($l1, $l3, ((__shru64($l9, 32)) & 0xFFFFFFFF));
} while (false);
$t246 = $l1 + 292; if ($t246 < 0 || $t246 + 4 > $__astroPHP_N) __oob($t246);
$t247 = $l1 + 548; $t248 = unpack('V', $__astroPHP_M, $t246)[1]; if ($t247 < 0 || $t247 + 4 > $__astroPHP_N) __oob($t247);
$__astroPHP_M[$t247] = chr($t248 & 255); $__astroPHP_M[$t247 + 1] = chr(($t248 >> 8) & 255); $__astroPHP_M[$t247 + 2] = chr(($t248 >> 16) & 255); $__astroPHP_M[$t247 + 3] = chr(($t248 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t249 = $l2 + 16; if ($t249 < 0 || $t249 + 8 > $__astroPHP_N) __oob($t249);
$l9 = unpack('P', $__astroPHP_M, $t249)[1];
$t250 = $l2 + 24; if ($t250 < 0 || $t250 + 8 > $__astroPHP_N) __oob($t250);
$t251 = $l1 + 296; $t252 = unpack('P', $__astroPHP_M, $t250)[1]; if ($t251 < 0 || $t251 + 8 > $__astroPHP_N) __oob($t251);
__st64($__astroPHP_M, $t251, $t252);
$t253 = $l1 + 288; $t254 = $l9; if ($t253 < 0 || $t253 + 8 > $__astroPHP_N) __oob($t253);
__st64($__astroPHP_M, $t253, $t254);
$t255 = $l1 + 548; if ($t255 < 0 || $t255 + 4 > $__astroPHP_N) __oob($t255);
$l5 = unpack('V', $__astroPHP_M, $t255)[1];
do {
do {
$t256 = $l1 + 544; if ($t256 < 0 || $t256 + 4 > $__astroPHP_N) __oob($t256);
$l6 = unpack('V', $__astroPHP_M, $t256)[1];
$t257 = $l6 + 8; if ($t257 < 0 || $t257 + 4 > $__astroPHP_N) __oob($t257);
$l7 = unpack('V', $__astroPHP_M, $t257)[1];
$t258 = $l7 + 16; if ($t258 < 0 || $t258 + 4 > $__astroPHP_N) __oob($t258);
$l8 = unpack('V', $__astroPHP_M, $t258)[1];
$t259 = ($l8 >= 12);
if ($t259) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$l8 = (($l8 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t260 = $l7; if ($t260 < 0 || $t260 + 4 > $__astroPHP_N) __oob($t260);
$t261 = ($l8 < (unpack('V', $__astroPHP_M, $t260)[1]));
if ($t261) { break 1; }
$t262 = $l7 + 16; $t263 = $l8; if ($t262 < 0 || $t262 + 4 > $__astroPHP_N) __oob($t262);
$__astroPHP_M[$t262] = chr($t263 & 255); $__astroPHP_M[$t262 + 1] = chr(($t263 >> 8) & 255); $__astroPHP_M[$t262 + 2] = chr(($t263 >> 16) & 255); $__astroPHP_M[$t262 + 3] = chr(($t263 >> 24) & 255);
$l4 = $l8;
} while (false);
$l7 = $l4;
$l4 = $l7;
do {
$t264 = $l7;
if ($t264) { break 1; }
$t265 = C1786::f1786($l6, 4, 12);
$l4 = $t265;
} while (false);
$l4 = $l4;
$t266 = ($l4 === 0);
if ($t266) { break 4; }
$l4 = $l4;
$l7 = $l5;
$l5 = 5;
} while (false);
$l4 = $l4;
$t267 = $l4 + 8; $t268 = 4294967295; if ($t267 < 0 || $t267 + 4 > $__astroPHP_N) __oob($t267);
$__astroPHP_M[$t267] = chr($t268 & 255); $__astroPHP_M[$t267 + 1] = chr(($t268 >> 8) & 255); $__astroPHP_M[$t267 + 2] = chr(($t268 >> 16) & 255); $__astroPHP_M[$t267 + 3] = chr(($t268 >> 24) & 255);
$t269 = $l4 + 4; $t270 = $l7; if ($t269 < 0 || $t269 + 4 > $__astroPHP_N) __oob($t269);
$__astroPHP_M[$t269] = chr($t270 & 255); $__astroPHP_M[$t269 + 1] = chr(($t270 >> 8) & 255); $__astroPHP_M[$t269 + 2] = chr(($t270 >> 16) & 255); $__astroPHP_M[$t269 + 3] = chr(($t270 >> 24) & 255);
$t271 = $l4; $t272 = $l3; if ($t271 < 0 || $t271 + 4 > $__astroPHP_N) __oob($t271);
$__astroPHP_M[$t271] = chr($t272 & 255); $__astroPHP_M[$t271 + 1] = chr(($t272 >> 8) & 255); $__astroPHP_M[$t271 + 2] = chr(($t272 >> 16) & 255); $__astroPHP_M[$t271 + 3] = chr(($t272 >> 24) & 255);
$l4 = $l4;
$l3 = $l5;
$t273 = $l1 + 296; if ($t273 < 0 || $t273 + 1 > $__astroPHP_N) __oob($t273);
$t274 = ((ord($__astroPHP_M[$t273])) !== 101);
if ($t274) { break 2; }
} while (false);
C138::f138($l1);
$t275 = $l1 + 544; if ($t275 < 0 || $t275 + 4 > $__astroPHP_N) __oob($t275);
C1604::f1604(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t275)[1]);
$t276 = $l2 + 12; if ($t276 < 0 || $t276 + 4 > $__astroPHP_N) __oob($t276);
$l4 = unpack('V', $__astroPHP_M, $t276)[1];
$t277 = $l2 + 8; if ($t277 < 0 || $t277 + 1 > $__astroPHP_N) __oob($t277);
$l3 = ord($__astroPHP_M[$t277]);
} while (false);
$t278 = $l0 + 4; $t279 = $l4; if ($t278 < 0 || $t278 + 4 > $__astroPHP_N) __oob($t278);
$__astroPHP_M[$t278] = chr($t279 & 255); $__astroPHP_M[$t278 + 1] = chr(($t279 >> 8) & 255); $__astroPHP_M[$t278 + 2] = chr(($t279 >> 16) & 255); $__astroPHP_M[$t278 + 3] = chr(($t279 >> 24) & 255);
$t280 = $l0; $t281 = $l3; if ($t280 < 0 || $t280 + 1 > $__astroPHP_N) __oob($t280);
$__astroPHP_M[$t280] = chr($t281 & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
