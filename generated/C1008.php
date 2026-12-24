<?php
namespace AstroPHP\Internal\Generated;
final class C1008 {
public static function f1008($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l6 = unpack('V', $__astroPHP_M, $t1)[1];
$l7 = (($l6 === 4294967294)) ? $l5 : $l1;
$t2 = $l7; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) === 4294967295);
if ($t3) { break 1; }
$t4 = $l7 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l7 = unpack('V', $__astroPHP_M, $t4)[1];
break 2;
} while (false);
$t5 = $l7 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l7 = unpack('V', $__astroPHP_M, $t5)[1];
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t6 = ($l2 >= $l7);
if ($t6) { break 1; }
do {
do {
$t7 = ($l6 === 4294967294);
if ($t7) { break 1; }
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l4 + 16; $t10 = unpack('V', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l1; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$l11 = unpack('P', $__astroPHP_M, $t11)[1];
$t12 = $l4 + 8; $t13 = $l11; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
do {
do {
$t14 = ((($l11 & 0xFFFFFFFF)) === 4294967295);
if ($t14) { break 1; }
$t15 = $l4 + 16; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l1 = unpack('V', $__astroPHP_M, $t15)[1];
$l6 = (($l1 < $l2)) ? $l2 : 0;
$t16 = ($l1 < $l2);
if ($t16) { break 6; }
$l7 = ($l1 - $l2) & 0xFFFFFFFF;
$t17 = $l4 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l5 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l4 + 16; $t19 = $l6; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
do {
$t20 = ($l2 !== $l6);
if ($t20) { break 1; }
$t21 = ($l1 === $l2);
if ($t21) { break 3; }
$t22 = $l4 + 16; $t23 = ($l6 + $l7) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
break 3;
} while (false);
$t24 = ($l1 === $l2);
if ($t24) { break 2; }
do {
$l1 = ($l7 << (2 & 31)) & 0xFFFFFFFF;
$t25 = ($l1 === 0);
if ($t25) { break 1; }
__copy($__astroPHP_M, ($l5 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, ($l5 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l1);
} while (false);
$t26 = $l4 + 16; $t27 = ($l6 + $l7) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
break 2;
} while (false);
$t28 = ($l2 >= 2);
if ($t28) { break 6; }
$t29 = ($l2 !== 1);
if ($t29) { break 1; }
$t30 = $l4 + 12; $t31 = 0; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
} while (false);
C988::f988(($l4 + 8) & 0xFFFFFFFF);
$t32 = $l4 + 16; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l4 + 32; $t34 = unpack('V', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l4 + 8; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$t36 = $l4 + 24; $t37 = unpack('P', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
break 2;
} while (false);
do {
do {
$t38 = $l5; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = ((unpack('V', $__astroPHP_M, $t38)[1]) === 4294967295);
if ($t39) { break 1; }
$t40 = $l5 + 8; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l1 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l5 + 4; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l6 = unpack('V', $__astroPHP_M, $t41)[1];
break 2;
} while (false);
do {
$t42 = $l5 + 4; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = ((unpack('V', $__astroPHP_M, $t42)[1]) === 1);
if ($t43) { break 1; }
$l1 = 0;
$l6 = 4;
break 2;
} while (false);
$l1 = 1;
$l6 = ($l5 + 8) & 0xFFFFFFFF;
} while (false);
$l6 = $l6;
$l1 = $l1;
$t44 = ($l1 < $l2);
if ($t44) { break 5; }
$l6 = ($l6 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
do {
$l1 = ($l1 - $l2) & 0xFFFFFFFF;
$t45 = $l1;
if ($t45 === 0) { break 1; } elseif ($t45 === 1) { break 2; } else { break 3; }
} while (false);
$t46 = 0 + 1105360; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = $l4 + 32; $t48 = unpack('V', $__astroPHP_M, $t46)[1]; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = 0 + 1105352; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$t50 = $l4 + 24; $t51 = unpack('P', $__astroPHP_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
__st64($__astroPHP_M, $t50, $t51);
break 3;
} while (false);
$t52 = $l4 + 24; $t53 = 8589934591; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$t54 = $l6; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = $l4 + 32; $t56 = unpack('V', $__astroPHP_M, $t54)[1]; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
break 2;
} while (false);
do {
do {
do {
$l2 = $l1;
$t57 = $l2;
if ($t57) { break 1; }
$l7 = 4;
$l5 = 0;
break 2;
} while (false);
C87::f87();
do {
$l5 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t58 = C83::f83($l5, 4);
$l7 = $t58;
$t59 = $l7;
if ($t59) { break 1; }
$l7 = $l5;
$l5 = 4;
$l8 = 1;
break 3;
} while (false);
$l7 = $l7;
$l5 = $l2;
} while (false);
$l8 = 0;
} while (false);
$l5 = $l5;
$l7 = $l7;
$t60 = $l8;
if ($t60) { break 6; }
do {
do {
$t61 = $l2;
if ($t61) { break 1; }
$l1 = 0;
break 2;
} while (false);
do {
$l1 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t62 = ($l1 === 0);
if ($t62) { break 1; }
__copy($__astroPHP_M, $l7, $l6, $l1);
} while (false);
$l1 = $l2;
} while (false);
$t63 = $l4 + 32; $t64 = $l1; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l4 + 28; $t66 = $l7; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l4 + 24; $t68 = $l5; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
} while (false);
$t69 = (($l3 & 255) === 0);
if ($t69) { break 6; }
do {
do {
$t70 = $l4 + 24; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = ((unpack('V', $__astroPHP_M, $t70)[1]) === 4294967295);
if ($t71) { break 1; }
$t72 = $l4 + 32; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l1 = ((unpack('V', $__astroPHP_M, $t72)[1]) << (2 & 31)) & 0xFFFFFFFF;
$t73 = $l4 + 28; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l2 = unpack('V', $__astroPHP_M, $t73)[1];
break 2;
} while (false);
$l1 = 0;
$l2 = 4;
$t74 = $l4 + 28; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$t75 = ((unpack('V', $__astroPHP_M, $t74)[1]) !== 1);
if ($t75) { break 1; }
$l1 = 4;
$l2 = ($l4 + 32) & 0xFFFFFFFF;
} while (false);
$l7 = $l2;
do {
$l6 = $l1;
$t76 = ($l6 === 0);
if ($t76) { break 1; }
$l1 = $l3 & 31;
$l2 = ((0 - $l3) & 0xFFFFFFFF) & 31;
$l5 = ($l7 + $l6) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
$l7 = (($l6 >> (2 & 31)) + 1) & 0xFFFFFFFF;
$l9 = $l7 & 3;
do {
do {
$t77 = ($l6 >= 12);
if ($t77) { break 1; }
$l3 = 0;
$l6 = $l5;
break 2;
} while (false);
$l7 = $l7 & 2147483644;
$l3 = 0;
$l5 = $l5;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l5;
$l5 = ($l6 + 4294967292) & 0xFFFFFFFF;
$t78 = $l5; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$t79 = $l5;
$l5 = unpack('V', $__astroPHP_M, $t78)[1];
$t80 = $t79; $t81 = ($l5 >> ($l1 & 31)) | $l3; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$l3 = ($l6 + 4294967288) & 0xFFFFFFFF;
$t82 = $l3; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$t83 = $l3;
$l3 = unpack('V', $__astroPHP_M, $t82)[1];
$t84 = $t83; $t85 = ($l3 >> ($l1 & 31)) | (($l5 << ($l2 & 31)) & 0xFFFFFFFF); if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$l5 = ($l6 + 4294967284) & 0xFFFFFFFF;
$t86 = $l5; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$t87 = $l5;
$l5 = unpack('V', $__astroPHP_M, $t86)[1];
$t88 = $t87; $t89 = ($l5 >> ($l1 & 31)) | (($l3 << ($l2 & 31)) & 0xFFFFFFFF); if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$l6 = ($l6 + 4294967280) & 0xFFFFFFFF;
$t90 = $l6; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l3 = unpack('V', $__astroPHP_M, $t90)[1];
$t91 = $l6; $t92 = ($l3 >> ($l1 & 31)) | (($l5 << ($l2 & 31)) & 0xFFFFFFFF); if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$l8 = ($l7 + 4294967292) & 0xFFFFFFFF;
$l7 = $l8;
$l10 = ($l3 << ($l2 & 31)) & 0xFFFFFFFF;
$l3 = $l10;
$l5 = $l6;
$t93 = $l8;
if ($t93) { continue 1; }
break;
}
$l3 = $l10;
$l6 = $l6;
$t94 = ($l9 === 0);
if ($t94) { break 2; }
} while (false);
$l7 = $l9;
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
$t95 = $l6; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l5 = unpack('V', $__astroPHP_M, $t95)[1];
$t96 = $l6; $t97 = ($l5 >> ($l1 & 31)) | $l3; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$l8 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l7 = $l8;
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
$l3 = ($l5 << ($l2 & 31)) & 0xFFFFFFFF;
$t98 = $l8;
if ($t98) { continue 1; }
break;
}
} while (false);
do {
do {
$t99 = $l4 + 24; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l1 = unpack('V', $__astroPHP_M, $t99)[1];
$t100 = ($l1 === 4294967295);
if ($t100) { break 1; }
$t101 = $l4 + 32; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$l2 = unpack('V', $__astroPHP_M, $t101)[1];
$t102 = ($l2 === 0);
if ($t102) { break 8; }
$t103 = $l4 + 28; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$t104 = (((((unpack('V', $__astroPHP_M, $t103)[1]) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$l2 = unpack('V', $__astroPHP_M, $t104)[1];
break 2;
} while (false);
$t105 = $l4 + 28; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$t106 = ((unpack('V', $__astroPHP_M, $t105)[1]) !== 1);
if ($t106) { break 7; }
$t107 = $l4 + 32; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$l2 = unpack('V', $__astroPHP_M, $t107)[1];
} while (false);
$t108 = $l2;
if ($t108) { break 6; }
do {
$t109 = ($l1 === 4294967295);
if ($t109) { break 1; }
$t110 = $l4 + 32; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$l1 = unpack('V', $__astroPHP_M, $t110)[1];
$t111 = ($l1 === 0);
if ($t111) { break 7; }
$t112 = $l4 + 32; $t113 = ($l1 + 4294967295) & 0xFFFFFFFF; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
break 7;
} while (false);
$t114 = $l4 + 28; $t115 = 0; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255); $__astroPHP_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroPHP_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroPHP_M[$t114 + 3] = chr(($t115 >> 24) & 255);
break 6;
} while (false);
do {
$t116 = ($l6 === 4294967294);
if ($t116) { break 1; }
$t117 = $l0; $t118 = $l6; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255); $__astroPHP_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroPHP_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroPHP_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l1 + 8; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$l2 = (int)(($l6 === 4294967295));
$t120 = $l0 + 8; $t121 = ($l2) ? (unpack('V', $__astroPHP_M, $t119)[1]) : 0; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255); $__astroPHP_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroPHP_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroPHP_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l1 + 4; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$t123 = $l0 + 4; $t124 = ($l2) ? 0 : (unpack('V', $__astroPHP_M, $t122)[1]); if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$__astroPHP_M[$t123] = chr($t124 & 255); $__astroPHP_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroPHP_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroPHP_M[$t123 + 3] = chr(($t124 >> 24) & 255);
break 7;
} while (false);
$t125 = 0 + 1105360; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$t126 = $l0 + 8; $t127 = unpack('V', $__astroPHP_M, $t125)[1]; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255); $__astroPHP_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroPHP_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroPHP_M[$t126 + 3] = chr(($t127 >> 24) & 255);
$t128 = 0 + 1105352; if ($t128 < 0 || $t128 + 8 > $__astroPHP_N) __oob($t128);
$t129 = $l0; $t130 = unpack('P', $__astroPHP_M, $t128)[1]; if ($t129 < 0 || $t129 + 8 > $__astroPHP_N) __oob($t129);
__st64($__astroPHP_M, $t129, $t130);
break 6;
} while (false);
$t131 = $l4 + 44; $t132 = $l2; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$__astroPHP_M[$t131] = chr($t132 & 255); $__astroPHP_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroPHP_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroPHP_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$t133 = $l4 + 40; $t134 = $l6; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$__astroPHP_M[$t133] = chr($t134 & 255); $__astroPHP_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroPHP_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroPHP_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$t135 = $l4 + 36; $t136 = 0; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255); $__astroPHP_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroPHP_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroPHP_M[$t135 + 3] = chr(($t136 >> 24) & 255);
C1895::f1895(($l4 + 36) & 0xFFFFFFFF, $l1, 1105228);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1867::f1867(1105364, 26, 1105392);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1872::f1872($l2, $l1, $l1, 1105964);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851($l5, $l7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t137 = $l4 + 32; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$t138 = $l0 + 8; $t139 = unpack('V', $__astroPHP_M, $t137)[1]; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$__astroPHP_M[$t138] = chr($t139 & 255); $__astroPHP_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroPHP_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroPHP_M[$t138 + 3] = chr(($t139 >> 24) & 255);
$t140 = $l4 + 24; if ($t140 < 0 || $t140 + 8 > $__astroPHP_N) __oob($t140);
$t141 = $l0; $t142 = unpack('P', $__astroPHP_M, $t140)[1]; if ($t141 < 0 || $t141 + 8 > $__astroPHP_N) __oob($t141);
__st64($__astroPHP_M, $t141, $t142);
} while (false);
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
