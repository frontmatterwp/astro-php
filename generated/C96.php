<?php
namespace AstroPHP\Internal\Generated;
final class C96 {
public static function f96($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l7 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l5 !== (($l7 + 4294967295) & 0xFFFFFFFF));
if ($t1) { break 1; }
do {
do {
do {
do {
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l5 + 402; if ($t3 < 0 || $t3 + 2 > $__astroPHP_N) __oob($t3);
$l8 = (ord($__astroPHP_M[$t3]) | (ord($__astroPHP_M[$t3 + 1]) << 8));
$t4 = ($l8 < 11);
if ($t4) { break 1; }
$l9 = ($l6 + 64) & 0xFFFFFFFF;
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l1 >= 5);
if ($t6) { break 2; }
$l8 = 4;
$l9 = $l9;
$l10 = $l1;
break 3;
} while (false);
$l9 = ($l5 + 268) & 0xFFFFFFFF;
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l7 = unpack('V', $__astroPHP_M, $t7)[1];
$l1 = ($l9 + (__mul32($l7, 12))) & 0xFFFFFFFF;
do {
do {
$l10 = ($l7 + 1) & 0xFFFFFFFF;
$t8 = ($l10 > $l8);
if ($t8) { break 1; }
do {
$l11 = ($l8 - $l7) & 0xFFFFFFFF;
$l12 = __mul32($l11, 12);
$t9 = ($l12 === 0);
if ($t9) { break 1; }
__copy($__astroPHP_M, ($l9 + (__mul32($l10, 12))) & 0xFFFFFFFF, $l1, $l12);
} while (false);
$t10 = $l2 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l1 + 8; $t12 = unpack('V', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l2; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l1; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$l1 = __mul32($l11, 24);
$t16 = ($l1 === 0);
if ($t16) { break 2; }
__copy($__astroPHP_M, ($l5 + (__mul32($l10, 24))) & 0xFFFFFFFF, ($l5 + (__mul32($l7, 24))) & 0xFFFFFFFF, $l1);
break 2;
} while (false);
$t17 = $l2 + 8; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l1 + 8; $t19 = unpack('V', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l2; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$t21 = $l1; $t22 = unpack('P', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
} while (false);
$l2 = ($l8 + 1) & 0xFFFFFFFF;
$l1 = ($l5 + (__mul32($l7, 24))) & 0xFFFFFFFF;
$t23 = $l3 + 16; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l1 + 16; $t25 = unpack('P', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l3 + 8; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$t27 = $l1 + 8; $t28 = unpack('P', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
__st64($__astroPHP_M, $t27, $t28);
$t29 = $l3; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$t30 = $l1; $t31 = unpack('P', $__astroPHP_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
$l1 = ($l5 + 408) & 0xFFFFFFFF;
do {
$l9 = ($l8 + 2) & 0xFFFFFFFF;
$l3 = ($l7 + 2) & 0xFFFFFFFF;
$t32 = ($l9 <= $l3);
if ($t32) { break 1; }
$l11 = ((($l8 - $l7) & 0xFFFFFFFF) << (2 & 31)) & 0xFFFFFFFF;
$t33 = ($l11 === 0);
if ($t33) { break 1; }
__copy($__astroPHP_M, ($l1 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, ($l1 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l11);
} while (false);
$t34 = (($l1 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t35 = $l4; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l5 + 402; $t37 = $l2; if ($t36 < 0 || $t36 + 2 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255);
do {
$t38 = ($l10 >= $l9);
if ($t38) { break 1; }
do {
do {
$l4 = ($l8 - $l7) & 0xFFFFFFFF;
$l1 = (($l4 + 1) & 0xFFFFFFFF) & 3;
$t39 = $l1;
if ($t39) { break 1; }
$l2 = $l10;
break 2;
} while (false);
$l1 = $l1;
$l3 = ((((($l7 << (2 & 31)) & 0xFFFFFFFF) + $l5) & 0xFFFFFFFF) + 412) & 0xFFFFFFFF;
$l8 = $l10;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
$t40 = $l3; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l7 = unpack('V', $__astroPHP_M, $t40)[1];
$l8 = $l8;
$t41 = $l7 + 400; $t42 = $l8; if ($t41 < 0 || $t41 + 2 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255);
$t43 = $l7 + 264; $t44 = $l5; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$l7 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l1 = $l7;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l2 = ($l8 + 1) & 0xFFFFFFFF;
$l8 = $l2;
$l2 = $l2;
$t45 = $l7;
if ($t45) { continue 1; }
break;
}
} while (false);
$l3 = $l2;
$t46 = ($l4 < 3);
if ($t46) { break 1; }
$l1 = ((((($l3 << (2 & 31)) & 0xFFFFFFFF) + $l5) & 0xFFFFFFFF) + 420) & 0xFFFFFFFF;
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
$t47 = (($l1 + 4294967284) & 0xFFFFFFFF); if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l8 = unpack('V', $__astroPHP_M, $t47)[1];
$l3 = $l3;
$t48 = $l8 + 400; $t49 = $l3; if ($t48 < 0 || $t48 + 2 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255);
$t50 = $l8 + 264; $t51 = $l5; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = (($l1 + 4294967288) & 0xFFFFFFFF); if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l8 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = $l8 + 400; $t54 = ($l3 + 1) & 0xFFFFFFFF; if ($t53 < 0 || $t53 + 2 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255);
$t55 = $l8 + 264; $t56 = $l5; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = (($l1 + 4294967292) & 0xFFFFFFFF); if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l8 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = $l8 + 400; $t59 = ($l3 + 2) & 0xFFFFFFFF; if ($t58 < 0 || $t58 + 2 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255);
$t60 = $l8 + 264; $t61 = $l5; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l1; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l8 = unpack('V', $__astroPHP_M, $t62)[1];
$t63 = $l8 + 400; $t64 = ($l3 + 3) & 0xFFFFFFFF; if ($t63 < 0 || $t63 + 2 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255);
$t65 = $l8 + 264; $t66 = $l5; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
$l8 = ($l3 + 4) & 0xFFFFFFFF;
$l3 = $l8;
$t67 = ($l9 !== $l8);
if ($t67) { continue 1; }
break;
}
} while (false);
$t68 = $l0; $t69 = 4294967295; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
break 3;
} while (false);
$l11 = ($l6 + 72) & 0xFFFFFFFF;
$l8 = $l1;
$l9 = $l9;
$l10 = $l1;
do {
do {
$t70 = ($l1 + 4294967291) & 0xFFFFFFFF;
if ($t70 === 0) { break 3; } elseif ($t70 === 1) { break 2; } else { break 1; }
} while (false);
$l8 = 6;
$l9 = $l11;
$l10 = ($l1 + 4294967289) & 0xFFFFFFFF;
break 2;
} while (false);
$l8 = 5;
$l9 = $l11;
$l10 = 0;
} while (false);
$t71 = $l6 + 20; $t72 = $l8; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l6 + 16; $t74 = $l7; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l6 + 12; $t76 = $l5; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
C97::f97(($l6 + 24) & 0xFFFFFFFF, ($l6 + 12) & 0xFFFFFFFF);
$t77 = $l9; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l5 = unpack('V', $__astroPHP_M, $t77)[1];
$l11 = ($l5 + 268) & 0xFFFFFFFF;
$l8 = $l10;
$l9 = ($l11 + (__mul32($l8, 12))) & 0xFFFFFFFF;
do {
do {
$l7 = ($l8 + 1) & 0xFFFFFFFF;
$t78 = $l5 + 402; if ($t78 < 0 || $t78 + 2 > $__astroPHP_N) __oob($t78);
$l1 = (ord($__astroPHP_M[$t78]) | (ord($__astroPHP_M[$t78 + 1]) << 8));
$t79 = ($l7 > $l1);
if ($t79) { break 1; }
do {
$l10 = ($l1 - $l8) & 0xFFFFFFFF;
$l12 = __mul32($l10, 12);
$t80 = ($l12 === 0);
if ($t80) { break 1; }
__copy($__astroPHP_M, ($l11 + (__mul32($l7, 12))) & 0xFFFFFFFF, $l9, $l12);
} while (false);
$t81 = $l2 + 8; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$t82 = $l9 + 8; $t83 = unpack('V', $__astroPHP_M, $t81)[1]; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l2; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
$t85 = $l9; $t86 = unpack('P', $__astroPHP_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
__st64($__astroPHP_M, $t85, $t86);
$l2 = __mul32($l10, 24);
$t87 = ($l2 === 0);
if ($t87) { break 2; }
__copy($__astroPHP_M, ($l5 + (__mul32($l7, 24))) & 0xFFFFFFFF, ($l5 + (__mul32($l8, 24))) & 0xFFFFFFFF, $l2);
break 2;
} while (false);
$t88 = $l2 + 8; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = $l9 + 8; $t90 = unpack('V', $__astroPHP_M, $t88)[1]; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l2; if ($t91 < 0 || $t91 + 8 > $__astroPHP_N) __oob($t91);
$t92 = $l9; $t93 = unpack('P', $__astroPHP_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroPHP_N) __oob($t92);
__st64($__astroPHP_M, $t92, $t93);
} while (false);
$l10 = ($l1 + 1) & 0xFFFFFFFF;
$l2 = ($l5 + (__mul32($l8, 24))) & 0xFFFFFFFF;
$t94 = $l3 + 16; if ($t94 < 0 || $t94 + 8 > $__astroPHP_N) __oob($t94);
$t95 = $l2 + 16; $t96 = unpack('P', $__astroPHP_M, $t94)[1]; if ($t95 < 0 || $t95 + 8 > $__astroPHP_N) __oob($t95);
__st64($__astroPHP_M, $t95, $t96);
$t97 = $l3 + 8; if ($t97 < 0 || $t97 + 8 > $__astroPHP_N) __oob($t97);
$t98 = $l2 + 8; $t99 = unpack('P', $__astroPHP_M, $t97)[1]; if ($t98 < 0 || $t98 + 8 > $__astroPHP_N) __oob($t98);
__st64($__astroPHP_M, $t98, $t99);
$t100 = $l3; if ($t100 < 0 || $t100 + 8 > $__astroPHP_N) __oob($t100);
$t101 = $l2; $t102 = unpack('P', $__astroPHP_M, $t100)[1]; if ($t101 < 0 || $t101 + 8 > $__astroPHP_N) __oob($t101);
__st64($__astroPHP_M, $t101, $t102);
$l3 = ($l5 + 408) & 0xFFFFFFFF;
do {
$l9 = ($l1 + 2) & 0xFFFFFFFF;
$l2 = ($l8 + 2) & 0xFFFFFFFF;
$t103 = ($l9 <= $l2);
if ($t103) { break 1; }
$l11 = ((($l1 - $l8) & 0xFFFFFFFF) << (2 & 31)) & 0xFFFFFFFF;
$t104 = ($l11 === 0);
if ($t104) { break 1; }
__copy($__astroPHP_M, ($l3 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, ($l3 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l11);
} while (false);
$t105 = (($l3 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t106 = $l4; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255); $__astroPHP_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroPHP_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroPHP_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$t107 = $l5 + 402; $t108 = $l10; if ($t107 < 0 || $t107 + 2 > $__astroPHP_N) __oob($t107);
$__astroPHP_M[$t107] = chr($t108 & 255); $__astroPHP_M[$t107 + 1] = chr(($t108 >> 8) & 255);
do {
$t109 = ($l7 >= $l9);
if ($t109) { break 1; }
do {
do {
$l10 = ($l1 - $l8) & 0xFFFFFFFF;
$l1 = (($l10 + 1) & 0xFFFFFFFF) & 3;
$t110 = $l1;
if ($t110) { break 1; }
$l2 = $l7;
break 2;
} while (false);
$l1 = $l1;
$l3 = ((((($l8 << (2 & 31)) & 0xFFFFFFFF) + $l5) & 0xFFFFFFFF) + 412) & 0xFFFFFFFF;
$l8 = $l7;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
$t111 = $l3; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$l7 = unpack('V', $__astroPHP_M, $t111)[1];
$l8 = $l8;
$t112 = $l7 + 400; $t113 = $l8; if ($t112 < 0 || $t112 + 2 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255);
$t114 = $l7 + 264; $t115 = $l5; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255); $__astroPHP_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroPHP_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroPHP_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$l7 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l1 = $l7;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l2 = ($l8 + 1) & 0xFFFFFFFF;
$l8 = $l2;
$l2 = $l2;
$t116 = $l7;
if ($t116) { continue 1; }
break;
}
} while (false);
$l3 = $l2;
$t117 = ($l10 < 3);
if ($t117) { break 1; }
$l1 = ((((($l3 << (2 & 31)) & 0xFFFFFFFF) + $l5) & 0xFFFFFFFF) + 420) & 0xFFFFFFFF;
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
$t118 = (($l1 + 4294967284) & 0xFFFFFFFF); if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$l8 = unpack('V', $__astroPHP_M, $t118)[1];
$l3 = $l3;
$t119 = $l8 + 400; $t120 = $l3; if ($t119 < 0 || $t119 + 2 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255); $__astroPHP_M[$t119 + 1] = chr(($t120 >> 8) & 255);
$t121 = $l8 + 264; $t122 = $l5; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255); $__astroPHP_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroPHP_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroPHP_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = (($l1 + 4294967288) & 0xFFFFFFFF); if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$l8 = unpack('V', $__astroPHP_M, $t123)[1];
$t124 = $l8 + 400; $t125 = ($l3 + 1) & 0xFFFFFFFF; if ($t124 < 0 || $t124 + 2 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255); $__astroPHP_M[$t124 + 1] = chr(($t125 >> 8) & 255);
$t126 = $l8 + 264; $t127 = $l5; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255); $__astroPHP_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroPHP_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroPHP_M[$t126 + 3] = chr(($t127 >> 24) & 255);
$t128 = (($l1 + 4294967292) & 0xFFFFFFFF); if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$l8 = unpack('V', $__astroPHP_M, $t128)[1];
$t129 = $l8 + 400; $t130 = ($l3 + 2) & 0xFFFFFFFF; if ($t129 < 0 || $t129 + 2 > $__astroPHP_N) __oob($t129);
$__astroPHP_M[$t129] = chr($t130 & 255); $__astroPHP_M[$t129 + 1] = chr(($t130 >> 8) & 255);
$t131 = $l8 + 264; $t132 = $l5; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$__astroPHP_M[$t131] = chr($t132 & 255); $__astroPHP_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroPHP_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroPHP_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$t133 = $l1; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$l8 = unpack('V', $__astroPHP_M, $t133)[1];
$t134 = $l8 + 400; $t135 = ($l3 + 3) & 0xFFFFFFFF; if ($t134 < 0 || $t134 + 2 > $__astroPHP_N) __oob($t134);
$__astroPHP_M[$t134] = chr($t135 & 255); $__astroPHP_M[$t134 + 1] = chr(($t135 >> 8) & 255);
$t136 = $l8 + 264; $t137 = $l5; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$__astroPHP_M[$t136] = chr($t137 & 255); $__astroPHP_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroPHP_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroPHP_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
$l8 = ($l3 + 4) & 0xFFFFFFFF;
$l3 = $l8;
$t138 = ($l9 !== $l8);
if ($t138) { continue 1; }
break;
}
} while (false);
$t139 = $l6 + 72; if ($t139 < 0 || $t139 + 8 > $__astroPHP_N) __oob($t139);
$t140 = $l0 + 48; $t141 = unpack('P', $__astroPHP_M, $t139)[1]; if ($t140 < 0 || $t140 + 8 > $__astroPHP_N) __oob($t140);
__st64($__astroPHP_M, $t140, $t141);
$t142 = $l6 + 64; if ($t142 < 0 || $t142 + 8 > $__astroPHP_N) __oob($t142);
$t143 = $l0 + 40; $t144 = unpack('P', $__astroPHP_M, $t142)[1]; if ($t143 < 0 || $t143 + 8 > $__astroPHP_N) __oob($t143);
__st64($__astroPHP_M, $t143, $t144);
$t145 = $l6 + 56; if ($t145 < 0 || $t145 + 8 > $__astroPHP_N) __oob($t145);
$t146 = $l0 + 32; $t147 = unpack('P', $__astroPHP_M, $t145)[1]; if ($t146 < 0 || $t146 + 8 > $__astroPHP_N) __oob($t146);
__st64($__astroPHP_M, $t146, $t147);
$t148 = $l6 + 48; if ($t148 < 0 || $t148 + 8 > $__astroPHP_N) __oob($t148);
$t149 = $l0 + 24; $t150 = unpack('P', $__astroPHP_M, $t148)[1]; if ($t149 < 0 || $t149 + 8 > $__astroPHP_N) __oob($t149);
__st64($__astroPHP_M, $t149, $t150);
$t151 = $l6 + 40; if ($t151 < 0 || $t151 + 8 > $__astroPHP_N) __oob($t151);
$t152 = $l0 + 16; $t153 = unpack('P', $__astroPHP_M, $t151)[1]; if ($t152 < 0 || $t152 + 8 > $__astroPHP_N) __oob($t152);
__st64($__astroPHP_M, $t152, $t153);
$t154 = $l6 + 32; if ($t154 < 0 || $t154 + 8 > $__astroPHP_N) __oob($t154);
$t155 = $l0 + 8; $t156 = unpack('P', $__astroPHP_M, $t154)[1]; if ($t155 < 0 || $t155 + 8 > $__astroPHP_N) __oob($t155);
__st64($__astroPHP_M, $t155, $t156);
$t157 = $l6 + 24; if ($t157 < 0 || $t157 + 8 > $__astroPHP_N) __oob($t157);
$t158 = $l0; $t159 = unpack('P', $__astroPHP_M, $t157)[1]; if ($t158 < 0 || $t158 + 8 > $__astroPHP_N) __oob($t158);
__st64($__astroPHP_M, $t158, $t159);
} while (false);
$__astroPHP_G0 = ($l6 + 80) & 0xFFFFFFFF;
return;
} while (false);
C1867::f1867(1060752, 53, 1060808);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
