<?php
namespace AstroPHP\Internal\Generated;
function f2698($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l4 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l4 + 16; $t1 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 12; $t3 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l4 + 44; $t5 = 14; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l4 + 36; $t7 = 14; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l4 + 32; $t9 = 1103404; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l4 + 40; $t11 = ($l4 + 12) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
f2689(($l4 + 20) & 0xFFFFFFFF, 1049059, ($l4 + 32) & 0xFFFFFFFF);
$t12 = f2632(($l4 + 20) & 0xFFFFFFFF);
$t13 = f2628($t12, $l0, $l1);
$t14 = f2633($t13, 1103722, 33);
$l3 = $t14;
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2699($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 24; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
do {
do {
do {
do {
$t1 = f2674($l1, 45);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = $l1 + 24; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
f2686(($l2 + 16) & 0xFFFFFFFF, $l1);
do {
$t4 = $l2 + 16; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) !== 1);
if ($t5) { break 1; }
$t6 = $l2 + 20; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l4 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ((($l4 + 4294967204) & 0xFFFFFFFF) < 2);
if ($t7) { break 1; }
$t8 = ($l4 === 45);
if ($t8) { break 1; }
$l5 = 8;
do {
$t9 = $l1 + 20; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l6 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l1 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ($l6 >= (unpack('V', $__astroPHP_M, $t10)[1]));
if ($t11) { break 1; }
$t12 = $l1 + 4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = (((unpack('V', $__astroPHP_M, $t12)[1]) + (($l6 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 12; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l5 = 67848 >> ((((ord($__astroPHP_M[$t13])) << (3 & 31)) & 0xFFFFFFFF) & 31);
} while (false);
f2687($l1);
$t14 = $l1 + 24; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l7 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l1 + 56; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l6 = unpack('V', $__astroPHP_M, $t15)[1];
do {
do {
$t16 = $l1 + 52; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l8 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l8 + 8; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l9 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l9 + 16; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l1 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = ($l1 < 16);
if ($t19) { break 1; }
$l1 = (($l1 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t20 = $l9; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = ($l1 < (unpack('V', $__astroPHP_M, $t20)[1]));
if ($t21) { break 1; }
$t22 = $l9 + 16; $t23 = $l1; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
break 2;
} while (false);
$t24 = f2853($l8, 4, 16);
$l1 = $t24;
$t25 = ($l1 === 0);
if ($t25) { break 5; }
} while (false);
$t26 = $l1 + 12; $t27 = $l5; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255);
$t28 = $l1 + 8; $t29 = $l4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1 + 4; $t31 = ($l6 + $l7) & 0xFFFFFFFF; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l1; $t33 = ($l6 + $l3) & 0xFFFFFFFF; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0 + 4; $t35 = $l1; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0; $t37 = 3; if ($t36 < 0 || $t36 + 1 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255);
break 7;
} while (false);
do {
$t38 = f2674($l1, 92);
$t39 = $t38;
if ($t39) { break 1; }
$t40 = $l0 + 4; $t41 = 0; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l0; $t43 = 255; if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255);
break 7;
} while (false);
f2686(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
do {
$t44 = $l2 + 8; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = ((unpack('V', $__astroPHP_M, $t44)[1]) !== 1);
if ($t45) { break 1; }
$t46 = $l2 + 12; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = ((unpack('V', $__astroPHP_M, $t46)[1]) === 99);
if ($t47) { break 2; }
} while (false);
do {
do {
do {
do {
do {
$t48 = f2674($l1, 98);
$t49 = $t48;
if ($t49) { break 1; }
$t50 = $l1 + 48; if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$t51 = ((ord($__astroPHP_M[$t50])) === 0);
if ($t51) { break 5; }
$t52 = f2674($l1, 45);
$t53 = ($t52 === 0);
if ($t53) { break 4; }
$t54 = $l1 + 24; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l9 = unpack('V', $__astroPHP_M, $t54)[1];
$t55 = $l1 + 56; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l4 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = $l1 + 52; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l5 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = $l5 + 8; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l6 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = $l6 + 16; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l1 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = ($l1 < 16);
if ($t59) { break 2; }
$l1 = (($l1 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t60 = $l6; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = ($l1 < (unpack('V', $__astroPHP_M, $t60)[1]));
if ($t61) { break 2; }
$t62 = $l6 + 16; $t63 = $l1; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
break 3;
} while (false);
$t64 = $l1 + 24; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l9 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = $l1 + 56; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l4 = unpack('V', $__astroPHP_M, $t65)[1];
do {
do {
$t66 = $l1 + 52; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l5 = unpack('V', $__astroPHP_M, $t66)[1];
$t67 = $l5 + 8; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l6 = unpack('V', $__astroPHP_M, $t67)[1];
$t68 = $l6 + 16; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l1 = unpack('V', $__astroPHP_M, $t68)[1];
$t69 = ($l1 < 16);
if ($t69) { break 1; }
$l1 = (($l1 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t70 = $l6; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = ($l1 < (unpack('V', $__astroPHP_M, $t70)[1]));
if ($t71) { break 1; }
$t72 = $l6 + 16; $t73 = $l1; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
break 2;
} while (false);
$t74 = f2853($l5, 4, 16);
$l1 = $t74;
$t75 = ($l1 === 0);
if ($t75) { break 9; }
} while (false);
$t76 = $l1 + 12; $t77 = 7; if ($t76 < 0 || $t76 + 1 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255);
$t78 = $l1 + 8; $t79 = 8; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l1 + 4; $t81 = ($l4 + $l9) & 0xFFFFFFFF; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l1; $t83 = ($l4 + $l3) & 0xFFFFFFFF; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
break 9;
} while (false);
$t84 = f2853($l5, 4, 16);
$l1 = $t84;
$t85 = ($l1 === 0);
if ($t85) { break 7; }
} while (false);
$t86 = $l1 + 12; $t87 = 7; if ($t86 < 0 || $t86 + 1 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255);
$t88 = $l1 + 8; $t89 = 45; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l1 + 4; $t91 = ($l4 + $l9) & 0xFFFFFFFF; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l1; $t93 = ($l4 + $l3) & 0xFFFFFFFF; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
break 7;
} while (false);
$t94 = $l1 + 48; if ($t94 < 0 || $t94 + 1 > $__astroPHP_N) __oob($t94);
$t95 = ord($__astroPHP_M[$t94]);
if ($t95) { break 4; }
} while (false);
$t96 = $l1 + 24; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$l4 = unpack('V', $__astroPHP_M, $t96)[1];
$t97 = $l1 + 20; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$l6 = unpack('V', $__astroPHP_M, $t97)[1];
$t98 = f2674($l1, 99);
$t99 = ($t98 === 0);
if ($t99) { break 3; }
f2686($l2, $l1);
do {
$t100 = $l2; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$t101 = ((unpack('V', $__astroPHP_M, $t100)[1]) !== 1);
if ($t101) { break 1; }
do {
$t102 = $l2 + 4; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$l9 = unpack('V', $__astroPHP_M, $t102)[1];
$t103 = ($l9 === 45);
if ($t103) { break 1; }
$t104 = ((((int)((((($l9 ^ 55296) + 4294965248) & 0xFFFFFFFF) < 1112064))) & ((int)(((($l9 + 4294967248) & 0xFFFFFFFF) < 10)))) === 0);
if ($t104) { break 2; }
} while (false);
f2687($l1);
$t105 = $l1 + 24; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$l5 = unpack('V', $__astroPHP_M, $t105)[1];
$t106 = $l1 + 56; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l4 = unpack('V', $__astroPHP_M, $t106)[1];
do {
do {
$t107 = $l1 + 52; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$l7 = unpack('V', $__astroPHP_M, $t107)[1];
$t108 = $l7 + 8; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$l6 = unpack('V', $__astroPHP_M, $t108)[1];
$t109 = $l6 + 16; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$l1 = unpack('V', $__astroPHP_M, $t109)[1];
$t110 = ($l1 < 16);
if ($t110) { break 1; }
$l1 = (($l1 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t111 = $l6; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$t112 = ($l1 < (unpack('V', $__astroPHP_M, $t111)[1]));
if ($t112) { break 1; }
$t113 = $l6 + 16; $t114 = $l1; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255); $__astroPHP_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroPHP_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroPHP_M[$t113 + 3] = chr(($t114 >> 24) & 255);
break 2;
} while (false);
$t115 = f2853($l7, 4, 16);
$l1 = $t115;
$t116 = ($l1 === 0);
if ($t116) { break 6; }
} while (false);
$t117 = $l1 + 12; $t118 = 0; if ($t117 < 0 || $t117 + 1 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255);
$t119 = $l1 + 8; $t120 = $l9; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255); $__astroPHP_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroPHP_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroPHP_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l1 + 4; $t122 = ($l4 + $l5) & 0xFFFFFFFF; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255); $__astroPHP_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroPHP_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroPHP_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l1; $t124 = ($l4 + $l3) & 0xFFFFFFFF; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$__astroPHP_M[$t123] = chr($t124 & 255); $__astroPHP_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroPHP_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroPHP_M[$t123 + 3] = chr(($t124 >> 24) & 255);
break 6;
} while (false);
$t125 = $l1 + 24; $t126 = $l4; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$__astroPHP_M[$t125] = chr($t126 & 255); $__astroPHP_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroPHP_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroPHP_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l1 + 20; $t128 = $l6; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$__astroPHP_M[$t127] = chr($t128 & 255); $__astroPHP_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroPHP_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroPHP_M[$t127 + 3] = chr(($t128 >> 24) & 255);
break 3;
} while (false);
$t129 = $l1 + 24; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$l9 = unpack('V', $__astroPHP_M, $t129)[1];
$t130 = $l1 + 56; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$l4 = unpack('V', $__astroPHP_M, $t130)[1];
do {
do {
$t131 = $l1 + 52; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$l5 = unpack('V', $__astroPHP_M, $t131)[1];
$t132 = $l5 + 8; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$l6 = unpack('V', $__astroPHP_M, $t132)[1];
$t133 = $l6 + 16; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$l1 = unpack('V', $__astroPHP_M, $t133)[1];
$t134 = ($l1 < 16);
if ($t134) { break 1; }
$l1 = (($l1 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t135 = $l6; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$t136 = ($l1 < (unpack('V', $__astroPHP_M, $t135)[1]));
if ($t136) { break 1; }
$t137 = $l6 + 16; $t138 = $l1; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$__astroPHP_M[$t137] = chr($t138 & 255); $__astroPHP_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroPHP_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroPHP_M[$t137 + 3] = chr(($t138 >> 24) & 255);
break 2;
} while (false);
$t139 = f2853($l5, 4, 16);
$l1 = $t139;
$t140 = ($l1 === 0);
if ($t140) { break 4; }
} while (false);
$t141 = $l1 + 12; $t142 = 8; if ($t141 < 0 || $t141 + 1 > $__astroPHP_N) __oob($t141);
$__astroPHP_M[$t141] = chr($t142 & 255);
$t143 = $l1 + 8; $t144 = 92; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$__astroPHP_M[$t143] = chr($t144 & 255); $__astroPHP_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroPHP_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroPHP_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$t145 = $l1 + 4; $t146 = ($l4 + $l9) & 0xFFFFFFFF; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$__astroPHP_M[$t145] = chr($t146 & 255); $__astroPHP_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroPHP_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroPHP_M[$t145 + 3] = chr(($t146 >> 24) & 255);
$t147 = $l1; $t148 = ($l4 + $l3) & 0xFFFFFFFF; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$__astroPHP_M[$t147] = chr($t148 & 255); $__astroPHP_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroPHP_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroPHP_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$t149 = $l0 + 4; $t150 = $l1; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
$__astroPHP_M[$t149] = chr($t150 & 255); $__astroPHP_M[$t149 + 1] = chr(($t150 >> 8) & 255); $__astroPHP_M[$t149 + 2] = chr(($t150 >> 16) & 255); $__astroPHP_M[$t149 + 3] = chr(($t150 >> 24) & 255);
$t151 = $l0; $t152 = 3; if ($t151 < 0 || $t151 + 1 > $__astroPHP_N) __oob($t151);
$__astroPHP_M[$t151] = chr($t152 & 255);
break 6;
} while (false);
$t153 = $l1 + 24; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$l9 = unpack('V', $__astroPHP_M, $t153)[1];
$t154 = $l1 + 56; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$l4 = unpack('V', $__astroPHP_M, $t154)[1];
do {
do {
$t155 = $l1 + 52; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$l5 = unpack('V', $__astroPHP_M, $t155)[1];
$t156 = $l5 + 8; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$l6 = unpack('V', $__astroPHP_M, $t156)[1];
$t157 = $l6 + 16; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$l1 = unpack('V', $__astroPHP_M, $t157)[1];
$t158 = ($l1 < 16);
if ($t158) { break 1; }
$l1 = (($l1 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t159 = $l6; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$t160 = ($l1 < (unpack('V', $__astroPHP_M, $t159)[1]));
if ($t160) { break 1; }
$t161 = $l6 + 16; $t162 = $l1; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$__astroPHP_M[$t161] = chr($t162 & 255); $__astroPHP_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroPHP_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroPHP_M[$t161 + 3] = chr(($t162 >> 24) & 255);
break 2;
} while (false);
$t163 = f2853($l5, 4, 16);
$l1 = $t163;
$t164 = ($l1 === 0);
if ($t164) { break 3; }
} while (false);
$t165 = $l1 + 12; $t166 = 8; if ($t165 < 0 || $t165 + 1 > $__astroPHP_N) __oob($t165);
$__astroPHP_M[$t165] = chr($t166 & 255);
$t167 = $l1 + 8; $t168 = 45; if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
$__astroPHP_M[$t167] = chr($t168 & 255); $__astroPHP_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroPHP_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroPHP_M[$t167 + 3] = chr(($t168 >> 24) & 255);
$t169 = $l1 + 4; $t170 = ($l4 + $l9) & 0xFFFFFFFF; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$__astroPHP_M[$t169] = chr($t170 & 255); $__astroPHP_M[$t169 + 1] = chr(($t170 >> 8) & 255); $__astroPHP_M[$t169 + 2] = chr(($t170 >> 16) & 255); $__astroPHP_M[$t169 + 3] = chr(($t170 >> 24) & 255);
$t171 = $l1; $t172 = ($l4 + $l3) & 0xFFFFFFFF; if ($t171 < 0 || $t171 + 4 > $__astroPHP_N) __oob($t171);
$__astroPHP_M[$t171] = chr($t172 & 255); $__astroPHP_M[$t171 + 1] = chr(($t172 >> 8) & 255); $__astroPHP_M[$t171 + 2] = chr(($t172 >> 16) & 255); $__astroPHP_M[$t171 + 3] = chr(($t172 >> 24) & 255);
$t173 = $l0 + 4; $t174 = $l1; if ($t173 < 0 || $t173 + 4 > $__astroPHP_N) __oob($t173);
$__astroPHP_M[$t173] = chr($t174 & 255); $__astroPHP_M[$t173 + 1] = chr(($t174 >> 8) & 255); $__astroPHP_M[$t173 + 2] = chr(($t174 >> 16) & 255); $__astroPHP_M[$t173 + 3] = chr(($t174 >> 24) & 255);
$t175 = $l0; $t176 = 3; if ($t175 < 0 || $t175 + 1 > $__astroPHP_N) __oob($t175);
$__astroPHP_M[$t175] = chr($t176 & 255);
break 5;
} while (false);
f2700(($l2 + 52) & 0xFFFFFFFF, $l1, $l3);
do {
$t177 = $l2 + 60; if ($t177 < 0 || $t177 + 1 > $__astroPHP_N) __oob($t177);
$t178 = ((ord($__astroPHP_M[$t177])) === 255);
if ($t178) { break 1; }
do {
do {
$t179 = $l1 + 52; if ($t179 < 0 || $t179 + 4 > $__astroPHP_N) __oob($t179);
$l4 = unpack('V', $__astroPHP_M, $t179)[1];
$t180 = $l4 + 8; if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$l3 = unpack('V', $__astroPHP_M, $t180)[1];
$t181 = $l3 + 16; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$l1 = unpack('V', $__astroPHP_M, $t181)[1];
$t182 = ($l1 < 12);
if ($t182) { break 1; }
$l1 = (($l1 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t183 = $l3; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$t184 = ($l1 < (unpack('V', $__astroPHP_M, $t183)[1]));
if ($t184) { break 1; }
$t185 = $l3 + 16; $t186 = $l1; if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$__astroPHP_M[$t185] = chr($t186 & 255); $__astroPHP_M[$t185 + 1] = chr(($t186 >> 8) & 255); $__astroPHP_M[$t185 + 2] = chr(($t186 >> 16) & 255); $__astroPHP_M[$t185 + 3] = chr(($t186 >> 24) & 255);
break 2;
} while (false);
$t187 = f2853($l4, 4, 12);
$l1 = $t187;
$t188 = ($l1 === 0);
if ($t188) { break 3; }
} while (false);
$t189 = $l2 + 60; if ($t189 < 0 || $t189 + 4 > $__astroPHP_N) __oob($t189);
$t190 = $l1 + 8; $t191 = unpack('V', $__astroPHP_M, $t189)[1]; if ($t190 < 0 || $t190 + 4 > $__astroPHP_N) __oob($t190);
$__astroPHP_M[$t190] = chr($t191 & 255); $__astroPHP_M[$t190 + 1] = chr(($t191 >> 8) & 255); $__astroPHP_M[$t190 + 2] = chr(($t191 >> 16) & 255); $__astroPHP_M[$t190 + 3] = chr(($t191 >> 24) & 255);
$t192 = $l2 + 52; if ($t192 < 0 || $t192 + 8 > $__astroPHP_N) __oob($t192);
$t193 = $l1; $t194 = unpack('P', $__astroPHP_M, $t192)[1]; if ($t193 < 0 || $t193 + 8 > $__astroPHP_N) __oob($t193);
__st64($__astroPHP_M, $t193, $t194);
$l3 = 1;
break 4;
} while (false);
f2701(($l2 + 24) & 0xFFFFFFFF, $l1, $l3);
$t195 = $l2 + 24; if ($t195 < 0 || $t195 + 4 > $__astroPHP_N) __oob($t195);
$l4 = unpack('V', $__astroPHP_M, $t195)[1];
do {
do {
$t196 = $l2 + 49; if ($t196 < 0 || $t196 + 1 > $__astroPHP_N) __oob($t196);
$l6 = ord($__astroPHP_M[$t196]);
$t197 = ($l6 === 255);
if ($t197) { break 1; }
$t198 = $l2 + 41; if ($t198 < 0 || $t198 + 8 > $__astroPHP_N) __oob($t198);
$t199 = $l2 + 77; $t200 = unpack('P', $__astroPHP_M, $t198)[1]; if ($t199 < 0 || $t199 + 8 > $__astroPHP_N) __oob($t199);
__st64($__astroPHP_M, $t199, $t200);
$t201 = $l2 + 36; if ($t201 < 0 || $t201 + 8 > $__astroPHP_N) __oob($t201);
$t202 = $l2 + 72; $t203 = unpack('P', $__astroPHP_M, $t201)[1]; if ($t202 < 0 || $t202 + 8 > $__astroPHP_N) __oob($t202);
__st64($__astroPHP_M, $t202, $t203);
$t204 = $l2 + 28; if ($t204 < 0 || $t204 + 8 > $__astroPHP_N) __oob($t204);
$t205 = $l2 + 64; $t206 = unpack('P', $__astroPHP_M, $t204)[1]; if ($t205 < 0 || $t205 + 8 > $__astroPHP_N) __oob($t205);
__st64($__astroPHP_M, $t205, $t206);
do {
$t207 = ($l6 === 2);
if ($t207) { break 1; }
$t208 = $l2 + 50; if ($t208 < 0 || $t208 + 2 > $__astroPHP_N) __oob($t208);
$l9 = (ord($__astroPHP_M[$t208]) | (ord($__astroPHP_M[$t208 + 1]) << 8));
do {
do {
$t209 = $l1 + 52; if ($t209 < 0 || $t209 + 4 > $__astroPHP_N) __oob($t209);
$l5 = unpack('V', $__astroPHP_M, $t209)[1];
$t210 = $l5 + 8; if ($t210 < 0 || $t210 + 4 > $__astroPHP_N) __oob($t210);
$l3 = unpack('V', $__astroPHP_M, $t210)[1];
$t211 = $l3 + 16; if ($t211 < 0 || $t211 + 4 > $__astroPHP_N) __oob($t211);
$l1 = unpack('V', $__astroPHP_M, $t211)[1];
$t212 = ($l1 < 28);
if ($t212) { break 1; }
$l1 = (($l1 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t213 = $l3; if ($t213 < 0 || $t213 + 4 > $__astroPHP_N) __oob($t213);
$t214 = ($l1 < (unpack('V', $__astroPHP_M, $t213)[1]));
if ($t214) { break 1; }
$t215 = $l3 + 16; $t216 = $l1; if ($t215 < 0 || $t215 + 4 > $__astroPHP_N) __oob($t215);
$__astroPHP_M[$t215] = chr($t216 & 255); $__astroPHP_M[$t215 + 1] = chr(($t216 >> 8) & 255); $__astroPHP_M[$t215 + 2] = chr(($t216 >> 16) & 255); $__astroPHP_M[$t215 + 3] = chr(($t216 >> 24) & 255);
break 2;
} while (false);
$t217 = f2853($l5, 4, 28);
$l1 = $t217;
$t218 = ($l1 === 0);
if ($t218) { break 5; }
} while (false);
$t219 = $l1; $t220 = $l4; if ($t219 < 0 || $t219 + 4 > $__astroPHP_N) __oob($t219);
$__astroPHP_M[$t219] = chr($t220 & 255); $__astroPHP_M[$t219 + 1] = chr(($t220 >> 8) & 255); $__astroPHP_M[$t219 + 2] = chr(($t220 >> 16) & 255); $__astroPHP_M[$t219 + 3] = chr(($t220 >> 24) & 255);
$t221 = $l2 + 64; if ($t221 < 0 || $t221 + 8 > $__astroPHP_N) __oob($t221);
$t222 = $l1 + 4; $t223 = unpack('P', $__astroPHP_M, $t221)[1]; if ($t222 < 0 || $t222 + 8 > $__astroPHP_N) __oob($t222);
__st64($__astroPHP_M, $t222, $t223);
$t224 = $l2 + 72; if ($t224 < 0 || $t224 + 8 > $__astroPHP_N) __oob($t224);
$t225 = $l1 + 12; $t226 = unpack('P', $__astroPHP_M, $t224)[1]; if ($t225 < 0 || $t225 + 8 > $__astroPHP_N) __oob($t225);
__st64($__astroPHP_M, $t225, $t226);
$t227 = $l2 + 77; if ($t227 < 0 || $t227 + 8 > $__astroPHP_N) __oob($t227);
$t228 = $l1 + 17; $t229 = unpack('P', $__astroPHP_M, $t227)[1]; if ($t228 < 0 || $t228 + 8 > $__astroPHP_N) __oob($t228);
__st64($__astroPHP_M, $t228, $t229);
$t230 = $l1 + 26; $t231 = $l9; if ($t230 < 0 || $t230 + 2 > $__astroPHP_N) __oob($t230);
$__astroPHP_M[$t230] = chr($t231 & 255); $__astroPHP_M[$t230 + 1] = chr(($t231 >> 8) & 255);
$t232 = $l1 + 25; $t233 = $l6; if ($t232 < 0 || $t232 + 1 > $__astroPHP_N) __oob($t232);
$__astroPHP_M[$t232] = chr($t233 & 255);
$l3 = 2;
break 6;
} while (false);
f2702(($l2 + 24) & 0xFFFFFFFF, $l1, $l3);
$t234 = $l2 + 24; if ($t234 < 0 || $t234 + 4 > $__astroPHP_N) __oob($t234);
$l4 = unpack('V', $__astroPHP_M, $t234)[1];
$t235 = $l2 + 36; if ($t235 < 0 || $t235 + 1 > $__astroPHP_N) __oob($t235);
$l6 = ord($__astroPHP_M[$t235]);
$t236 = ($l6 === 254);
if ($t236) { break 1; }
$t237 = $l2 + 37; if ($t237 < 0 || $t237 + 2 > $__astroPHP_N) __oob($t237);
$t238 = $l2 + 92; $t239 = (ord($__astroPHP_M[$t237]) | (ord($__astroPHP_M[$t237 + 1]) << 8)); if ($t238 < 0 || $t238 + 2 > $__astroPHP_N) __oob($t238);
$__astroPHP_M[$t238] = chr($t239 & 255); $__astroPHP_M[$t238 + 1] = chr(($t239 >> 8) & 255);
$t240 = $l2 + 39; if ($t240 < 0 || $t240 + 1 > $__astroPHP_N) __oob($t240);
$t241 = $l2 + 94; $t242 = ord($__astroPHP_M[$t240]); if ($t241 < 0 || $t241 + 1 > $__astroPHP_N) __oob($t241);
$__astroPHP_M[$t241] = chr($t242 & 255);
$t243 = ($l6 === 255);
if ($t243) { break 2; }
$t244 = $l2 + 28; if ($t244 < 0 || $t244 + 8 > $__astroPHP_N) __oob($t244);
$l10 = unpack('P', $__astroPHP_M, $t244)[1];
do {
do {
$t245 = $l1 + 52; if ($t245 < 0 || $t245 + 4 > $__astroPHP_N) __oob($t245);
$l9 = unpack('V', $__astroPHP_M, $t245)[1];
$t246 = $l9 + 8; if ($t246 < 0 || $t246 + 4 > $__astroPHP_N) __oob($t246);
$l3 = unpack('V', $__astroPHP_M, $t246)[1];
$t247 = $l3 + 16; if ($t247 < 0 || $t247 + 4 > $__astroPHP_N) __oob($t247);
$l1 = unpack('V', $__astroPHP_M, $t247)[1];
$t248 = ($l1 < 16);
if ($t248) { break 1; }
$l1 = (($l1 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t249 = $l3; if ($t249 < 0 || $t249 + 4 > $__astroPHP_N) __oob($t249);
$t250 = ($l1 < (unpack('V', $__astroPHP_M, $t249)[1]));
if ($t250) { break 1; }
$t251 = $l3 + 16; $t252 = $l1; if ($t251 < 0 || $t251 + 4 > $__astroPHP_N) __oob($t251);
$__astroPHP_M[$t251] = chr($t252 & 255); $__astroPHP_M[$t251 + 1] = chr(($t252 >> 8) & 255); $__astroPHP_M[$t251 + 2] = chr(($t252 >> 16) & 255); $__astroPHP_M[$t251 + 3] = chr(($t252 >> 24) & 255);
break 2;
} while (false);
$t253 = f2853($l9, 4, 16);
$l1 = $t253;
$t254 = ($l1 === 0);
if ($t254) { break 4; }
} while (false);
$t255 = $l1 + 12; $t256 = $l6; if ($t255 < 0 || $t255 + 1 > $__astroPHP_N) __oob($t255);
$__astroPHP_M[$t255] = chr($t256 & 255);
$t257 = $l1 + 4; $t258 = $l10; if ($t257 < 0 || $t257 + 8 > $__astroPHP_N) __oob($t257);
__st64($__astroPHP_M, $t257, $t258);
$t259 = $l1; $t260 = $l4; if ($t259 < 0 || $t259 + 4 > $__astroPHP_N) __oob($t259);
$__astroPHP_M[$t259] = chr($t260 & 255); $__astroPHP_M[$t259 + 1] = chr(($t260 >> 8) & 255); $__astroPHP_M[$t259 + 2] = chr(($t260 >> 16) & 255); $__astroPHP_M[$t259 + 3] = chr(($t260 >> 24) & 255);
$t261 = $l2 + 92; if ($t261 < 0 || $t261 + 2 > $__astroPHP_N) __oob($t261);
$t262 = $l1 + 13; $t263 = (ord($__astroPHP_M[$t261]) | (ord($__astroPHP_M[$t261 + 1]) << 8)); if ($t262 < 0 || $t262 + 2 > $__astroPHP_N) __oob($t262);
$__astroPHP_M[$t262] = chr($t263 & 255); $__astroPHP_M[$t262 + 1] = chr(($t263 >> 8) & 255);
$t264 = $l2 + 94; if ($t264 < 0 || $t264 + 1 > $__astroPHP_N) __oob($t264);
$t265 = $l1 + 15; $t266 = ord($__astroPHP_M[$t264]); if ($t265 < 0 || $t265 + 1 > $__astroPHP_N) __oob($t265);
$__astroPHP_M[$t265] = chr($t266 & 255);
break 4;
} while (false);
$t267 = $l0; $t268 = 254; if ($t267 < 0 || $t267 + 1 > $__astroPHP_N) __oob($t267);
$__astroPHP_M[$t267] = chr($t268 & 255);
$t269 = $l0 + 4; $t270 = $l4; if ($t269 < 0 || $t269 + 4 > $__astroPHP_N) __oob($t269);
$__astroPHP_M[$t269] = chr($t270 & 255); $__astroPHP_M[$t269 + 1] = chr(($t270 >> 8) & 255); $__astroPHP_M[$t269 + 2] = chr(($t270 >> 16) & 255); $__astroPHP_M[$t269 + 3] = chr(($t270 >> 24) & 255);
break 5;
} while (false);
$t271 = $l1 + 56; if ($t271 < 0 || $t271 + 4 > $__astroPHP_N) __oob($t271);
$l4 = unpack('V', $__astroPHP_M, $t271)[1];
$t272 = $l1 + 24; if ($t272 < 0 || $t272 + 4 > $__astroPHP_N) __oob($t272);
$l1 = unpack('V', $__astroPHP_M, $t272)[1];
$t273 = $l2 + 68; $t274 = 14; if ($t273 < 0 || $t273 + 4 > $__astroPHP_N) __oob($t273);
$__astroPHP_M[$t273] = chr($t274 & 255); $__astroPHP_M[$t273 + 1] = chr(($t274 >> 8) & 255); $__astroPHP_M[$t273 + 2] = chr(($t274 >> 16) & 255); $__astroPHP_M[$t273 + 3] = chr(($t274 >> 24) & 255);
$t275 = $l2 + 64; $t276 = 1103404; if ($t275 < 0 || $t275 + 4 > $__astroPHP_N) __oob($t275);
$__astroPHP_M[$t275] = chr($t276 & 255); $__astroPHP_M[$t275 + 1] = chr(($t276 >> 8) & 255); $__astroPHP_M[$t275 + 2] = chr(($t276 >> 16) & 255); $__astroPHP_M[$t275 + 3] = chr(($t276 >> 24) & 255);
f2689(($l2 + 24) & 0xFFFFFFFF, 1058381, ($l2 + 64) & 0xFFFFFFFF);
$t277 = f2632(($l2 + 24) & 0xFFFFFFFF);
$t278 = f2628($t277, ($l4 + $l3) & 0xFFFFFFFF, ($l4 + $l1) & 0xFFFFFFFF);
$t279 = f2633($t278, 1103617, 71);
$l1 = $t279;
$t280 = $l0; $t281 = 254; if ($t280 < 0 || $t280 + 1 > $__astroPHP_N) __oob($t280);
$__astroPHP_M[$t280] = chr($t281 & 255);
$t282 = $l0 + 4; $t283 = $l1; if ($t282 < 0 || $t282 + 4 > $__astroPHP_N) __oob($t282);
$__astroPHP_M[$t282] = chr($t283 & 255); $__astroPHP_M[$t282 + 1] = chr(($t283 >> 8) & 255); $__astroPHP_M[$t282 + 2] = chr(($t283 >> 16) & 255); $__astroPHP_M[$t282 + 3] = chr(($t283 >> 24) & 255);
break 4;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 3;
} while (false);
$t284 = $l0 + 4; $t285 = $l1; if ($t284 < 0 || $t284 + 4 > $__astroPHP_N) __oob($t284);
$__astroPHP_M[$t284] = chr($t285 & 255); $__astroPHP_M[$t284 + 1] = chr(($t285 >> 8) & 255); $__astroPHP_M[$t284 + 2] = chr(($t285 >> 16) & 255); $__astroPHP_M[$t284 + 3] = chr(($t285 >> 24) & 255);
$t286 = $l0; $t287 = $l3; if ($t286 < 0 || $t286 + 1 > $__astroPHP_N) __oob($t286);
$__astroPHP_M[$t286] = chr($t287 & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2700($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
do {
do {
do {
$t0 = f2674($l1, 100);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$l3 = 0;
break 2;
} while (false);
do {
$t2 = f2674($l1, 68);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$l3 = 1;
break 2;
} while (false);
do {
$t4 = f2674($l1, 115);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l3 = 2;
break 2;
} while (false);
do {
$t6 = f2674($l1, 83);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$l3 = 3;
break 2;
} while (false);
do {
$t8 = f2674($l1, 119);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$l3 = 4;
break 2;
} while (false);
$l3 = 255;
$t10 = f2674($l1, 87);
$t11 = ($t10 === 0);
if ($t11) { break 2; }
$l3 = 5;
} while (false);
$t12 = $l1 + 56; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l4 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l1 + 24; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l0 + 4; $t15 = ($l4 + (unpack('V', $__astroPHP_M, $t13)[1])) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0; $t17 = ($l4 + $l2) & 0xFFFFFFFF; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
} while (false);
$t18 = $l0 + 8; $t19 = $l3; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2701($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$l4 = 2;
do {
$t0 = $l1 + 48; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) !== 1);
if ($t1) { break 1; }
do {
do {
$t2 = f2674($l1, 112);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$l5 = 0;
break 2;
} while (false);
$t4 = f2674($l1, 80);
$t5 = ($t4 === 0);
if ($t5) { break 2; }
$l5 = 1;
} while (false);
do {
do {
do {
$t6 = f2674($l1, 123);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$t8 = $l1 + 24; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l6 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l1 + 20; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l7 = unpack('V', $__astroPHP_M, $t9)[1];
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
f2686(($l3 + 32) & 0xFFFFFFFF, $l1);
do {
do {
do {
do {
$t10 = $l3 + 32; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = (((unpack('V', $__astroPHP_M, $t10)[1]) & 1) === 0);
if ($t11) { break 1; }
do {
$t12 = $l3 + 36; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l4 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = (((($l4 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t13) { break 1; }
$t14 = ($l4 === 95);
if ($t14) { break 5; }
$t15 = (((($l4 & 2097119) + 4294967231) & 0xFFFFFFFF) < 26);
if ($t15) { break 5; }
} while (false);
$t16 = $l1 + 24; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l4 = unpack('V', $__astroPHP_M, $t16)[1];
do {
$t17 = $l1 + 20; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = ($l7 !== (unpack('V', $__astroPHP_M, $t17)[1]));
if ($t18) { break 1; }
$t19 = ($l6 === $l4);
if ($t19) { break 2; }
} while (false);
f2688(($l3 + 24) & 0xFFFFFFFF, $l1, $l6, $l4);
$t20 = $l3 + 24; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l8 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = ($l8 === 0);
if ($t21) { break 1; }
$t22 = $l3 + 28; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l9 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = f2674($l1, 61);
$t24 = ($t23 === 0);
if ($t24) { break 1; }
$t25 = $l1 + 24; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l4 = unpack('V', $__astroPHP_M, $t25)[1];
f2734(($l3 + 16) & 0xFFFFFFFF, $l1);
$t26 = $l3 + 16; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l10 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = ($l10 === 0);
if ($t27) { break 1; }
$t28 = $l3 + 20; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l11 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = f2735($l8, $l9, $l10, $l11);
$t30 = ($t29 === 0);
if ($t30) { break 2; }
$l4 = 0;
break 7;
} while (false);
$t31 = $l1 + 24; $t32 = $l6; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l1 + 20; $t34 = $l7; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
f2734(($l3 + 8) & 0xFFFFFFFF, $l1);
$t35 = $l3 + 8; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l7 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = ($l7 === 0);
if ($t36) { break 7; }
$l8 = 1103257;
$l9 = 16;
do {
$t37 = $l3 + 12; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l11 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = f2735(1103257, 16, $l7, $l11);
$t39 = ($t38 === 0);
if ($t39) { break 1; }
$l4 = 0;
$l10 = $l7;
break 7;
} while (false);
$l10 = 0;
do {
$t40 = f2622(1114208, $l7, $l11);
$t41 = ($t40 === 0);
if ($t41) { break 1; }
$l4 = 0;
break 6;
} while (false);
do {
$t42 = f2622(1114472, $l7, $l11);
$t43 = $t42;
if ($t43) { break 1; }
$t44 = $l1 + 56; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l4 = unpack('V', $__astroPHP_M, $t44)[1];
$t45 = $l1 + 24; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = f2736(($l4 + $l6) & 0xFFFFFFFF, ($l4 + (unpack('V', $__astroPHP_M, $t45)[1])) & 0xFFFFFFFF, 1103273, 17);
$l1 = $t46;
break 3;
} while (false);
do {
$t47 = $l1 + 49; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$t48 = ((ord($__astroPHP_M[$t47])) === 0);
if ($t48) { break 1; }
$l4 = 1;
break 6;
} while (false);
$t49 = $l1 + 56; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l4 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = $l1 + 24; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l1 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = $l3 + 48; $t52 = $l11; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l3 + 44; $t54 = $l7; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l3 + 76; $t56 = 14; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l3 + 68; $t58 = 14; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l3 + 64; $t60 = 1103404; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l3 + 72; $t62 = ($l3 + 44) & 0xFFFFFFFF; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
f2689(($l3 + 52) & 0xFFFFFFFF, 1059193, ($l3 + 64) & 0xFFFFFFFF);
$t63 = f2632(($l3 + 52) & 0xFFFFFFFF);
$t64 = f2633($t63, 1104934, 45);
$t65 = f2628($t64, ($l4 + $l6) & 0xFFFFFFFF, ($l4 + $l1) & 0xFFFFFFFF);
$l1 = $t65;
break 2;
} while (false);
$t66 = $l1 + 56; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l2 = unpack('V', $__astroPHP_M, $t66)[1];
$t67 = $l1 + 24; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = f2736(($l2 + $l4) & 0xFFFFFFFF, ($l2 + (unpack('V', $__astroPHP_M, $t67)[1])) & 0xFFFFFFFF, 1103253, 4);
$l1 = $t68;
} while (false);
$t69 = $l0; $t70 = $l1; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
break 7;
} while (false);
f2687($l1);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = $l11;
$l8 = $l7;
} while (false);
$t71 = f2674($l1, 125);
$t72 = $t71;
if ($t72) { break 2; }
} while (false);
$t73 = $l1 + 56; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l4 = unpack('V', $__astroPHP_M, $t73)[1];
$t74 = $l1 + 24; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$t75 = f2698(($l4 + $l2) & 0xFFFFFFFF, ($l4 + (unpack('V', $__astroPHP_M, $t74)[1])) & 0xFFFFFFFF, 1103230, 23);
$t76 = $l0; $t77 = $t75; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
break 2;
} while (false);
$t78 = $l1 + 56; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$l7 = unpack('V', $__astroPHP_M, $t78)[1];
$t79 = $l1 + 24; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l1 = ($l7 + (unpack('V', $__astroPHP_M, $t79)[1])) & 0xFFFFFFFF;
$l2 = ($l7 + $l2) & 0xFFFFFFFF;
do {
$t80 = $l4 & $l5;
if ($t80) { break 1; }
$t81 = $l0 + 24; $t82 = $l5; if ($t81 < 0 || $t81 + 1 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255);
$t83 = $l0 + 20; $t84 = $l11; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l0 + 16; $t86 = $l10; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l0 + 12; $t88 = $l9; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255); $__astroPHP_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroPHP_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroPHP_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l0 + 8; $t90 = $l8; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l0 + 4; $t92 = $l1; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l0; $t94 = $l2; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
break 3;
} while (false);
$t95 = $l3 + 48; $t96 = $l9; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l3 + 44; $t98 = $l8; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroPHP_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroPHP_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l3 + 76; $t100 = 14; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l3 + 68; $t102 = 14; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l3 + 64; $t104 = 1103404; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255); $__astroPHP_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroPHP_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroPHP_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l3 + 72; $t106 = ($l3 + 44) & 0xFFFFFFFF; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255); $__astroPHP_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroPHP_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroPHP_M[$t105 + 3] = chr(($t106 >> 24) & 255);
f2689(($l3 + 52) & 0xFFFFFFFF, 1058637, ($l3 + 64) & 0xFFFFFFFF);
$t107 = f2632(($l3 + 52) & 0xFFFFFFFF);
$t108 = f2628($t107, $l2, $l1);
$t109 = f2633($t108, 1105258, 96);
$t110 = $l0; $t111 = $t109; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
} while (false);
$l4 = 255;
} while (false);
$t112 = $l0 + 25; $t113 = $l4; if ($t112 < 0 || $t112 + 1 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255);
$__astroPHP_G0 = ($l3 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2702($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
f2686(($l3 + 80) & 0xFFFFFFFF, $l1);
do {
do {
$t0 = $l3 + 80; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) !== 1);
if ($t1) { break 1; }
$t2 = $l3 + 84; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = (((($l4 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t3) { break 1; }
$l4 = ((__rotl32($l4, 31)) + 4294967245) & 0xFFFFFFFF;
$t4 = ($l4 > 8);
if ($t4) { break 1; }
$t5 = (((465 >> (($l4 & 65535) & 31)) & 1) === 0);
if ($t5) { break 1; }
$t6 = $l4 + 1114816; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l4 = ord($__astroPHP_M[$t6]);
f2687($l1);
$t7 = $l0 + 8; $t8 = $l4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1 + 56; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l4 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l1 + 24; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l0 + 4; $t12 = ($l4 + (unpack('V', $__astroPHP_M, $t10)[1])) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = ($l4 + $l2) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$l4 = 7;
break 2;
} while (false);
$t15 = $l1 + 24; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l5 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l1 + 20; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l6 = unpack('V', $__astroPHP_M, $t16)[1];
do {
$t17 = f2674($l1, 99);
$t18 = ($t17 === 0);
if ($t18) { break 1; }
f2686(($l3 + 72) & 0xFFFFFFFF, $l1);
do {
$t19 = $l3 + 72; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = ((unpack('V', $__astroPHP_M, $t19)[1]) !== 1);
if ($t20) { break 1; }
$t21 = $l3 + 76; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l4 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = (((($l4 ^ 55296) + 4294965248) & 0xFFFFFFFF) > 1112063);
if ($t22) { break 1; }
$t23 = (((($l4 & 2097119) + 4294967231) & 0xFFFFFFFF) >= 26);
if ($t23) { break 1; }
f2687($l1);
$t24 = $l0 + 8; $t25 = $l4 & 31; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l1 + 56; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l4 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = $l1 + 24; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l0 + 4; $t29 = ($l4 + (unpack('V', $__astroPHP_M, $t27)[1])) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0; $t31 = ($l4 + $l2) & 0xFFFFFFFF; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$l4 = 0;
break 3;
} while (false);
$t32 = $l1 + 24; $t33 = $l5; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l1 + 20; $t35 = $l6; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
} while (false);
f2686(($l3 + 64) & 0xFFFFFFFF, $l1);
do {
do {
$t36 = $l3 + 64; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = ((unpack('V', $__astroPHP_M, $t36)[1]) !== 1);
if ($t37) { break 1; }
$t38 = $l3 + 68; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = ((unpack('V', $__astroPHP_M, $t38)[1]) !== 48);
if ($t39) { break 1; }
f2715(($l3 + 56) & 0xFFFFFFFF, $l1);
$t40 = $l3 + 56; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = ((unpack('V', $__astroPHP_M, $t40)[1]) !== 1);
if ($t41) { break 2; }
$t42 = $l3 + 60; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l4 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = ((($l4 + 4294967238) & 0xFFFFFFFF) < 4294967286);
if ($t43) { break 2; }
$t44 = (((($l4 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t44) { break 2; }
} while (false);
do {
$t45 = f2674($l1, 120);
$t46 = ($t45 === 0);
if ($t46) { break 1; }
f2733(($l3 + 48) & 0xFFFFFFFF, $l1, 2);
$l4 = 1;
do {
$t47 = $l3 + 48; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = (((unpack('V', $__astroPHP_M, $t47)[1]) & 1) === 0);
if ($t48) { break 1; }
$t49 = $l3 + 52; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = $l0 + 8; $t51 = unpack('V', $__astroPHP_M, $t49)[1]; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l1 + 56; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l6 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = $l1 + 24; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l0 + 4; $t55 = ($l6 + (unpack('V', $__astroPHP_M, $t53)[1])) & 0xFFFFFFFF; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l0; $t57 = ($l6 + $l2) & 0xFFFFFFFF; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
break 4;
} while (false);
$t58 = $l1 + 24; $t59 = $l5; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l1 + 20; $t61 = $l6; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
} while (false);
$t62 = $l1 + 48; if ($t62 < 0 || $t62 + 1 > $__astroPHP_N) __oob($t62);
f2718(($l3 + 88) & 0xFFFFFFFF, $l1, ord($__astroPHP_M[$t62]));
$t63 = $l3 + 92; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l4 = unpack('V', $__astroPHP_M, $t63)[1];
do {
do {
do {
$t64 = $l3 + 88; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = unpack('V', $__astroPHP_M, $t64)[1];
if ($t65 === 0) { break 3; } elseif ($t65 === 1) { break 2; } elseif ($t65 === 2) { break 1; } else { break 2; }
} while (false);
$t66 = $l0; $t67 = $l4; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$l4 = 254;
break 4;
} while (false);
$t68 = $l0 + 8; $t69 = $l4; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l1 + 56; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l4 = unpack('V', $__astroPHP_M, $t70)[1];
$t71 = $l1 + 24; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = $l0 + 4; $t73 = ($l4 + (unpack('V', $__astroPHP_M, $t71)[1])) & 0xFFFFFFFF; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l0; $t75 = ($l4 + $l2) & 0xFFFFFFFF; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$l4 = 9;
break 3;
} while (false);
do {
do {
do {
do {
do {
$t76 = $l1 + 48; if ($t76 < 0 || $t76 + 1 > $__astroPHP_N) __oob($t76);
$t77 = ord($__astroPHP_M[$t76]);
if ($t77) { break 1; }
f2723(($l3 + 40) & 0xFFFFFFFF, $l1);
$t78 = $l3 + 40; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$t79 = ((unpack('V', $__astroPHP_M, $t78)[1]) !== 1);
if ($t79) { break 1; }
do {
$t80 = $l3 + 44; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l4 = unpack('V', $__astroPHP_M, $t80)[1];
$t81 = $l4;
if ($t81) { break 1; }
f2686(($l3 + 32) & 0xFFFFFFFF, $l1);
$t82 = $l3 + 32; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$t83 = ((unpack('V', $__astroPHP_M, $t82)[1]) !== 1);
if ($t83) { break 1; }
$l6 = 0;
$t84 = $l3 + 36; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$t85 = (((unpack('V', $__astroPHP_M, $t84)[1]) & 4294967294) === 56);
if ($t85) { break 4; }
} while (false);
f2723(($l3 + 24) & 0xFFFFFFFF, $l1);
do {
$t86 = $l3 + 24; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$t87 = ((unpack('V', $__astroPHP_M, $t86)[1]) === 1);
if ($t87) { break 1; }
$l6 = $l4;
break 4;
} while (false);
$t88 = $l3 + 28; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$l6 = unpack('V', $__astroPHP_M, $t88)[1];
f2723(($l3 + 16) & 0xFFFFFFFF, $l1);
$t89 = $l3 + 16; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$t90 = ((unpack('V', $__astroPHP_M, $t89)[1]) !== 1);
if ($t90) { break 2; }
$t91 = ($l4 > 3);
if ($t91) { break 2; }
$t92 = $l3 + 20; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$l6 = ((((($l6 << (3 & 31)) & 0xFFFFFFFF) + (($l4 << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + (unpack('V', $__astroPHP_M, $t92)[1])) & 0xFFFFFFFF;
break 3;
} while (false);
f2686(($l3 + 8) & 0xFFFFFFFF, $l1);
$l4 = 255;
$t93 = $l3 + 8; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$t94 = (((unpack('V', $__astroPHP_M, $t93)[1]) & 1) === 0);
if ($t94) { break 6; }
$t95 = $l3 + 12; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l6 = unpack('V', $__astroPHP_M, $t95)[1];
do {
$t96 = $l1 + 48; if ($t96 < 0 || $t96 + 1 > $__astroPHP_N) __oob($t96);
$t97 = ord($__astroPHP_M[$t96]);
if ($t97) { break 1; }
$t98 = $l1 + 50; if ($t98 < 0 || $t98 + 1 > $__astroPHP_N) __oob($t98);
$t99 = ord($__astroPHP_M[$t98]);
if ($t99) { break 4; }
$t100 = ($l6 === 99);
if ($t100) { break 7; }
break 5;
} while (false);
$t101 = f2711($l6);
$l5 = $t101;
$t102 = ($l6 === 47);
if ($t102) { break 4; }
$t103 = ($l5 === 0);
if ($t103) { break 6; }
break 4;
} while (false);
$l6 = ($l6 + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
} while (false);
$t104 = $l0 + 8; $t105 = $l6; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255); $__astroPHP_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroPHP_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroPHP_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l1 + 56; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l4 = unpack('V', $__astroPHP_M, $t106)[1];
$t107 = $l1 + 24; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$l1 = ($l4 + (unpack('V', $__astroPHP_M, $t107)[1])) & 0xFFFFFFFF;
$t108 = $l0 + 4; $t109 = $l1; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$l4 = ($l4 + $l2) & 0xFFFFFFFF;
$t110 = $l0; $t111 = $l4; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$l1 = ($l1 + ($l4 ^ 4294967295)) & 0xFFFFFFFF;
$l4 = (($l1 === 3)) ? 6 : ((($l1 === 2)) ? 5 : 4);
break 4;
} while (false);
$t112 = (($l6 | 8) === 107);
if ($t112) { break 3; }
} while (false);
f2687($l1);
$t113 = $l0 + 8; $t114 = $l6; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255); $__astroPHP_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroPHP_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroPHP_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l1 + 56; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$l4 = unpack('V', $__astroPHP_M, $t115)[1];
$t116 = $l1 + 24; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$t117 = $l0 + 4; $t118 = ($l4 + (unpack('V', $__astroPHP_M, $t116)[1])) & 0xFFFFFFFF; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255); $__astroPHP_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroPHP_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroPHP_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l0; $t120 = ($l4 + $l2) & 0xFFFFFFFF; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255); $__astroPHP_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroPHP_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroPHP_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$l4 = 2;
break 2;
} while (false);
f2687($l1);
$t121 = $l0 + 8; $t122 = 0; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255); $__astroPHP_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroPHP_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroPHP_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l1 + 56; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$l4 = unpack('V', $__astroPHP_M, $t123)[1];
$t124 = $l1 + 24; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$t125 = $l0 + 4; $t126 = ($l4 + (unpack('V', $__astroPHP_M, $t124)[1])) & 0xFFFFFFFF; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$__astroPHP_M[$t125] = chr($t126 & 255); $__astroPHP_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroPHP_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroPHP_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l0; $t128 = ($l4 + $l2) & 0xFFFFFFFF; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$__astroPHP_M[$t127] = chr($t128 & 255); $__astroPHP_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroPHP_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroPHP_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$l4 = 3;
} while (false);
$t129 = $l0 + 12; $t130 = $l4; if ($t129 < 0 || $t129 + 1 > $__astroPHP_N) __oob($t129);
$__astroPHP_M[$t129] = chr($t130 & 255);
$__astroPHP_G0 = ($l3 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

