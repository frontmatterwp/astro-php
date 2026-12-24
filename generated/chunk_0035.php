<?php
namespace AstroPHP\Internal\Generated;
function f1049($l0, $l1, $l2, $l3) {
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l4 = ($__astroPHP_G0 - 192) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l19 = unpack('P', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 288; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l20 = unpack('P', $__astroPHP_M, $t1)[1];
f1075(($l4 + 32) & 0xFFFFFFFF, $l1);
$l5 = ((__shru64($l20, 32)) & 0xFFFFFFFF);
$l6 = ($l19 & 0xFFFFFFFF);
$l7 = ($l20 & 0xFFFFFFFF);
$l8 = 0;
do {
do {
do {
do {
$t2 = $l1 + 552; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = ((ord($__astroPHP_M[$t2])) !== 1);
if ($t3) { break 1; }
$t4 = $l4 + 32; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l9 = ord($__astroPHP_M[$t4]);
$t5 = (($l9 & 255) === 2);
if ($t5) { break 1; }
$l10 = $l7;
$l11 = $l5;
$l12 = $l6;
$t6 = (($l6 & 255) !== 72);
if ($t6) { break 2; }
do {
do {
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l12 = ((unpack('P', $__astroPHP_M, $t7)[1]) & 0xFFFFFFFF);
$l8 = $l12 & 255;
$t8 = ($l8 === 50);
if ($t8) { break 1; }
$t9 = $l1 + 288; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l20 = unpack('P', $__astroPHP_M, $t9)[1];
do {
$t10 = ($l8 === 160);
if ($t10) { break 1; }
$t11 = (((($l12 + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t11) { break 1; }
$l8 = 0;
break 3;
} while (false);
f1075(($l4 + 32) & 0xFFFFFFFF, $l1);
$l11 = ((__shru64($l20, 32)) & 0xFFFFFFFF);
$l10 = ($l20 & 0xFFFFFFFF);
$l8 = 1;
break 4;
} while (false);
f864(($l4 + 68) & 0xFFFFFFFF, $l1);
do {
do {
$t12 = $l1 + 296; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$l12 = ((unpack('P', $__astroPHP_M, $t12)[1]) & 0xFFFFFFFF);
$t13 = (($l12 & 255) === 50);
if ($t13) { break 1; }
$t14 = $l1 + 288; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$l21 = unpack('P', $__astroPHP_M, $t14)[1];
do {
$t15 = (($l12 & 255) === 160);
if ($t15) { break 1; }
$t16 = (((($l12 + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t16) { break 1; }
$t17 = $l4 + 76; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l4 + 44; $t19 = unpack('P', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = $l4 + 84; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l4 + 52; $t22 = unpack('V', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l4 + 56; $t24 = 4294967295; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l4 + 68; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$t26 = $l4 + 36; $t27 = unpack('P', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$t28 = $l4 + 32; $t29 = 0; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255);
$l8 = 1;
break 4;
} while (false);
$t30 = $l4 + 35; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$t31 = $l4 + 118; $t32 = ord($__astroPHP_M[$t30]); if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255);
$t33 = $l4 + 33; if ($t33 < 0 || $t33 + 2 > $__astroPHP_N) __oob($t33);
$t34 = $l4 + 116; $t35 = (ord($__astroPHP_M[$t33]) | (ord($__astroPHP_M[$t33 + 1]) << 8)); if ($t34 < 0 || $t34 + 2 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255);
$t36 = $l4 + 36; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l13 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l4 + 40; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l14 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = $l4 + 44; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l15 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = $l4 + 48; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l16 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l4 + 52; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l17 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l4 + 56; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l18 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = $l4 + 60; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
$l20 = unpack('P', $__astroPHP_M, $t42)[1];
f1075(($l4 + 32) & 0xFFFFFFFF, $l1);
$l11 = ((__shru64($l21, 32)) & 0xFFFFFFFF);
$l10 = ($l21 & 0xFFFFFFFF);
$l6 = 0;
$l8 = 0;
break 2;
} while (false);
f864(($l4 + 92) & 0xFFFFFFFF, $l1);
do {
do {
$t43 = $l1 + 296; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
$l12 = ((unpack('P', $__astroPHP_M, $t43)[1]) & 0xFFFFFFFF);
$l8 = ((int)((($l12 & 255) === 160))) | ((int)((((($l12 + 4294967292) & 0xFFFFFFFF) & 255) < 88)));
$t44 = $l8;
if ($t44) { break 1; }
$t45 = $l1 + 304; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l15 = ((unpack('V', $__astroPHP_M, $t45)[1]) + $l7) & 0xFFFFFFFF;
$l16 = ($l5 - $l7) & 0xFFFFFFFF;
$t46 = f413($l15, $l16);
$l17 = $t46;
$t47 = $l4 + 56; $t48 = 4294967295; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$l6 = 0;
$t49 = $l4 + 32; $t50 = 0; if ($t49 < 0 || $t49 + 1 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255);
$t51 = $l4 + 100; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$t52 = $l4 + 44; $t53 = unpack('P', $__astroPHP_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$t54 = $l4 + 108; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = $l4 + 52; $t56 = unpack('V', $__astroPHP_M, $t54)[1]; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l4 + 92; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
$t58 = $l4 + 36; $t59 = unpack('P', $__astroPHP_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
__st64($__astroPHP_M, $t58, $t59);
$l12 = 72;
$l13 = $l7;
$l14 = $l5;
$l10 = $l7;
$l11 = $l5;
break 2;
} while (false);
$t60 = $l1 + 288; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
$l20 = unpack('P', $__astroPHP_M, $t60)[1];
$t61 = $l4 + 108; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l17 = unpack('V', $__astroPHP_M, $t61)[1];
$t62 = $l4 + 104; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l16 = unpack('V', $__astroPHP_M, $t62)[1];
$t63 = $l4 + 100; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l15 = unpack('V', $__astroPHP_M, $t63)[1];
$t64 = $l4 + 96; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l14 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = $l4 + 92; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l13 = unpack('V', $__astroPHP_M, $t65)[1];
f1075(($l4 + 32) & 0xFFFFFFFF, $l1);
$l11 = ((__shru64($l20, 32)) & 0xFFFFFFFF);
$l10 = ($l20 & 0xFFFFFFFF);
$l6 = 1;
} while (false);
$l18 = 4294967295;
$l9 = 0;
} while (false);
$t66 = $l1 + 552; if ($t66 < 0 || $t66 + 1 > $__astroPHP_N) __oob($t66);
$t67 = ord($__astroPHP_M[$t66]);
if ($t67) { break 4; }
break 5;
} while (false);
$l12 = 72;
$l10 = $l7;
$l11 = $l5;
break 2;
} while (false);
$l10 = $l7;
$l11 = $l5;
$l12 = $l6;
} while (false);
do {
do {
$t68 = f334($l1, 50);
$t69 = $t68;
if ($t69) { break 1; }
$l9 = 255;
break 2;
} while (false);
$t70 = $l4 + 33; if ($t70 < 0 || $t70 + 2 > $__astroPHP_N) __oob($t70);
$t71 = $l4 + 116; $t72 = (ord($__astroPHP_M[$t70]) | (ord($__astroPHP_M[$t70 + 1]) << 8)); if ($t71 < 0 || $t71 + 2 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255);
$t73 = $l4 + 35; if ($t73 < 0 || $t73 + 1 > $__astroPHP_N) __oob($t73);
$t74 = $l4 + 118; $t75 = ord($__astroPHP_M[$t73]); if ($t74 < 0 || $t74 + 1 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255);
$t76 = $l1 + 296; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l12 = unpack('V', $__astroPHP_M, $t76)[1];
$t77 = $l1 + 288; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
$l21 = unpack('P', $__astroPHP_M, $t77)[1];
$t78 = $l4 + 32; if ($t78 < 0 || $t78 + 1 > $__astroPHP_N) __oob($t78);
$l9 = ord($__astroPHP_M[$t78]);
$t79 = $l4 + 36; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l13 = unpack('V', $__astroPHP_M, $t79)[1];
$t80 = $l4 + 40; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l14 = unpack('V', $__astroPHP_M, $t80)[1];
$t81 = $l4 + 44; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l15 = unpack('V', $__astroPHP_M, $t81)[1];
$t82 = $l4 + 48; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l16 = unpack('V', $__astroPHP_M, $t82)[1];
$t83 = $l4 + 52; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l17 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = $l4 + 56; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l18 = unpack('V', $__astroPHP_M, $t84)[1];
$t85 = $l4 + 60; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
$l20 = unpack('P', $__astroPHP_M, $t85)[1];
f1075(($l4 + 32) & 0xFFFFFFFF, $l1);
$l11 = ((__shru64($l21, 32)) & 0xFFFFFFFF);
$l10 = ($l21 & 0xFFFFFFFF);
} while (false);
do {
$t86 = (($l6 & 255) === 72);
if ($t86) { break 1; }
$l6 = $l8;
break 3;
} while (false);
$l6 = $l8;
$t87 = $l1 + 552; if ($t87 < 0 || $t87 + 1 > $__astroPHP_N) __oob($t87);
$t88 = (((ord($__astroPHP_M[$t87])) & 1) === 0);
if ($t88) { break 2; }
} while (false);
$t89 = (($l19 & 65536) === 0);
if ($t89) { break 1; }
$t90 = f795($l7, $l5);
f306(($l1 + 320) & 0xFFFFFFFF, $t90);
} while (false);
$l6 = $l3 & $l6;
do {
do {
do {
do {
do {
do {
$t91 = ($l2 === 0);
if ($t91) { break 1; }
$t92 = $l6;
if ($t92) { break 2; }
break 5;
} while (false);
$t93 = $l6;
if ($t93) { break 2; }
break 3;
} while (false);
$t94 = f1086($l7, $l5);
f306(($l1 + 320) & 0xFFFFFFFF, $t94);
break 3;
} while (false);
$t95 = f1087($l7, $l5);
f306(($l1 + 320) & 0xFFFFFFFF, $t95);
} while (false);
do {
do {
$t96 = $l4 + 32; if ($t96 < 0 || $t96 + 1 > $__astroPHP_N) __oob($t96);
$t97 = ((ord($__astroPHP_M[$t96])) !== 2);
if ($t97) { break 1; }
f2580(($l4 + 16) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
$t98 = $l4 + 16; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$t99 = $l4 + 20; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$t100 = f1088(unpack('V', $__astroPHP_M, $t98)[1], unpack('V', $__astroPHP_M, $t99)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t100);
break 2;
} while (false);
$t101 = f892($l12);
$t102 = ($t101 === 0);
if ($t102) { break 1; }
f295(($l4 + 24) & 0xFFFFFFFF, $l12);
$t103 = $l4 + 24; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$t104 = $l4 + 28; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$t105 = f893($l10, $l11, unpack('V', $__astroPHP_M, $t103)[1], unpack('V', $__astroPHP_M, $t104)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t105);
} while (false);
$t106 = $l1 + 548; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l1 = unpack('V', $__astroPHP_M, $t106)[1];
do {
do {
$t107 = (($l9 & 255) === 255);
if ($t107) { break 1; }
$t108 = $l4 + 120; $t109 = $l9; if ($t108 < 0 || $t108 + 1 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255);
$t110 = $l4 + 116; if ($t110 < 0 || $t110 + 2 > $__astroPHP_N) __oob($t110);
$t111 = $l4 + 121; $t112 = (ord($__astroPHP_M[$t110]) | (ord($__astroPHP_M[$t110 + 1]) << 8)); if ($t111 < 0 || $t111 + 2 > $__astroPHP_N) __oob($t111);
$__astroPHP_M[$t111] = chr($t112 & 255); $__astroPHP_M[$t111 + 1] = chr(($t112 >> 8) & 255);
$t113 = $l4 + 118; if ($t113 < 0 || $t113 + 1 > $__astroPHP_N) __oob($t113);
$t114 = $l4 + 123; $t115 = ord($__astroPHP_M[$t113]); if ($t114 < 0 || $t114 + 1 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255);
$t116 = $l4 + 148; $t117 = $l20; if ($t116 < 0 || $t116 + 8 > $__astroPHP_N) __oob($t116);
__st64($__astroPHP_M, $t116, $t117);
$t118 = $l4 + 144; $t119 = $l18; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255); $__astroPHP_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroPHP_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroPHP_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l4 + 140; $t121 = $l17; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255); $__astroPHP_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroPHP_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroPHP_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l4 + 136; $t123 = $l16; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$__astroPHP_M[$t122] = chr($t123 & 255); $__astroPHP_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroPHP_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroPHP_M[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = $l4 + 132; $t125 = $l15; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255); $__astroPHP_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroPHP_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroPHP_M[$t124 + 3] = chr(($t125 >> 24) & 255);
$t126 = $l4 + 128; $t127 = $l14; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255); $__astroPHP_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroPHP_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroPHP_M[$t126 + 3] = chr(($t127 >> 24) & 255);
$t128 = $l4 + 124; $t129 = $l13; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$__astroPHP_M[$t128] = chr($t129 & 255); $__astroPHP_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroPHP_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroPHP_M[$t128 + 3] = chr(($t129 >> 24) & 255);
break 2;
} while (false);
f1089(($l4 + 120) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
} while (false);
f2580(($l4 + 8) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
$t130 = $l4 + 8; if ($t130 < 0 || $t130 + 8 > $__astroPHP_N) __oob($t130);
$l20 = unpack('P', $__astroPHP_M, $t130)[1];
f2550($l4, ($l4 + 32) & 0xFFFFFFFF);
$t131 = $l4; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$l6 = unpack('V', $__astroPHP_M, $t131)[1];
$t132 = $l4 + 4; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$l12 = unpack('V', $__astroPHP_M, $t132)[1];
$t133 = f413($l6, $l12);
$l9 = $t133;
$t134 = $l0 + 4; $t135 = $l1; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$__astroPHP_M[$t134] = chr($t135 & 255); $__astroPHP_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroPHP_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroPHP_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$t136 = $l0; $t137 = $l7; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$__astroPHP_M[$t136] = chr($t137 & 255); $__astroPHP_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroPHP_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroPHP_M[$t136 + 3] = chr(($t137 >> 24) & 255);
__copy($__astroPHP_M, ($l0 + 8) & 0xFFFFFFFF, ($l4 + 120) & 0xFFFFFFFF, 36);
$t138 = $l0 + 76; $t139 = $l8; if ($t138 < 0 || $t138 + 1 > $__astroPHP_N) __oob($t138);
$__astroPHP_M[$t138] = chr($t139 & 255);
$t140 = $l0 + 72; $t141 = 4294967295; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$__astroPHP_M[$t140] = chr($t141 & 255); $__astroPHP_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroPHP_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroPHP_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$t142 = $l0 + 64; $t143 = 4294967295; if ($t142 < 0 || $t142 + 8 > $__astroPHP_N) __oob($t142);
__st64($__astroPHP_M, $t142, $t143);
$t144 = $l0 + 60; $t145 = $l9; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$__astroPHP_M[$t144] = chr($t145 & 255); $__astroPHP_M[$t144 + 1] = chr(($t145 >> 8) & 255); $__astroPHP_M[$t144 + 2] = chr(($t145 >> 16) & 255); $__astroPHP_M[$t144 + 3] = chr(($t145 >> 24) & 255);
$t146 = $l0 + 56; $t147 = $l12; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$__astroPHP_M[$t146] = chr($t147 & 255); $__astroPHP_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroPHP_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroPHP_M[$t146 + 3] = chr(($t147 >> 24) & 255);
$t148 = $l0 + 52; $t149 = $l6; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$__astroPHP_M[$t148] = chr($t149 & 255); $__astroPHP_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroPHP_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroPHP_M[$t148 + 3] = chr(($t149 >> 24) & 255);
$t150 = $l0 + 44; $t151 = $l20; if ($t150 < 0 || $t150 + 8 > $__astroPHP_N) __oob($t150);
__st64($__astroPHP_M, $t150, $t151);
$l8 = 2;
break 2;
} while (false);
do {
do {
$t152 = (($l9 & 255) === 255);
if ($t152) { break 1; }
$t153 = $l4 + 156; $t154 = $l9; if ($t153 < 0 || $t153 + 1 > $__astroPHP_N) __oob($t153);
$__astroPHP_M[$t153] = chr($t154 & 255);
$t155 = $l4 + 116; if ($t155 < 0 || $t155 + 2 > $__astroPHP_N) __oob($t155);
$t156 = $l4 + 157; $t157 = (ord($__astroPHP_M[$t155]) | (ord($__astroPHP_M[$t155 + 1]) << 8)); if ($t156 < 0 || $t156 + 2 > $__astroPHP_N) __oob($t156);
$__astroPHP_M[$t156] = chr($t157 & 255); $__astroPHP_M[$t156 + 1] = chr(($t157 >> 8) & 255);
$t158 = $l4 + 118; if ($t158 < 0 || $t158 + 1 > $__astroPHP_N) __oob($t158);
$t159 = $l4 + 159; $t160 = ord($__astroPHP_M[$t158]); if ($t159 < 0 || $t159 + 1 > $__astroPHP_N) __oob($t159);
$__astroPHP_M[$t159] = chr($t160 & 255);
$t161 = $l4 + 184; $t162 = $l20; if ($t161 < 0 || $t161 + 8 > $__astroPHP_N) __oob($t161);
__st64($__astroPHP_M, $t161, $t162);
$t163 = $l4 + 180; $t164 = $l18; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$__astroPHP_M[$t163] = chr($t164 & 255); $__astroPHP_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroPHP_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroPHP_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = $l4 + 176; $t166 = $l17; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$__astroPHP_M[$t165] = chr($t166 & 255); $__astroPHP_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroPHP_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroPHP_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$t167 = $l4 + 172; $t168 = $l16; if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
$__astroPHP_M[$t167] = chr($t168 & 255); $__astroPHP_M[$t167 + 1] = chr(($t168 >> 8) & 255); $__astroPHP_M[$t167 + 2] = chr(($t168 >> 16) & 255); $__astroPHP_M[$t167 + 3] = chr(($t168 >> 24) & 255);
$t169 = $l4 + 168; $t170 = $l15; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$__astroPHP_M[$t169] = chr($t170 & 255); $__astroPHP_M[$t169 + 1] = chr(($t170 >> 8) & 255); $__astroPHP_M[$t169 + 2] = chr(($t170 >> 16) & 255); $__astroPHP_M[$t169 + 3] = chr(($t170 >> 24) & 255);
$t171 = $l4 + 164; $t172 = $l14; if ($t171 < 0 || $t171 + 4 > $__astroPHP_N) __oob($t171);
$__astroPHP_M[$t171] = chr($t172 & 255); $__astroPHP_M[$t171 + 1] = chr(($t172 >> 8) & 255); $__astroPHP_M[$t171 + 2] = chr(($t172 >> 16) & 255); $__astroPHP_M[$t171 + 3] = chr(($t172 >> 24) & 255);
$t173 = $l4 + 160; $t174 = $l13; if ($t173 < 0 || $t173 + 4 > $__astroPHP_N) __oob($t173);
$__astroPHP_M[$t173] = chr($t174 & 255); $__astroPHP_M[$t173 + 1] = chr(($t174 >> 8) & 255); $__astroPHP_M[$t173 + 2] = chr(($t174 >> 16) & 255); $__astroPHP_M[$t173 + 3] = chr(($t174 >> 24) & 255);
break 2;
} while (false);
f1089(($l4 + 156) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
} while (false);
$t175 = $l1 + 548; if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
$l1 = unpack('V', $__astroPHP_M, $t175)[1];
__copy($__astroPHP_M, ($l0 + 44) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF, 36);
$t176 = $l0 + 4; $t177 = $l1; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$__astroPHP_M[$t176] = chr($t177 & 255); $__astroPHP_M[$t176 + 1] = chr(($t177 >> 8) & 255); $__astroPHP_M[$t176 + 2] = chr(($t177 >> 16) & 255); $__astroPHP_M[$t176 + 3] = chr(($t177 >> 24) & 255);
$t178 = $l0; $t179 = $l7; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$__astroPHP_M[$t178] = chr($t179 & 255); $__astroPHP_M[$t178 + 1] = chr(($t179 >> 8) & 255); $__astroPHP_M[$t178 + 2] = chr(($t179 >> 16) & 255); $__astroPHP_M[$t178 + 3] = chr(($t179 >> 24) & 255);
__copy($__astroPHP_M, ($l0 + 8) & 0xFFFFFFFF, ($l4 + 156) & 0xFFFFFFFF, 36);
$t180 = $l0 + 80; $t181 = 4294967295; if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$__astroPHP_M[$t180] = chr($t181 & 255); $__astroPHP_M[$t180 + 1] = chr(($t181 >> 8) & 255); $__astroPHP_M[$t180 + 2] = chr(($t181 >> 16) & 255); $__astroPHP_M[$t180 + 3] = chr(($t181 >> 24) & 255);
} while (false);
$t182 = $l0 + 84; $t183 = $l8; if ($t182 < 0 || $t182 + 1 > $__astroPHP_N) __oob($t182);
$__astroPHP_M[$t182] = chr($t183 & 255);
$__astroPHP_G0 = ($l4 + 192) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1050($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1079065, 60);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1079125, 21);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1051($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l3 = 0;
do {
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l12 = unpack('P', $__astroPHP_M, $t0)[1];
$l4 = ($l12 & 0xFFFFFFFF);
$l5 = $l4 & 255;
$t1 = ($l5 === 38);
if ($t1) { break 1; }
$t2 = ($l5 !== 52);
if ($t2) { break 2; }
$l3 = 1;
$t3 = (($l12 & 256) !== 0);
if ($t3) { break 2; }
} while (false);
f297($l1, $l4);
$t4 = $l1 + 288; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l12 = unpack('P', $__astroPHP_M, $t4)[1];
f283($l1, 109);
$t5 = $l1 + 553; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l5 = ord($__astroPHP_M[$t5]);
$t6 = $l1 + 553; $t7 = 0; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
$l6 = ($l12 & 0xFFFFFFFF);
f317(($l2 + 40) & 0xFFFFFFFF, $l1, 132, 100, $l6, ((__shru64($l12, 32)) & 0xFFFFFFFF));
$t8 = $l1 + 553; $t9 = $l5; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255);
$t10 = $l2 + 48; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$t11 = $l2 + 32; $t12 = unpack('P', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$t13 = $l2 + 40; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l2 + 24; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
f283($l1, 132);
$t16 = 0 + 1064248; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l2 + 48; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = 0 + 1064240; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l2 + 40; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$l7 = ($l1 + 320) & 0xFFFFFFFF;
f2604(($l2 + 16) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
$t22 = $l2 + 20; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l5 = __mul32((unpack('V', $__astroPHP_M, $t22)[1]), 80);
$t23 = $l2 + 16; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l4 = unpack('V', $__astroPHP_M, $t23)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t24 = ($l5 === 0);
if ($t24) { break 2; }
$l8 = ($l4 + 8) & 0xFFFFFFFF;
f2550(($l2 + 8) & 0xFFFFFFFF, $l8);
$t25 = $l2 + 12; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l9 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l2 + 8; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l10 = unpack('V', $__astroPHP_M, $t26)[1];
f2580($l2, $l8);
$t27 = $l2; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l8 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l2 + 4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l11 = unpack('V', $__astroPHP_M, $t28)[1];
f1052(($l2 + 68) & 0xFFFFFFFF, ($l2 + 40) & 0xFFFFFFFF, $l10, $l9, $l8, $l11);
do {
$t29 = $l2 + 68; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = ((unpack('V', $__astroPHP_M, $t29)[1]) === 0);
if ($t30) { break 1; }
$t31 = $l2 + 72; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l2 + 76; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = f1053($l10, $l9, unpack('V', $__astroPHP_M, $t31)[1], unpack('V', $__astroPHP_M, $t32)[1], $l8, $l11);
f306($l7, $t33);
} while (false);
$l4 = ($l4 + 80) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967216) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t34 = $l2 + 24; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l0 + 8; $t36 = unpack('P', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$t37 = $l2 + 32; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$t38 = $l0 + 16; $t39 = unpack('P', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
$t40 = $l0 + 28; $t41 = $l3; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255);
$t42 = $l0 + 24; $t43 = 4294967295; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l0; $t45 = $l6; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l1 + 548; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = $l0 + 4; $t48 = unpack('V', $__astroPHP_M, $t46)[1]; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
f1054(($l2 + 40) & 0xFFFFFFFF);
break 2;
} while (false);
$t49 = $l0 + 28; $t50 = 2; if ($t49 < 0 || $t49 + 1 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1052($l0, $l1, $l2, $l3, $l4, $l5) {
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
$l6 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
$t0 = $l6 + 16; $t1 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 12; $t3 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$l7 = ($l1 + 16) & 0xFFFFFFFF;
$t4 = f507($l7, ($l6 + 12) & 0xFFFFFFFF);
$l12 = $t4;
$t5 = $l6 + 20; $t6 = ($l6 + 12) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$l8 = 1;
f457($l1, 1, $l7);
$t7 = $l6 + 28; $t8 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l6 + 24; $t10 = ($l6 + 20) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
f1325($l6, $l1, $l12, ($l6 + 24) & 0xFFFFFFFF, 1063988);
$t11 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l7 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l6 + 4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l9 = unpack('V', $__astroPHP_M, $t12)[1];
do {
do {
$t13 = $l6; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = ((unpack('V', $__astroPHP_M, $t13)[1]) !== 1);
if ($t14) { break 1; }
$l8 = ($l7 + $l9) & 0xFFFFFFFF;
$t15 = $l8; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l10 = ord($__astroPHP_M[$t15]);
$l11 = ((__shru64($l12, 25)) & 0xFFFFFFFF);
$t16 = $l8; $t17 = $l11; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255);
$t18 = $l1 + 4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = (((($l7 + ((unpack('V', $__astroPHP_M, $t18)[1]) & (($l9 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t20 = $l11; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
$t21 = $l1 + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = $l1 + 12; $t23 = ((unpack('V', $__astroPHP_M, $t21)[1]) + 1) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l1 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = $l1 + 8; $t26 = ((unpack('V', $__astroPHP_M, $t24)[1]) - ($l10 & 1)) & 0xFFFFFFFF; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$l1 = ($l7 - (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t27 = (($l1 + 4294967292) & 0xFFFFFFFF); $t28 = $l5; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = (($l1 + 4294967288) & 0xFFFFFFFF); $t30 = $l4; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = (($l1 + 4294967284) & 0xFFFFFFFF); $t32 = $l3; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = (($l1 + 4294967280) & 0xFFFFFFFF); $t34 = $l2; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$l8 = 0;
break 2;
} while (false);
$l1 = ($l7 - (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l7 = ($l1 + 4294967288) & 0xFFFFFFFF;
$t35 = $l7; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$l12 = unpack('P', $__astroPHP_M, $t35)[1];
$t36 = (($l1 + 4294967292) & 0xFFFFFFFF); $t37 = $l5; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l7; $t39 = $l4; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0 + 4; $t41 = $l12; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
__st64($__astroPHP_M, $t40, $t41);
} while (false);
$t42 = $l0; $t43 = $l8; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$__astroPHP_G0 = ($l6 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1053($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l6 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
$t0 = $l6 + 16; $t1 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 12; $t3 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l6 + 72; $t5 = 14; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l6 + 68; $t7 = ($l6 + 12) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
f743(($l6 + 20) & 0xFFFFFFFF, 1059033, ($l6 + 68) & 0xFFFFFFFF);
$t8 = f2632(($l6 + 20) & 0xFFFFFFFF);
$l1 = $t8;
$t9 = $l6 + 24; $t10 = 14; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l6 + 20; $t12 = ($l6 + 12) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
f743(($l6 + 68) & 0xFFFFFFFF, 1058679, ($l6 + 20) & 0xFFFFFFFF);
f2779(($l6 + 20) & 0xFFFFFFFF, ($l6 + 68) & 0xFFFFFFFF, $l2, $l3);
f393(($l6 + 44) & 0xFFFFFFFF, $l4, $l5, 1068692, 29);
$t13 = f440($l1, ($l6 + 20) & 0xFFFFFFFF);
$l1 = $t13;
$__astroPHP_G0 = ($l6 + 80) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1054($l0) {
\AstroPHP\Internal\Budget::enter();
try {
f487($l0, $l0, 16, 8);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1055($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1069341, 97);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1056($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1074566, 30);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1057($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l3 + 7; $t1 = $l2; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255);
$t2 = $l1 + 288; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l4 = unpack('P', $__astroPHP_M, $t2)[1];
f283($l1, 109);
$t3 = $l1 + 553; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l2 = ord($__astroPHP_M[$t3]);
$t4 = $l1 + 553; $t5 = 0; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
f293(($l3 + 8) & 0xFFFFFFFF, $l1, 132, 100, ($l4 & 0xFFFFFFFF), ((__shru64($l4, 32)) & 0xFFFFFFFF), ($l3 + 7) & 0xFFFFFFFF);
$t6 = $l1 + 553; $t7 = $l2; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
$t8 = $l3 + 8; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$t9 = $l0; $t10 = unpack('P', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
$t11 = $l3 + 16; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l0 + 8; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
f283($l1, 132);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1058($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroPHP_G0 - 128) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
f337($l1);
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
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l5 = ((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF);
$l6 = $l5 & 255;
$t1 = ($l6 === 13);
if ($t1) { break 1; }
$t2 = $l1 + 288; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l9 = unpack('P', $__astroPHP_M, $t2)[1];
$t3 = ($l6 === 24);
if ($t3) { break 2; }
$t4 = ($l6 === 50);
if ($t4) { break 3; }
$t5 = ($l6 === 72);
if ($t5) { break 4; }
do {
$t6 = ($l6 === 103);
if ($t6) { break 1; }
$t7 = ($l6 === 109);
if ($t7) { break 6; }
$t8 = ($l6 === 143);
if ($t8) { break 7; }
$t9 = ($l6 === 168);
if ($t9) { break 8; }
break 9;
} while (false);
$t10 = $l1 + 552; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = ((ord($__astroPHP_M[$t10])) === 0);
if ($t11) { break 8; }
$l3 = 68;
$t12 = f1059($l1, $l2);
$l6 = $t12;
break 10;
} while (false);
$t13 = $l3 + 8; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l4 + 104; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l3; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l4 + 96; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = f1060($l1, $l2, ($l4 + 96) & 0xFFFFFFFF);
$l6 = $t19;
$l3 = 66;
break 9;
} while (false);
f337($l1);
f1061(($l4 + 24) & 0xFFFFFFFF, $l1, ($l9 & 0xFFFFFFFF), 0);
$t20 = $l4 + 28; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l3 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l4 + 84; $t22 = $l3; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l4 + 24; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$l6 = ord($__astroPHP_M[$t23]);
$t24 = $l4 + 80; $t25 = $l6; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255);
do {
$t26 = (((($l6 + 4294967264) & 0xFFFFFFFF) & 255) < 9);
if ($t26) { break 1; }
f2577(($l4 + 16) & 0xFFFFFFFF, ($l4 + 80) & 0xFFFFFFFF);
$t27 = $l4 + 16; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l4 + 20; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = f1062(unpack('V', $__astroPHP_M, $t27)[1], unpack('V', $__astroPHP_M, $t28)[1]);
f280(($l4 + 8) & 0xFFFFFFFF, $l1, $t29);
$t30 = $l4 + 12; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l6 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l4 + 8; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$l3 = ord($__astroPHP_M[$t31]);
break 9;
} while (false);
$t32 = $l1 + 548; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l5 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l1 + 544; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l7 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = $l4 + 72; $t35 = $l7; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l4 + 68; $t37 = 0; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l4 + 60; $t39 = 4; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
$t40 = $l4 + 124; $t41 = 2; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255);
$t42 = f414($l7, $l2, $l5, $l6, $l3, ($l4 + 60) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF, 0);
$l6 = $t42;
$t43 = $l1 + 553; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$t44 = (__s32((__s8_32(ord($__astroPHP_M[$t43])))) >= __s32(0));
if ($t44) { break 7; }
f739(($l1 + 360) & 0xFFFFFFFF, $l6);
break 7;
} while (false);
$t45 = $l1 + 552; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$t46 = ((ord($__astroPHP_M[$t45])) === 0);
if ($t46) { break 5; }
f764(($l4 + 96) & 0xFFFFFFFF, $l1);
do {
$t47 = $l4 + 104; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$t48 = ((ord($__astroPHP_M[$t47])) === 62);
if ($t48) { break 1; }
$t49 = $l1 + 288; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$l9 = unpack('P', $__astroPHP_M, $t49)[1];
$t50 = $l1 + 296; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l5 = unpack('V', $__astroPHP_M, $t50)[1];
break 6;
} while (false);
$l3 = 69;
$t51 = f1063($l1, $l2);
$l6 = $t51;
break 7;
} while (false);
$t52 = $l1 + 552; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$t53 = ((ord($__astroPHP_M[$t52])) === 0);
if ($t53) { break 4; }
f764(($l4 + 96) & 0xFFFFFFFF, $l1);
$t54 = $l4 + 104; if ($t54 < 0 || $t54 + 1 > $__astroPHP_N) __oob($t54);
$l6 = ord($__astroPHP_M[$t54]);
$t55 = ($l6 === 109);
if ($t55) { break 1; }
$t56 = ($l6 === 143);
if ($t56) { break 2; }
$t57 = $l3 + 8; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
$t58 = $l4 + 104; $t59 = unpack('P', $__astroPHP_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
__st64($__astroPHP_M, $t58, $t59);
$t60 = $l3; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
$t61 = $l4 + 96; $t62 = unpack('P', $__astroPHP_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
__st64($__astroPHP_M, $t61, $t62);
$t63 = f1064($l1, $l2, ($l4 + 96) & 0xFFFFFFFF);
$l6 = $t63;
break 5;
} while (false);
$l3 = 67;
$t64 = f1065($l1, $l2);
$l6 = $t64;
break 5;
} while (false);
$l3 = 65;
$t65 = f1066($l1, $l2);
$l6 = $t65;
break 4;
} while (false);
f838(($l4 + 44) & 0xFFFFFFFF, $l1);
$l7 = ($l9 & 0xFFFFFFFF);
do {
$t66 = f2538($l3);
$t67 = $t66;
if ($t67) { break 1; }
$l8 = ($l1 + 320) & 0xFFFFFFFF;
f2604(($l4 + 32) & 0xFFFFFFFF, ($l4 + 44) & 0xFFFFFFFF);
$t68 = $l4 + 36; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l5 = __mul32((unpack('V', $__astroPHP_M, $t68)[1]), 20);
$t69 = $l4 + 32; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l6 = unpack('V', $__astroPHP_M, $t69)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$t70 = ($l5 === 0);
if ($t70) { break 2; }
$t71 = $l6; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = $l6 + 4; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = f1067(unpack('V', $__astroPHP_M, $t71)[1], unpack('V', $__astroPHP_M, $t72)[1]);
f306($l8, $t73);
$l5 = ($l5 + 4294967276) & 0xFFFFFFFF;
$l6 = ($l6 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f688($l3, ($l4 + 44) & 0xFFFFFFFF);
f914(($l4 + 60) & 0xFFFFFFFF, $l1, 0, 0);
$t74 = $l3 + 8; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
$t75 = $l4 + 104; $t76 = unpack('P', $__astroPHP_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
__st64($__astroPHP_M, $t75, $t76);
$t77 = $l3; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
$t78 = $l4 + 96; $t79 = unpack('P', $__astroPHP_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
__st64($__astroPHP_M, $t78, $t79);
$t80 = f1003($l1, $l7, ($l4 + 60) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF);
$l6 = $t80;
$t81 = $l1 + 548; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l3 = unpack('V', $__astroPHP_M, $t81)[1];
$t82 = $l1 + 544; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l5 = unpack('V', $__astroPHP_M, $t82)[1];
$t83 = $l4 + 92; $t84 = $l5; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l4 + 88; $t86 = 0; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l4 + 80; $t88 = 4; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
__st64($__astroPHP_M, $t87, $t88);
$t89 = $l4 + 124; $t90 = 2; if ($t89 < 0 || $t89 + 1 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255);
$t91 = f414($l5, $l2, $l3, 34, $l6, ($l4 + 80) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF, 0);
$l6 = $t91;
$t92 = $l1 + 553; if ($t92 < 0 || $t92 + 1 > $__astroPHP_N) __oob($t92);
$t93 = (__s32((__s8_32(ord($__astroPHP_M[$t92])))) > __s32(4294967295));
if ($t93) { break 2; }
f739(($l1 + 360) & 0xFFFFFFFF, $l6);
break 2;
} while (false);
do {
$t94 = (($l5 & 255) !== 18);
if ($t94) { break 1; }
$t95 = $l4 + 104; $t96 = 14; if ($t95 < 0 || $t95 + 1 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255);
$t97 = $l4 + 96; $t98 = $l9; if ($t97 < 0 || $t97 + 8 > $__astroPHP_N) __oob($t97);
__st64($__astroPHP_M, $t97, $t98);
$t99 = f1068(($l4 + 96) & 0xFFFFFFFF);
f306(($l1 + 320) & 0xFFFFFFFF, $t99);
f337($l1);
} while (false);
$t100 = $l3 + 8; if ($t100 < 0 || $t100 + 8 > $__astroPHP_N) __oob($t100);
$t101 = $l4 + 104; $t102 = unpack('P', $__astroPHP_M, $t100)[1]; if ($t101 < 0 || $t101 + 8 > $__astroPHP_N) __oob($t101);
__st64($__astroPHP_M, $t101, $t102);
$t103 = $l3; if ($t103 < 0 || $t103 + 8 > $__astroPHP_N) __oob($t103);
$t104 = $l4 + 96; $t105 = unpack('P', $__astroPHP_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
__st64($__astroPHP_M, $t104, $t105);
$t106 = f1064($l1, $l2, ($l4 + 96) & 0xFFFFFFFF);
$l6 = $t106;
} while (false);
$l3 = 67;
} while (false);
$t107 = $l0; $t108 = $l3; if ($t107 < 0 || $t107 + 1 > $__astroPHP_N) __oob($t107);
$__astroPHP_M[$t107] = chr($t108 & 255);
$t109 = $l0 + 4; $t110 = $l6; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$__astroPHP_M[$t109] = chr($t110 & 255); $__astroPHP_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroPHP_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroPHP_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1059($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f283($l0, 103);
f316(($l2 + 8) & 0xFFFFFFFF, $l0);
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l4 = ord($__astroPHP_M[$t1]);
f807($l0);
do {
$t2 = $l0 + 553; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = (__s32((__s8_32(ord($__astroPHP_M[$t2])))) > __s32(4294967295));
if ($t3) { break 1; }
$t4 = $l0 + 536; $t5 = 1; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
} while (false);
$t6 = $l0 + 548; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l5 = unpack('V', $__astroPHP_M, $t6)[1];
do {
do {
$t7 = $l0 + 544; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l6 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l6 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l7 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l7 + 16; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l0 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l0 < 20);
if ($t10) { break 1; }
$l0 = (($l0 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t11 = $l7; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ($l0 < (unpack('V', $__astroPHP_M, $t11)[1]));
if ($t12) { break 1; }
$t13 = $l7 + 16; $t14 = $l0; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
break 2;
} while (false);
$t15 = f2853($l6, 4, 20);
$l0 = $t15;
$t16 = $l0;
if ($t16) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t17 = $l0 + 16; $t18 = 4294967295; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 8; $t20 = $l4; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
$t21 = $l0 + 4; $t22 = $l5; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0; $t24 = $l1; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0 + 12; $t26 = $l3; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1060($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l9 = unpack('P', $__astroPHP_M, $t0)[1];
f297($l0, 13);
f1084(($l3 + 8) & 0xFFFFFFFF, $l0, $l2);
$t1 = $l0 + 548; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l3 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l3 + 8; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l6 = ord($__astroPHP_M[$t3]);
do {
do {
do {
$t4 = $l0 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l7 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l7 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l8 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l8 + 16; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l2 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l2 < 20);
if ($t7) { break 1; }
$l2 = (($l2 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t8 = $l8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ($l2 < (unpack('V', $__astroPHP_M, $t8)[1]));
if ($t9) { break 1; }
$t10 = $l8 + 16; $t11 = $l2; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
break 2;
} while (false);
$t12 = f2853($l7, 4, 20);
$l2 = $t12;
$t13 = ($l2 === 0);
if ($t13) { break 2; }
} while (false);
$t14 = $l2 + 16; $t15 = 4294967295; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l2 + 12; $t17 = $l5; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l2 + 8; $t19 = $l6; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255);
$t20 = $l2 + 4; $t21 = $l4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l2; $t23 = $l1; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
do {
$t24 = $l0 + 553; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$t25 = (__s32((__s8_32(ord($__astroPHP_M[$t24])))) > __s32(4294967295));
if ($t25) { break 1; }
f740(($l0 + 360) & 0xFFFFFFFF, $l2, ($l9 & 0xFFFFFFFF), ((__shru64($l9, 32)) & 0xFFFFFFFF));
} while (false);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

