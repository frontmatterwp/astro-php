<?php
namespace AstroPHP\Internal\Generated;
function f2709($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 24; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
do {
$t1 = f2694($l1, 40, 63);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
f2686(($l2 + 24) & 0xFFFFFFFF, $l1);
do {
do {
$t3 = $l2 + 24; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ((unpack('V', $__astroPHP_M, $t3)[1]) !== 1);
if ($t4) { break 1; }
$t5 = $l2 + 28; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = ((unpack('V', $__astroPHP_M, $t5)[1]) !== 58);
if ($t6) { break 1; }
$l4 = 0;
break 2;
} while (false);
$t7 = $l1 + 24; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
$l4 = 0;
$l6 = 0;
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
f2686(($l2 + 16) & 0xFFFFFFFF, $l1);
do {
$t8 = $l2 + 16; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ((unpack('V', $__astroPHP_M, $t8)[1]) !== 1);
if ($t9) { break 1; }
$t10 = $l2 + 20; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l7 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ((((int)(($l7 === 58))) | ((int)(($l7 === 45)))) === 0);
if ($t11) { break 1; }
$t12 = f2674($l1, 45);
$t13 = ($t12 === 0);
if ($t13) { break 3; }
$l7 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
f2686(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
$t14 = $l2 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ((unpack('V', $__astroPHP_M, $t14)[1]) !== 1);
if ($t15) { break 1; }
$t16 = $l2 + 12; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = ((unpack('V', $__astroPHP_M, $t16)[1]) !== 58);
if ($t17) { break 1; }
$t18 = $l6 & 1;
if ($t18) { break 6; }
break 7;
} while (false);
do {
do {
do {
$t19 = f2674($l1, 105);
$t20 = $t19;
if ($t20) { break 1; }
$t21 = f2674($l1, 109);
$t22 = $t21;
if ($t22) { break 2; }
do {
$t23 = f2674($l1, 115);
$t24 = $t23;
if ($t24) { break 1; }
$t25 = $l1 + 56; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l4 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l1 + 24; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = f2722(($l4 + $l5) & 0xFFFFFFFF, ($l4 + (unpack('V', $__astroPHP_M, $t26)[1])) & 0xFFFFFFFF);
$l1 = $t27;
break 11;
} while (false);
$l8 = 4;
$l9 = ($l7 & 4) >> (2 & 31);
break 3;
} while (false);
$l8 = 1;
$l9 = $l7;
break 2;
} while (false);
$l8 = 2;
$l9 = ($l7 & 2) >> (1 & 31);
} while (false);
$l7 = $l8 | $l7;
$l6 = $l9 | $l6;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t28 = f2674($l1, 105);
$t29 = $t28;
if ($t29) { break 1; }
$t30 = f2674($l1, 109);
$t31 = $t30;
if ($t31) { break 2; }
do {
$t32 = f2674($l1, 115);
$t33 = $t32;
if ($t33) { break 1; }
$t34 = $l1 + 56; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l4 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l1 + 24; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = f2722(($l4 + $l5) & 0xFFFFFFFF, ($l4 + (unpack('V', $__astroPHP_M, $t35)[1])) & 0xFFFFFFFF);
$l1 = $t36;
break 9;
} while (false);
$l7 = 4;
$l9 = ($l4 & 4) >> (2 & 31);
break 3;
} while (false);
$l7 = 1;
$l9 = $l4;
break 2;
} while (false);
$l7 = 2;
$l9 = ($l4 & 2) >> (1 & 31);
} while (false);
$l4 = $l7 | $l4;
$l6 = $l9 | $l6;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = 0;
$t37 = (($l6 & 1) === 0);
if ($t37) { break 2; }
} while (false);
$t38 = $l1 + 56; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l4 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = $l1 + 24; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l1 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l2 + 76; $t41 = 14; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l2 + 72; $t43 = 1103404; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
f2689(($l2 + 32) & 0xFFFFFFFF, 1058058, ($l2 + 72) & 0xFFFFFFFF);
$t44 = f2632(($l2 + 32) & 0xFFFFFFFF);
$t45 = f2628($t44, ($l4 + $l5) & 0xFFFFFFFF, ($l4 + $l1) & 0xFFFFFFFF);
$t46 = f2633($t45, 1103688, 34);
$l1 = $t46;
break 2;
} while (false);
do {
$t47 = ((($l4 | $l7) & 255) === 0);
if ($t47) { break 1; }
$l6 = 4294967293;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t48 = ($l6 === 0);
if ($t48) { break 4; }
$l9 = ($l6 + 1103043) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t49 = $l9; if ($t49 < 0 || $t49 + 1 > $__astroPHP_N) __oob($t49);
$l9 = ord($__astroPHP_M[$t49]);
$t50 = (($l9 & $l4) !== $l9);
if ($t50) { continue 1; }
$t51 = (($l9 & $l7) !== $l9);
if ($t51) { continue 1; }
break;
}
$t52 = $l1 + 56; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l4 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = $l1 + 24; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l1 = unpack('V', $__astroPHP_M, $t53)[1];
$t54 = $l2 + 76; $t55 = 14; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l2 + 72; $t57 = 1103404; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
f2689(($l2 + 32) & 0xFFFFFFFF, 1049969, ($l2 + 72) & 0xFFFFFFFF);
$t58 = f2632(($l2 + 32) & 0xFFFFFFFF);
$t59 = f2628($t58, ($l4 + $l5) & 0xFFFFFFFF, ($l4 + $l1) & 0xFFFFFFFF);
$t60 = f2633($t59, 1103571, 46);
$l1 = $t60;
break 2;
} while (false);
$t61 = $l1 + 56; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l4 = unpack('V', $__astroPHP_M, $t61)[1];
$t62 = $l1 + 24; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l1 = unpack('V', $__astroPHP_M, $t62)[1];
$t63 = $l2 + 76; $t64 = 14; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l2 + 72; $t66 = 1103404; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
f2689(($l2 + 32) & 0xFFFFFFFF, 1049929, ($l2 + 72) & 0xFFFFFFFF);
$t67 = f2632(($l2 + 32) & 0xFFFFFFFF);
$t68 = f2628($t67, ($l4 + $l5) & 0xFFFFFFFF, ($l4 + $l1) & 0xFFFFFFFF);
$t69 = f2633($t68, 1103414, 55);
$l1 = $t69;
} while (false);
$t70 = $l0 + 8; $t71 = 4294967295; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l0; $t73 = $l1; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
break 5;
} while (false);
$t74 = $l1 + 56; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$t75 = ($l4 & 255) << (32 & 63);
$l4 = unpack('V', $__astroPHP_M, $t74)[1];
$t76 = $l1 + 24; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l11 = ($t75 | ((($l4 + (unpack('V', $__astroPHP_M, $t76)[1])) & 0xFFFFFFFF))) | (($l7 & 255) << (40 & 63));
$l6 = ($l4 + $l5) & 0xFFFFFFFF;
$l4 = 1;
} while (false);
$t77 = f2674($l1, 58);
$t78 = ($t77 === 0);
if ($t78) { break 1; }
f2697(($l2 + 32) & 0xFFFFFFFF, $l1);
$t79 = $l2 + 32; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l7 = unpack('V', $__astroPHP_M, $t79)[1];
$t80 = $l2 + 40; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l9 = unpack('V', $__astroPHP_M, $t80)[1];
$t81 = $l9;
if ($t81) { break 2; }
$t82 = $l0 + 8; $t83 = 4294967295; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l0; $t85 = $l7; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
break 3;
} while (false);
$t86 = $l0 + 8; $t87 = 2; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255); $__astroPHP_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroPHP_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroPHP_M[$t86 + 3] = chr(($t87 >> 24) & 255);
break 2;
} while (false);
$t88 = $l2 + 44; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
$t89 = $l2 + 56; $t90 = unpack('P', $__astroPHP_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroPHP_N) __oob($t89);
__st64($__astroPHP_M, $t89, $t90);
$t91 = $l2 + 52; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$t92 = $l2 + 64; $t93 = unpack('V', $__astroPHP_M, $t91)[1]; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l2 + 36; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l10 = unpack('V', $__astroPHP_M, $t94)[1];
$t95 = f2674($l1, 41);
$l8 = $t95;
$t96 = $l1 + 56; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$l5 = unpack('V', $__astroPHP_M, $t96)[1];
$t97 = $l1 + 24; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$l1 = ($l5 + (unpack('V', $__astroPHP_M, $t97)[1])) & 0xFFFFFFFF;
$l3 = ($l5 + $l3) & 0xFFFFFFFF;
do {
$t98 = $l8;
if ($t98) { break 1; }
$t99 = f2698($l3, $l1, 1103091, 12);
$l1 = $t99;
$t100 = $l0 + 8; $t101 = 4294967295; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l0; $t103 = $l1; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
break 2;
} while (false);
$t104 = $l2 + 64; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$t105 = $l0 + 44; $t106 = unpack('V', $__astroPHP_M, $t104)[1]; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255); $__astroPHP_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroPHP_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroPHP_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$t107 = $l2 + 56; if ($t107 < 0 || $t107 + 8 > $__astroPHP_N) __oob($t107);
$t108 = $l0 + 36; $t109 = unpack('P', $__astroPHP_M, $t107)[1]; if ($t108 < 0 || $t108 + 8 > $__astroPHP_N) __oob($t108);
__st64($__astroPHP_M, $t108, $t109);
$t110 = $l0 + 32; $t111 = $l9; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l0 + 28; $t113 = $l10; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l0 + 24; $t115 = $l7; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255); $__astroPHP_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroPHP_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroPHP_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l0 + 16; $t117 = $l11; if ($t116 < 0 || $t116 + 8 > $__astroPHP_N) __oob($t116);
__st64($__astroPHP_M, $t116, $t117);
$t118 = $l0 + 12; $t119 = $l6; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255); $__astroPHP_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroPHP_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroPHP_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l0 + 8; $t121 = $l4; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255); $__astroPHP_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroPHP_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroPHP_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l0 + 4; $t123 = $l1; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$__astroPHP_M[$t122] = chr($t123 & 255); $__astroPHP_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroPHP_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroPHP_M[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = $l0; $t125 = $l3; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255); $__astroPHP_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroPHP_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroPHP_M[$t124 + 3] = chr(($t125 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2710($l0, $l1) {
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
do {
do {
do {
do {
do {
$t0 = f2674($l1, 42);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = f2674($l1, 43);
$t3 = $t2;
if ($t3) { break 2; }
$t4 = f2674($l1, 63);
$t5 = $t4;
if ($t5) { break 3; }
$t6 = $l1 + 20; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l3 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l1 + 24; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l4 = unpack('V', $__astroPHP_M, $t7)[1];
do {
do {
do {
$t8 = f2674($l1, 123);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
f2704(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
$t10 = $l2 + 8; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l6 = unpack('P', $__astroPHP_M, $t10)[1];
$t11 = ($l6 !== 2);
if ($t11) { break 1; }
$t12 = $l2 + 16; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l1 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l0 + 8; $t14 = -1; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l0; $t16 = $l1; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
break 9;
} while (false);
do {
$t17 = ($l6 !== 1);
if ($t17) { break 1; }
$t18 = $l2 + 20; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l5 = unpack('V', $__astroPHP_M, $t18)[1];
$l7 = $l5 << (32 & 63);
$t19 = $l2 + 16; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l6 = $l7 | (unpack('V', $__astroPHP_M, $t19)[1]);
$t20 = f2674($l1, 125);
$t21 = $t20;
if ($t21) { break 4; }
$t22 = f2674($l1, 44);
$t23 = ($t22 === 0);
if ($t23) { break 1; }
$t24 = f2674($l1, 125);
$t25 = $t24;
if ($t25) { break 3; }
f2704(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
$t26 = $l2 + 8; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$l8 = unpack('P', $__astroPHP_M, $t26)[1];
$t27 = ($l8 !== 2);
if ($t27) { break 1; }
$t28 = $l2 + 16; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l1 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l0 + 8; $t30 = -1; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
$t31 = $l0; $t32 = $l1; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
break 10;
} while (false);
$t33 = ($l8 !== 1);
if ($t33) { break 1; }
$t34 = $l2 + 20; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l8 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l2 + 16; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l9 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = f2674($l1, 125);
$t37 = ($t36 === 0);
if ($t37) { break 1; }
$l8 = $l8 << (32 & 63);
$l9 = $l8 | $l9;
$t38 = __ltu64($l9, $l6);
if ($t38) { break 8; }
do {
$t39 = __ltu64(($l8 | $l7), 9007199254740992);
if ($t39) { break 1; }
$t40 = $l1 + 56; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l3 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l1 + 24; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = f2721(($l3 + $l4) & 0xFFFFFFFF, ($l3 + (unpack('V', $__astroPHP_M, $t41)[1])) & 0xFFFFFFFF);
$l1 = $t42;
$t43 = $l0 + 8; $t44 = -1; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
$t45 = $l0; $t46 = $l1; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
break 10;
} while (false);
$t47 = f2673($l1);
$t48 = $l0 + 24; $t49 = $t47; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255);
$t50 = $l0 + 16; $t51 = $l9; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
__st64($__astroPHP_M, $t50, $t51);
$t52 = $l0 + 8; $t53 = 1; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$t54 = $l0; $t55 = $l6; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
break 9;
} while (false);
$t56 = $l1 + 24; $t57 = $l4; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l1 + 20; $t59 = $l3; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
} while (false);
$t60 = $l0 + 8; $t61 = 2; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
__st64($__astroPHP_M, $t60, $t61);
break 7;
} while (false);
do {
$t62 = ($l5 > 2097151);
if ($t62) { break 1; }
$t63 = f2673($l1);
$t64 = $l0 + 24; $t65 = $t63; if ($t64 < 0 || $t64 + 1 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255);
$t66 = $l0 + 8; $t67 = 0; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
__st64($__astroPHP_M, $t66, $t67);
$t68 = $l0; $t69 = $l6; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
__st64($__astroPHP_M, $t68, $t69);
break 7;
} while (false);
$t70 = $l1 + 56; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l3 = unpack('V', $__astroPHP_M, $t70)[1];
$t71 = $l1 + 24; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = f2721(($l3 + $l4) & 0xFFFFFFFF, ($l3 + (unpack('V', $__astroPHP_M, $t71)[1])) & 0xFFFFFFFF);
$l1 = $t72;
$t73 = $l0 + 8; $t74 = -1; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
__st64($__astroPHP_M, $t73, $t74);
$t75 = $l0; $t76 = $l1; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
break 6;
} while (false);
do {
$t77 = ($l5 > 2097151);
if ($t77) { break 1; }
$t78 = f2673($l1);
$t79 = $l0 + 24; $t80 = $t78; if ($t79 < 0 || $t79 + 1 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255);
$t81 = $l0 + 16; $t82 = $l6; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
__st64($__astroPHP_M, $t81, $t82);
$t83 = $l0 + 8; $t84 = 1; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
__st64($__astroPHP_M, $t83, $t84);
$t85 = $l0; $t86 = $l6; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
__st64($__astroPHP_M, $t85, $t86);
break 6;
} while (false);
$t87 = $l1 + 56; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l3 = unpack('V', $__astroPHP_M, $t87)[1];
$t88 = $l1 + 24; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = f2721(($l3 + $l4) & 0xFFFFFFFF, ($l3 + (unpack('V', $__astroPHP_M, $t88)[1])) & 0xFFFFFFFF);
$l1 = $t89;
$t90 = $l0 + 8; $t91 = -1; if ($t90 < 0 || $t90 + 8 > $__astroPHP_N) __oob($t90);
__st64($__astroPHP_M, $t90, $t91);
$t92 = $l0; $t93 = $l1; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
break 5;
} while (false);
$t94 = f2673($l1);
$l1 = $t94;
$t95 = $l0 + 8; $t96 = 0; if ($t95 < 0 || $t95 + 8 > $__astroPHP_N) __oob($t95);
__st64($__astroPHP_M, $t95, $t96);
$t97 = $l0; $t98 = 0; if ($t97 < 0 || $t97 + 8 > $__astroPHP_N) __oob($t97);
__st64($__astroPHP_M, $t97, $t98);
$t99 = $l0 + 24; $t100 = $l1; if ($t99 < 0 || $t99 + 1 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255);
break 4;
} while (false);
$t101 = f2673($l1);
$t102 = $l0 + 24; $t103 = $t101; if ($t102 < 0 || $t102 + 1 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255);
$t104 = $l0 + 8; $t105 = 0; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
__st64($__astroPHP_M, $t104, $t105);
$t106 = $l0; $t107 = 1; if ($t106 < 0 || $t106 + 8 > $__astroPHP_N) __oob($t106);
__st64($__astroPHP_M, $t106, $t107);
break 3;
} while (false);
$t108 = f2673($l1);
$t109 = $l0 + 24; $t110 = $t108; if ($t109 < 0 || $t109 + 1 > $__astroPHP_N) __oob($t109);
$__astroPHP_M[$t109] = chr($t110 & 255);
$t111 = $l0 + 16; $t112 = 1; if ($t111 < 0 || $t111 + 8 > $__astroPHP_N) __oob($t111);
__st64($__astroPHP_M, $t111, $t112);
$t113 = $l0 + 8; $t114 = 1; if ($t113 < 0 || $t113 + 8 > $__astroPHP_N) __oob($t113);
__st64($__astroPHP_M, $t113, $t114);
$t115 = $l0; $t116 = 0; if ($t115 < 0 || $t115 + 8 > $__astroPHP_N) __oob($t115);
__st64($__astroPHP_M, $t115, $t116);
break 2;
} while (false);
$t117 = $l1 + 56; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$l3 = unpack('V', $__astroPHP_M, $t117)[1];
$t118 = $l1 + 24; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$l1 = unpack('V', $__astroPHP_M, $t118)[1];
$t119 = $l2 + 28; $t120 = 14; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255); $__astroPHP_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroPHP_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroPHP_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l2 + 24; $t122 = 1103404; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255); $__astroPHP_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroPHP_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroPHP_M[$t121 + 3] = chr(($t122 >> 24) & 255);
f2689(($l2 + 8) & 0xFFFFFFFF, 1057940, ($l2 + 24) & 0xFFFFFFFF);
$t123 = f2632(($l2 + 8) & 0xFFFFFFFF);
$t124 = f2628($t123, ($l3 + $l4) & 0xFFFFFFFF, ($l3 + $l1) & 0xFFFFFFFF);
$t125 = f2633($t124, 1104560, 73);
$l1 = $t125;
$t126 = $l0 + 8; $t127 = -1; if ($t126 < 0 || $t126 + 8 > $__astroPHP_N) __oob($t126);
__st64($__astroPHP_M, $t126, $t127);
$t128 = $l0; $t129 = $l1; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$__astroPHP_M[$t128] = chr($t129 & 255); $__astroPHP_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroPHP_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroPHP_M[$t128 + 3] = chr(($t129 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2711($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$l1 = 0;
do {
do {
$l0 = ((((($l0 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232)) ? 4294967295 : $l0;
$l1 = ($l0 + 4294967260) & 0xFFFFFFFF;
$t0 = ($l1 > 27);
if ($t0) { break 1; }
$t1 = ((1 << ($l1 & 31)) & 0xFFFFFFFF) & 134218993;
if ($t1) { break 2; }
} while (false);
$t2 = ((($l0 + 4294967205) & 0xFFFFFFFF) < 4);
if ($t2) { break 1; }
$t3 = ((($l0 + 4294967173) & 0xFFFFFFFF) <= 2);
if ($t3) { break 1; }
$s0 = 0;
return $s0;
} while (false);
return 1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2712($l0, $l1, $l2, $l3) {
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
f2689(($l4 + 20) & 0xFFFFFFFF, 1059250, ($l4 + 32) & 0xFFFFFFFF);
$t12 = f2632(($l4 + 20) & 0xFFFFFFFF);
$t13 = f2628($t12, $l0, $l1);
$t14 = f2633($t13, 1103469, 77);
$l3 = $t14;
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2713($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$l1 = 0;
$l1 = 0;
do {
$t0 = (((($l0 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t0) { break 1; }
$t1 = f2679($l0);
$l1 = ((int)(($l0 === 95))) | (((int)(($l0 === 36))) | $t1);
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2714($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l1 + 12; $t1 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = f2645(1105356, ($l1 + 12) & 0xFFFFFFFF);
$l0 = $t2;
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2715($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f2758(($l2 + 8) & 0xFFFFFFFF, $l1, 1);
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l0; $t3 = unpack('V', $__astroPHP_M, $t1)[1]; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 4; $t5 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2716($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l1 + 12; $t1 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = f2645(1105368, ($l1 + 12) & 0xFFFFFFFF);
$l0 = $t2;
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2717($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l2 + 28; $t1 = 14; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2 + 24; $t3 = 1103404; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
f2689(($l2 + 12) & 0xFFFFFFFF, 1057914, ($l2 + 24) & 0xFFFFFFFF);
$t4 = f2632(($l2 + 12) & 0xFFFFFFFF);
$t5 = f2628($t4, $l0, $l1);
$t6 = f2633($t5, 1103867, 84);
$l1 = $t6;
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2718($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 20; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 24; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
do {
do {
do {
do {
$t2 = f2674($l1, 117);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
do {
do {
$t4 = $l2;
if ($t4) { break 1; }
f2733(($l3 + 64) & 0xFFFFFFFF, $l1, 4);
$t5 = $l3 + 64; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = (((unpack('V', $__astroPHP_M, $t5)[1]) & 1) === 0);
if ($t6) { break 2; }
$t7 = $l3 + 68; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l1 = unpack('V', $__astroPHP_M, $t7)[1];
break 5;
} while (false);
$t8 = $l1 + 24; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l1 + 20; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l6 = unpack('V', $__astroPHP_M, $t9)[1];
f2733(($l3 + 56) & 0xFFFFFFFF, $l1, 4);
do {
$t10 = $l3 + 56; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ((unpack('V', $__astroPHP_M, $t10)[1]) !== 1);
if ($t11) { break 1; }
$t12 = $l3 + 60; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l7 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = f2714($l7);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$t15 = f2694($l1, 92, 117);
$t16 = ($t15 === 0);
if ($t16) { break 1; }
f2733(($l3 + 48) & 0xFFFFFFFF, $l1, 4);
$t17 = $l3 + 48; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = ((unpack('V', $__astroPHP_M, $t17)[1]) !== 1);
if ($t18) { break 1; }
$t19 = $l3 + 52; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l8 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = f2716($l8);
$t21 = ($t20 === 0);
if ($t21) { break 1; }
$t22 = $l0; $t23 = 1; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l0 + 4; $t25 = ((((($l7 << (10 & 31)) & 0xFFFFFFFF) + $l8) & 0xFFFFFFFF) + 4238353408) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
break 6;
} while (false);
$t26 = $l1 + 24; $t27 = $l2; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1 + 20; $t29 = $l6; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
f2733(($l3 + 40) & 0xFFFFFFFF, $l1, 4);
do {
$t30 = $l3 + 40; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = ((unpack('V', $__astroPHP_M, $t30)[1]) !== 1);
if ($t31) { break 1; }
$t32 = $l3 + 44; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l7 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = f2714($l7);
$t34 = ($t33 === 0);
if ($t34) { break 1; }
$t35 = $l0 + 4; $t36 = $l7; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l0; $t38 = 1; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
break 6;
} while (false);
$t39 = $l1 + 24; $t40 = $l2; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l1 + 20; $t42 = $l6; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
f2733(($l3 + 32) & 0xFFFFFFFF, $l1, 4);
do {
$t43 = $l3 + 32; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = ((unpack('V', $__astroPHP_M, $t43)[1]) !== 1);
if ($t44) { break 1; }
$t45 = $l3 + 36; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l7 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = f2716($l7);
$t47 = ($t46 === 0);
if ($t47) { break 1; }
$t48 = $l0 + 4; $t49 = $l7; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l0; $t51 = 1; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
break 6;
} while (false);
$t52 = $l1 + 24; $t53 = $l2; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l1 + 20; $t55 = $l6; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
f2733(($l3 + 24) & 0xFFFFFFFF, $l1, 4);
do {
$t56 = $l3 + 24; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = (((unpack('V', $__astroPHP_M, $t56)[1]) & 1) === 0);
if ($t57) { break 1; }
$t58 = $l3 + 28; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l1 = unpack('V', $__astroPHP_M, $t58)[1];
break 5;
} while (false);
$t59 = $l1 + 24; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l7 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = $l1 + 20; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l8 = unpack('V', $__astroPHP_M, $t60)[1];
do {
$t61 = f2674($l1, 123);
$t62 = ($t61 === 0);
if ($t62) { break 1; }
$t63 = $l1 + 20; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l9 = unpack('V', $__astroPHP_M, $t63)[1];
$t64 = $l1 + 24; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l10 = unpack('V', $__astroPHP_M, $t64)[1];
$l2 = 0;
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
f2686(($l3 + 16) & 0xFFFFFFFF, $l1);
$t65 = $l3 + 16; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = $l3 + 20; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
f2615(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t65)[1], unpack('V', $__astroPHP_M, $t66)[1]);
$t67 = $l3 + 8; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = ((unpack('V', $__astroPHP_M, $t67)[1]) !== 1);
if ($t68) { break 2; }
$t69 = ($l2 > 268435455);
if ($t69) { break 3; }
$t70 = $l3 + 12; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l6 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
$l2 = ((unpack('V', $__astroPHP_M, $t70)[1]) + $l6) & 0xFFFFFFFF;
$t71 = ($l2 < $l6);
if ($t71) { break 3; }
f2687($l1);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t72 = $l1 + 20; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = ((unpack('V', $__astroPHP_M, $t72)[1]) !== $l9);
if ($t73) { break 2; }
$t74 = $l1 + 24; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$t75 = ((unpack('V', $__astroPHP_M, $t74)[1]) !== $l10);
if ($t75) { break 2; }
break 3;
} while (false);
$t76 = $l1 + 56; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l2 = unpack('V', $__astroPHP_M, $t76)[1];
$t77 = $l1 + 24; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$t78 = f2732(($l2 + $l10) & 0xFFFFFFFF, ($l2 + (unpack('V', $__astroPHP_M, $t77)[1])) & 0xFFFFFFFF, 1103088, 3);
$l1 = $t78;
$t79 = $l0; $t80 = 2; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l0 + 4; $t82 = $l1; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255); $__astroPHP_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroPHP_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroPHP_M[$t81 + 3] = chr(($t82 >> 24) & 255);
break 7;
} while (false);
$t83 = $l3 + 76; $t84 = $l2; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = f2645(1114496, ($l3 + 76) & 0xFFFFFFFF);
$l6 = $t85;
$t86 = ($l6 === 0);
if ($t86) { break 1; }
$t87 = f2674($l1, 125);
$t88 = ($t87 === 0);
if ($t88) { break 1; }
$t89 = $l0 + 4; $t90 = $l2; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l0; $t92 = $l6; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
break 6;
} while (false);
$t93 = $l1 + 24; $t94 = $l7; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l1 + 20; $t96 = $l8; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
} while (false);
$t97 = $l1 + 48; if ($t97 < 0 || $t97 + 1 > $__astroPHP_N) __oob($t97);
$t98 = ord($__astroPHP_M[$t97]);
if ($t98) { break 2; }
$t99 = $l1 + 24; $t100 = $l5; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l1 + 20; $t102 = $l4; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
} while (false);
$t103 = $l0; $t104 = 0; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255); $__astroPHP_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroPHP_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroPHP_M[$t103 + 3] = chr(($t104 >> 24) & 255);
break 3;
} while (false);
$t105 = $l1 + 56; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$l2 = unpack('V', $__astroPHP_M, $t105)[1];
$t106 = $l1 + 24; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$t107 = f2719(($l2 + $l5) & 0xFFFFFFFF, ($l2 + (unpack('V', $__astroPHP_M, $t106)[1])) & 0xFFFFFFFF);
$l1 = $t107;
$t108 = $l0; $t109 = 2; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l0 + 4; $t111 = $l1; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
break 2;
} while (false);
$t112 = $l0; $t113 = 1; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l0 + 4; $t115 = $l1; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255); $__astroPHP_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroPHP_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroPHP_M[$t114 + 3] = chr(($t115 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l3 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2719($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l2 + 28; $t1 = 14; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2 + 24; $t3 = 1103404; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
f2689(($l2 + 12) & 0xFFFFFFFF, 1058779, ($l2 + 24) & 0xFFFFFFFF);
$t4 = f2632(($l2 + 12) & 0xFFFFFFFF);
$t5 = f2628($t4, $l0, $l1);
$t6 = f2633($t5, 1104633, 54);
$l1 = $t6;
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2720($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$l1 = 0;
$l1 = 0;
do {
$t0 = (((($l0 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t0) { break 1; }
$t1 = f2680($l0);
$l1 = ((int)(($l0 === 36))) | $t1;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2721($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l2 + 28; $t1 = 14; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2 + 24; $t3 = 1103404; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
f2689(($l2 + 12) & 0xFFFFFFFF, 1057985, ($l2 + 24) & 0xFFFFFFFF);
$t4 = f2632(($l2 + 12) & 0xFFFFFFFF);
$t5 = f2628($t4, $l0, $l1);
$t6 = f2633($t5, 1104979, 38);
$l1 = $t6;
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2722($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l2 + 4; $t1 = 14; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2; $t3 = 1103404; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
f2689(($l2 + 12) & 0xFFFFFFFF, 1049948, $l2);
$t4 = f2632(($l2 + 12) & 0xFFFFFFFF);
$t5 = f2628($t4, $l0, $l1);
$l1 = $t5;
f2611(($l2 + 12) & 0xFFFFFFFF, 1103044, 3, 1103412, 2);
$t6 = $l2 + 28; $t7 = 121; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 24; $t9 = ($l2 + 12) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
f2689($l2, 1049505, ($l2 + 24) & 0xFFFFFFFF);
f1769(($l2 + 12) & 0xFFFFFFFF);
$t10 = f2765($l1, $l2);
$l1 = $t10;
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2723($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f2686(($l2 + 8) & 0xFFFFFFFF, $l1);
$l3 = 0;
do {
do {
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = (((unpack('V', $__astroPHP_M, $t0)[1]) & 1) === 0);
if ($t1) { break 1; }
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = (($l4 & 2097144) !== 48);
if ($t3) { break 1; }
$t4 = (((($l4 ^ 55296) + 4294965248) & 0xFFFFFFFF) > 1112063);
if ($t4) { break 2; }
f2687($l1);
$l5 = ($l4 + 4294967248) & 0xFFFFFFFF;
$l3 = 1;
break 2;
} while (false);
} while (false);
$t5 = $l0 + 4; $t6 = $l5; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

