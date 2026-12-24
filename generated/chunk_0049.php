<?php
namespace AstroPHP\Internal\Generated;
function f1380($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l5 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
f914(($l5 + 52) & 0xFFFFFFFF, $l1, 0, 0);
do {
do {
$t0 = $l1 + 552; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1) { break 1; }
$t2 = $l5 + 68; if ($t2 < 0 || $t2 + 2 > $__astroPHP_N) __oob($t2);
$t3 = ((((ord($__astroPHP_M[$t2]) | (ord($__astroPHP_M[$t2 + 1]) << 8))) & 61439) === 0);
if ($t3) { break 2; }
f653($l1, ($l5 + 52) & 0xFFFFFFFF, 0, 1);
break 2;
} while (false);
$t4 = $l5 + 68; if ($t4 < 0 || $t4 + 2 > $__astroPHP_N) __oob($t4);
$l6 = ($l2 & 255) ? 0 : 174;
$t5 = (((((ord($__astroPHP_M[$t4]) | (ord($__astroPHP_M[$t4 + 1]) << 8))) & ($l6 ^ 4294967295)) & 61439) === 0);
if ($t5) { break 1; }
f655($l1, ($l5 + 52) & 0xFFFFFFFF, $l6, 1);
} while (false);
f961(($l5 + 40) & 0xFFFFFFFF, $l1);
$t6 = $l5 + 44; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l7 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l5 + 76; $t8 = $l7; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l5 + 40; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l8 = ord($__astroPHP_M[$t9]);
$t10 = $l5 + 72; $t11 = $l8; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255);
do {
do {
do {
do {
do {
$t12 = $l1 + 552; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = ord($__astroPHP_M[$t12]);
if ($t13) { break 1; }
$t14 = f963($l1);
$l9 = $t14;
$t15 = f334($l1, 103);
$t16 = $t15;
if ($t16) { break 2; }
$l10 = 0;
$l11 = 255;
break 4;
} while (false);
$t17 = f334($l1, 126);
$l12 = $t17;
$t18 = f963($l1);
$l9 = $t18;
$t19 = f334($l1, 103);
$t20 = $t19;
if ($t20) { break 2; }
$l11 = 255;
$l10 = 0;
break 4;
} while (false);
$t21 = $l1 + 553; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$l6 = ord($__astroPHP_M[$t21]);
$t22 = $l1 + 553; $t23 = $l6 | 1; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255);
f316(($l5 + 32) & 0xFFFFFFFF, $l1);
$t24 = $l5 + 36; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l10 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l5 + 32; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$l11 = ord($__astroPHP_M[$t25]);
$t26 = $l1 + 553; $t27 = $l6; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255);
break 2;
} while (false);
$t28 = $l1 + 553; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$l6 = ord($__astroPHP_M[$t28]);
$t29 = $l1 + 553; $t30 = $l6 | 1; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255);
f316(($l5 + 24) & 0xFFFFFFFF, $l1);
$t31 = $l5 + 28; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l10 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l5 + 24; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$l11 = ord($__astroPHP_M[$t32]);
$t33 = $l1 + 553; $t34 = $l6; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255);
$t35 = ($l12 === 0);
if ($t35) { break 1; }
f2577(($l5 + 16) & 0xFFFFFFFF, ($l5 + 72) & 0xFFFFFFFF);
$t36 = $l5 + 16; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l5 + 20; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = f1381(unpack('V', $__astroPHP_M, $t36)[1], unpack('V', $__astroPHP_M, $t37)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t38);
$l12 = 1;
break 2;
} while (false);
$l12 = 0;
} while (false);
do {
do {
do {
$t39 = f1032(($l5 + 52) & 0xFFFFFFFF);
$t40 = (($t39 & 255) !== 255);
if ($t40) { break 1; }
$t41 = $l5 + 68; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$t42 = (((ord($__astroPHP_M[$t41])) & 160) === 0);
if ($t42) { break 3; }
$t43 = $l8 & 255;
if ($t43) { break 2; }
break 3;
} while (false);
$t44 = (($l8 & 255) === 0);
if ($t44) { break 2; }
} while (false);
$t45 = $l1 + 548; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = f1382($l3, unpack('V', $__astroPHP_M, $t45)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t46);
} while (false);
do {
do {
$t47 = (($l2 & 255) > 1);
if ($t47) { break 1; }
$t48 = $l1 + 552; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$t49 = (ord($__astroPHP_M[$t48])) & 1;
if ($t49) { break 2; }
} while (false);
f2604(($l5 + 8) & 0xFFFFFFFF, $l4);
$l13 = ($l1 + 320) & 0xFFFFFFFF;
$t50 = $l5 + 12; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l6 = __mul32((unpack('V', $__astroPHP_M, $t50)[1]), 20);
$t51 = $l5 + 8; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l2 = unpack('V', $__astroPHP_M, $t51)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$t52 = ($l6 === 0);
if ($t52) { break 2; }
$t53 = $l2; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l2 + 4; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = f1023(unpack('V', $__astroPHP_M, $t53)[1], unpack('V', $__astroPHP_M, $t54)[1]);
f306($l13, $t55);
$l6 = ($l6 + 4294967276) & 0xFFFFFFFF;
$l2 = ($l2 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t56 = $l1 + 548; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l6 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = $l1 + 544; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l14 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = f1032(($l5 + 52) & 0xFFFFFFFF);
$l13 = $t58;
$t59 = $l5 + 68; if ($t59 < 0 || $t59 + 2 > $__astroPHP_N) __oob($t59);
$l2 = (ord($__astroPHP_M[$t59]) | (ord($__astroPHP_M[$t59 + 1]) << 8));
do {
do {
do {
$t60 = (($l11 & 255) !== 255);
if ($t60) { break 1; }
$l1 = 0;
break 2;
} while (false);
do {
do {
$t61 = $l14 + 8; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l15 = unpack('V', $__astroPHP_M, $t61)[1];
$t62 = $l15 + 16; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l1 = unpack('V', $__astroPHP_M, $t62)[1];
$t63 = ($l1 < 8);
if ($t63) { break 1; }
$l1 = (($l1 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t64 = $l15; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = ($l1 < (unpack('V', $__astroPHP_M, $t64)[1]));
if ($t65) { break 1; }
$t66 = $l15 + 16; $t67 = $l1; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
break 2;
} while (false);
$t68 = f2853($l14, 4, 8);
$l1 = $t68;
$t69 = ($l1 === 0);
if ($t69) { break 3; }
} while (false);
$t70 = $l1 + 4; $t71 = $l10; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l1; $t73 = $l11; if ($t72 < 0 || $t72 + 1 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255);
} while (false);
$t74 = $l0 + 4; $t75 = $l6; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l0; $t77 = $l3; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l0 + 45; $t79 = $l13; if ($t78 < 0 || $t78 + 1 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255);
$t80 = $l0 + 44; $t81 = $l12; if ($t80 < 0 || $t80 + 1 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255);
$t82 = $l0 + 40; $t83 = 4294967295; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l0 + 36; $t85 = $l1; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l0 + 32; $t87 = $l9; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255); $__astroPHP_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroPHP_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroPHP_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l0 + 28; $t89 = $l7; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l0 + 24; $t91 = $l8; if ($t90 < 0 || $t90 + 1 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255);
$t92 = $l4; if ($t92 < 0 || $t92 + 8 > $__astroPHP_N) __oob($t92);
$t93 = $l0 + 8; $t94 = unpack('P', $__astroPHP_M, $t92)[1]; if ($t93 < 0 || $t93 + 8 > $__astroPHP_N) __oob($t93);
__st64($__astroPHP_M, $t93, $t94);
$t95 = $l4 + 8; if ($t95 < 0 || $t95 + 8 > $__astroPHP_N) __oob($t95);
$t96 = $l0 + 16; $t97 = unpack('P', $__astroPHP_M, $t95)[1]; if ($t96 < 0 || $t96 + 8 > $__astroPHP_N) __oob($t96);
__st64($__astroPHP_M, $t96, $t97);
$t98 = $l0 + 47; $t99 = ($l2 & 128) >> (7 & 31); if ($t98 < 0 || $t98 + 1 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255);
$t100 = $l0 + 46; $t101 = ($l2 >> (5 & 31)) & 1; if ($t100 < 0 || $t100 + 1 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255);
$__astroPHP_G0 = ($l5 + 80) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1381($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1079795, 4, 1079799, 59);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1382($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1078996, 4, 1079000, 65);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1383($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ord($__astroPHP_M[$t1]);
if ($t2) { break 2; }
do {
$t3 = (($l0 + 4) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l3 + 8; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((ord($__astroPHP_M[$t4])) !== 1);
if ($t5) { break 1; }
$t6 = $l3 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l3 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l3 + 16; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = $l2 + 8; $t9 = unpack('P', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = f693(($l2 + 8) & 0xFFFFFFFF, 1064944);
$t11 = ($t10 === 0);
if ($t11) { break 3; }
$t12 = $l3 + 36; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l2 + 8; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = f693(($l2 + 8) & 0xFFFFFFFF, 1064956);
$t16 = $t15;
if ($t16) { break 2; }
break 3;
} while (false);
$t17 = $l3 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = (unpack('V', $__astroPHP_M, $t17)[1]) + 8; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l2 + 8; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = f693(($l2 + 8) & 0xFFFFFFFF, 1064932);
$t22 = ($t21 === 0);
if ($t22) { break 2; }
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
$s0 = (int)(($l1 !== 0));
return $s0;
} while (false);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1384($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 548; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 304; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l0 + 308; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
f746(($l1 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t0)[1], unpack('V', $__astroPHP_M, $t1)[1], unpack('V', $__astroPHP_M, $t2)[1]);
$l0 = 0;
do {
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l2 === 0);
if ($t4) { break 1; }
$t5 = $l1 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = f2825($l2, $l3, 1064964, 3);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
f522($l1, $l2, $l3, 3, 1064968);
$t8 = $l1; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = f399(unpack('V', $__astroPHP_M, $t8)[1], unpack('V', $__astroPHP_M, $t9)[1], 1064984, 3);
$l0 = $t10;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1385($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l1 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1) { break 1; }
$l1 = 1;
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l0 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l0 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = f586($l2, $l0, 1067950, 4);
$t6 = $t5;
if ($t6) { break 1; }
$t7 = f586($l2, $l0, 1067954, 4);
$t8 = $t7;
if ($t8) { break 1; }
$t9 = f586($l2, $l0, 1067958, 2);
$t10 = $t9;
if ($t10) { break 1; }
$t11 = f586($l2, $l0, 1067960, 3);
$t12 = $t11;
if ($t12) { break 1; }
$t13 = f586($l2, $l0, 1067963, 5);
$t14 = $t13;
if ($t14) { break 1; }
$t15 = f586($l2, $l0, 1067968, 2);
$t16 = $t15;
if ($t16) { break 1; }
$t17 = f586($l2, $l0, 1067970, 3);
$t18 = $t17;
if ($t18) { break 1; }
$t19 = f586($l2, $l0, 1067973, 5);
$t20 = $t19;
if ($t20) { break 1; }
$t21 = f586($l2, $l0, 1067978, 4);
$t22 = $t21;
if ($t22) { break 1; }
$t23 = f586($l2, $l0, 1066281, 4);
$t24 = $t23;
if ($t24) { break 1; }
$t25 = f586($l2, $l0, 1067982, 5);
$t26 = $t25;
if ($t26) { break 1; }
$t27 = f586($l2, $l0, 1066474, 6);
$t28 = $t27;
if ($t28) { break 1; }
$t29 = f586($l2, $l0, 1067987, 5);
$t30 = $t29;
if ($t30) { break 1; }
$t31 = f586($l2, $l0, 1067992, 3);
$l1 = $t31;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1386($l0) {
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
$l1 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 48; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 288; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l0 + 56; $t3 = ((unpack('V', $__astroPHP_M, $t0)[1]) + $l2) & 0xFFFFFFFF; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
f796($l0);
$t4 = $l0 + 288; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l6 = unpack('P', $__astroPHP_M, $t4)[1];
$t5 = $l0 + 304; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l0 + 308; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
f2784(($l1 + 16) & 0xFFFFFFFF, ($l6 & 0xFFFFFFFF), ((__shru64($l6, 32)) & 0xFFFFFFFF), unpack('V', $__astroPHP_M, $t5)[1], unpack('V', $__astroPHP_M, $t6)[1]);
$t7 = $l1 + 16; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l7 = unpack('P', $__astroPHP_M, $t7)[1];
f337($l0);
$t8 = $l1 + 40; $t9 = 4294967295; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l1 + 32; $t11 = $l7; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 24; $t13 = $l6; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$t14 = f425($l0, ($l1 + 24) & 0xFFFFFFFF);
$l3 = $t14;
$l4 = 255;
$l5 = 0;
do {
$t15 = $l0 + 296; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = ((ord($__astroPHP_M[$t15])) !== 103);
if ($t16) { break 1; }
f1387(($l1 + 8) & 0xFFFFFFFF, $l0);
$t17 = $l1 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l5 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l1 + 8; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l4 = ord($__astroPHP_M[$t18]);
} while (false);
$t19 = $l0 + 544; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l0 + 548; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = f814(unpack('V', $__astroPHP_M, $t19)[1], $l2, unpack('V', $__astroPHP_M, $t20)[1], 0, $l3, $l4, $l5);
$l0 = $t21;
$__astroPHP_G0 = ($l1 + 48) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1387($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 308; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 292; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$l5 = (($l3 > $l4)) ? $l3 : $l4;
$t2 = $l1 + 304; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l6 = unpack('V', $__astroPHP_M, $t2)[1];
$l3 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t3 = ($l5 === $l3);
if ($t3) { break 1; }
$t4 = (($l6 + $l3) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l7 = ord($__astroPHP_M[$t4]);
$t5 = ((($l7 + 4294967287) & 0xFFFFFFFF) < 2);
if ($t5) { break 9; }
do {
$t6 = ($l7 + 4294967264) & 0xFFFFFFFF;
if ($t6 === 0) { break 10; } elseif ($t6 === 1) { break 3; } elseif ($t6 === 2) { break 2; } else { break 1; }
} while (false);
$t7 = ($l7 === 13);
if ($t7) { break 9; }
do {
$t8 = ($l7 + 4294967236) & 0xFFFFFFFF;
if ($t8 === 0) { break 2; } elseif ($t8 === 1) { break 3; } elseif ($t8 === 2) { break 2; } else { break 1; }
} while (false);
do {
$t9 = ($l7 + 4294967173) & 0xFFFFFFFF;
if ($t9 === 0) { break 2; } elseif ($t9 === 1) { break 3; } elseif ($t9 === 2) { break 2; } else { break 1; }
} while (false);
$t10 = ($l7 === 39);
if ($t10) { break 1; }
$t11 = ($l7 !== 96);
if ($t11) { break 2; }
} while (false);
f798($l1, 103);
$t12 = $l1 + 288; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$l8 = unpack('P', $__astroPHP_M, $t12)[1];
do {
$t13 = $l1 + 296; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$l3 = (((unpack('P', $__astroPHP_M, $t13)[1]) & 0xFFFFFFFF)) & 255;
$t14 = ($l3 + 4294967136) & 0xFFFFFFFF;
if ($t14 === 0) { break 4; } elseif ($t14 === 1) { break 3; } elseif ($t14 === 2) { break 6; } elseif ($t14 === 3) { break 6; } else { break 1; }
} while (false);
$t15 = ($l3 + 4294967189) & 0xFFFFFFFF;
if ($t15 === 0) { break 3; } elseif ($t15 === 1) { break 2; } elseif ($t15 === 2) { break 4; } else { break 2; }
} while (false);
$t16 = $l1 + 548; $t17 = $l4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 48; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l1 + 56; $t20 = ((unpack('V', $__astroPHP_M, $t18)[1]) + $l3) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
f805($l1);
$t21 = $l1 + 288; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$l8 = unpack('P', $__astroPHP_M, $t21)[1];
$t22 = $l1 + 304; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = $l1 + 308; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
f2784(($l2 + 24) & 0xFFFFFFFF, ($l8 & 0xFFFFFFFF), ((__shru64($l8, 32)) & 0xFFFFFFFF), unpack('V', $__astroPHP_M, $t22)[1], unpack('V', $__astroPHP_M, $t23)[1]);
$t24 = $l2 + 24; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$l9 = unpack('P', $__astroPHP_M, $t24)[1];
f337($l1);
$l3 = 0;
$t25 = $l2 + 60; $t26 = 0; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255);
$t27 = $l2 + 56; $t28 = 4294967295; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l2 + 48; $t30 = 0; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l2 + 40; $t32 = $l9; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
$t33 = $l2 + 32; $t34 = $l8; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
__st64($__astroPHP_M, $t33, $t34);
$t35 = f382($l1, ($l2 + 32) & 0xFFFFFFFF);
$l7 = $t35;
break 6;
} while (false);
$t36 = $l1 + 308; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l3 = ($l8 & 0xFFFFFFFF);
$t37 = ((unpack('V', $__astroPHP_M, $t36)[1]) <= $l3);
if ($t37) { break 4; }
do {
do {
$t38 = $l1 + 304; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = (((unpack('V', $__astroPHP_M, $t38)[1]) + $l3) & 0xFFFFFFFF); if ($t39 < 0 || $t39 + 1 > $__astroPHP_N) __oob($t39);
$l7 = ord($__astroPHP_M[$t39]);
$t40 = ($l7 + 4294967236) & 0xFFFFFFFF;
if ($t40 === 0) { break 6; } elseif ($t40 === 1) { break 2; } elseif ($t40 === 2) { break 6; } else { break 1; }
} while (false);
$t41 = ($l7 === 47);
if ($t41) { break 5; }
$t42 = ($l7 === 125);
if ($t42) { break 5; }
} while (false);
$t43 = $l1 + 48; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = $l1 + 56; $t45 = ((unpack('V', $__astroPHP_M, $t43)[1]) + $l3) & 0xFFFFFFFF; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
f805($l1);
$t46 = $l1 + 288; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
$l8 = unpack('P', $__astroPHP_M, $t46)[1];
$t47 = $l1 + 304; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = $l1 + 308; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
f2784($l2, ($l8 & 0xFFFFFFFF), ((__shru64($l8, 32)) & 0xFFFFFFFF), unpack('V', $__astroPHP_M, $t47)[1], unpack('V', $__astroPHP_M, $t48)[1]);
$t49 = $l2; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$l9 = unpack('P', $__astroPHP_M, $t49)[1];
f337($l1);
$l3 = 0;
$t50 = $l2 + 60; $t51 = 0; if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255);
$t52 = $l2 + 56; $t53 = 4294967295; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l2 + 48; $t55 = 0; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l2 + 40; $t57 = $l9; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
__st64($__astroPHP_M, $t56, $t57);
$t58 = $l2 + 32; $t59 = $l8; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
__st64($__astroPHP_M, $t58, $t59);
$t60 = f382($l1, ($l2 + 32) & 0xFFFFFFFF);
$l7 = $t60;
break 5;
} while (false);
f1356(($l2 + 16) & 0xFFFFFFFF, $l1);
$t61 = $l2 + 20; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l7 = unpack('V', $__astroPHP_M, $t61)[1];
$t62 = $l2 + 16; if ($t62 < 0 || $t62 + 1 > $__astroPHP_N) __oob($t62);
$l3 = ord($__astroPHP_M[$t62]);
break 4;
} while (false);
f337($l1);
$l3 = 1;
$t63 = f749($l1, ($l8 & 0xFFFFFFFF), 0);
$l7 = $t63;
break 3;
} while (false);
f867(($l2 + 32) & 0xFFFFFFFF, $l1, 0);
$t64 = f424($l1, ($l2 + 32) & 0xFFFFFFFF);
$l3 = $t64;
$t65 = $l1 + 548; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l7 = unpack('V', $__astroPHP_M, $t65)[1];
$t66 = $l1 + 544; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l5 = unpack('V', $__astroPHP_M, $t66)[1];
$t67 = $l2 + 80; $t68 = 6; if ($t67 < 0 || $t67 + 1 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255);
$t69 = $l2 + 84; $t70 = $l3; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = f821($l5, ($l8 & 0xFFFFFFFF), $l7, ($l2 + 80) & 0xFFFFFFFF);
$l7 = $t71;
$l3 = 1;
break 2;
} while (false);
f262(($l2 + 8) & 0xFFFFFFFF, $l1);
$t72 = $l2 + 12; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l7 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = $l2 + 8; if ($t73 < 0 || $t73 + 1 > $__astroPHP_N) __oob($t73);
$l3 = ord($__astroPHP_M[$t73]);
} while (false);
$t74 = $l0; $t75 = $l3; if ($t74 < 0 || $t74 + 1 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255);
$t76 = $l0 + 4; $t77 = $l7; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 96) & 0xFFFFFFFF;
return;
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1388($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
f1398(($l4 + 16) & 0xFFFFFFFF, $l1);
$t0 = $l4 + 20; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l4 + 28; $t2 = $l5; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l4 + 16; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l6 = ord($__astroPHP_M[$t3]);
$t4 = $l4 + 24; $t5 = $l6; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
$l7 = 1;
$l8 = 0;
do {
$t6 = $l1 + 552; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = ((ord($__astroPHP_M[$t6])) !== 1);
if ($t7) { break 1; }
$t8 = f1001($l1);
$l8 = $t8;
} while (false);
f752(($l4 + 32) & 0xFFFFFFFF, $l1);
do {
$t9 = f334($l1, 141);
$l9 = $t9;
$t10 = $l9;
if ($t10) { break 1; }
$t11 = f1385(($l4 + 24) & 0xFFFFFFFF);
$l7 = $t11;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t12 = f1392(($l4 + 24) & 0xFFFFFFFF);
$t13 = $t12;
if ($t13) { break 1; }
f2604(($l4 + 8) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
$t14 = $l4 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l4 + 12; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = f1383(unpack('V', $__astroPHP_M, $t14)[1], unpack('V', $__astroPHP_M, $t15)[1]);
$l10 = $t16;
$t17 = f1395(($l4 + 24) & 0xFFFFFFFF);
$l11 = $t17;
$t18 = $l1 + 221; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l12 = ord($__astroPHP_M[$t18]);
$t19 = $l7;
if ($t19) { break 5; }
$t20 = $l11;
if ($t20) { break 2; }
break 5;
} while (false);
$t21 = f1395(($l4 + 24) & 0xFFFFFFFF);
$l10 = $t21;
$t22 = $l1 + 221; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$l12 = ord($__astroPHP_M[$t22]);
$t23 = $l7;
if ($t23) { break 3; }
$t24 = $l10;
if ($t24) { break 2; }
break 3;
} while (false);
$t25 = $l1 + 221; $t26 = 1; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255);
break 3;
} while (false);
$t27 = $l1 + 221; $t28 = 1; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255);
} while (false);
$l10 = 1;
$t29 = $l9;
if ($t29) { break 2; }
break 3;
} while (false);
$t30 = (($l9 | ($l10 ^ 1)) === 0);
if ($t30) { break 2; }
} while (false);
do {
$t31 = $l3;
if ($t31) { break 1; }
$t32 = $l7;
if ($t32) { break 3; }
} while (false);
f780($l1, 130);
break 3;
} while (false);
f781($l1, 130);
$t33 = $l1 + 292; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = $l1 + 548; $t35 = unpack('V', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
break 2;
} while (false);
f283($l1, 130);
} while (false);
$t36 = $l1 + 548; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l9 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l1 + 544; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l1 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = $l4 + 40; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$t39 = $l4 + 56; $t40 = unpack('P', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$t41 = $l4 + 32; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$t42 = $l4 + 48; $t43 = unpack('P', $__astroPHP_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
$t44 = f411($l1, $l2, $l9, $l6, $l5, $l8, ($l4 + 48) & 0xFFFFFFFF);
$l1 = $t44;
$t45 = $l0 + 6; $t46 = $l12; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255);
$t47 = $l0 + 5; $t48 = $l10; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255);
$t49 = $l0 + 4; $t50 = $l7; if ($t49 < 0 || $t49 + 1 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255);
$t51 = $l0; $t52 = $l1; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1389($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l3 + 48; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 40; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l3 + 52; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$l4 = ($l1 + 320) & 0xFFFFFFFF;
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t7 = $l1 + 288; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l8 = unpack('P', $__astroPHP_M, $t7)[1];
do {
do {
$t8 = $l1 + 312; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = unpack('V', $__astroPHP_M, $t8)[1];
if ($t9) { break 1; }
do {
do {
do {
do {
do {
$t10 = $l1 + 296; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l5 = (((unpack('P', $__astroPHP_M, $t10)[1]) & 0xFFFFFFFF)) & 255;
$t11 = ($l5 + 4294967189) & 0xFFFFFFFF;
if ($t11 === 0) { break 4; } elseif ($t11 === 1) { break 2; } elseif ($t11 === 2) { break 5; } else { break 1; }
} while (false);
$t12 = ($l5 === 167);
if ($t12) { break 2; }
} while (false);
$t13 = $l3 + 48; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l0 + 8; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l3 + 40; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l0; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
f248(($l0 + 16) & 0xFFFFFFFF, $l1);
break 8;
} while (false);
$t19 = f745($l1);
f286(($l3 + 40) & 0xFFFFFFFF, 0, $t19);
continue 5;
} while (false);
f337($l1);
$l5 = ($l8 & 0xFFFFFFFF);
$t20 = $l1 + 296; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$l6 = ((unpack('P', $__astroPHP_M, $t20)[1]) & 0xFFFFFFFF);
$l7 = $l6 & 255;
$t21 = ($l7 === 130);
if ($t21) { break 3; }
do {
$t22 = (((($l6 + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t22) { break 1; }
do {
$t23 = ($l7 === 96);
if ($t23) { break 1; }
do {
$t24 = ($l7 === 141);
if ($t24) { break 1; }
$t25 = $l3 + 48; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$t26 = $l0 + 8; $t27 = unpack('P', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$t28 = $l3 + 40; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$t29 = $l0; $t30 = unpack('P', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
f248(($l0 + 16) & 0xFFFFFFFF, $l1);
break 9;
} while (false);
f337($l1);
f1391(($l3 + 56) & 0xFFFFFFFF, $l1, $l5, $l2);
$t31 = $l3 + 56; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = ((unpack('V', $__astroPHP_M, $t31)[1]) === 1);
if ($t32) { break 7; }
$t33 = $l3 + 60; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l5 = ((unpack('V', $__astroPHP_M, $t33)[1]) + 8) & 0xFFFFFFFF;
f2577(($l3 + 32) & 0xFFFFFFFF, $l5);
$t34 = $l3 + 32; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l3 + 36; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = $l1 + 304; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l1 + 308; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
f2784(($l3 + 24) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t34)[1], unpack('V', $__astroPHP_M, $t35)[1], unpack('V', $__astroPHP_M, $t36)[1], unpack('V', $__astroPHP_M, $t37)[1]);
$t38 = $l3 + 28; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l6 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = $l3 + 76; $t40 = $l6; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l3 + 24; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l7 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = $l3 + 72; $t43 = $l7; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l1 + 348; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = $l1 + 352; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = f2873(($l3 + 72) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t44)[1], unpack('V', $__astroPHP_M, $t45)[1]);
$t47 = $t46;
if ($t47) { break 7; }
f2577(($l3 + 16) & 0xFFFFFFFF, $l5);
$t48 = $l3 + 16; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = $l3 + 20; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = f1400(unpack('V', $__astroPHP_M, $t48)[1], unpack('V', $__astroPHP_M, $t49)[1], $l7, $l6);
f306($l4, $t50);
continue 6;
} while (false);
f1394(($l3 + 8) & 0xFFFFFFFF, $l1, $l5);
do {
$t51 = $l3 + 8; if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$l5 = ord($__astroPHP_M[$t51]);
$t52 = ($l5 === 255);
if ($t52) { break 1; }
$t53 = $l3 + 12; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
f286(($l3 + 40) & 0xFFFFFFFF, $l5, unpack('V', $__astroPHP_M, $t53)[1]);
continue 6;
} while (false);
$t54 = $l3 + 48; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
$t55 = $l0 + 8; $t56 = unpack('P', $__astroPHP_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
__st64($__astroPHP_M, $t55, $t56);
$t57 = $l3 + 40; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
$t58 = $l0; $t59 = unpack('P', $__astroPHP_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
__st64($__astroPHP_M, $t58, $t59);
f248(($l0 + 16) & 0xFFFFFFFF, $l1);
break 7;
} while (false);
$t60 = $l1 + 304; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = $l1 + 288; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
$l8 = unpack('P', $__astroPHP_M, $t61)[1];
$l6 = ($l8 & 0xFFFFFFFF);
$t62 = $l3 + 56; $t63 = ((unpack('V', $__astroPHP_M, $t60)[1]) + $l6) & 0xFFFFFFFF; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l3 + 60; $t65 = ((((__shru64($l8, 32)) & 0xFFFFFFFF)) - $l6) & 0xFFFFFFFF; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
do {
$t66 = f693(($l3 + 56) & 0xFFFFFFFF, 1068060);
$t67 = $t66;
if ($t67) { break 1; }
$t68 = f755($l1, $l5, 1);
f286(($l3 + 40) & 0xFFFFFFFF, 1, $t68);
continue 5;
} while (false);
f1393($l3, $l1, $l5, 1);
$t69 = $l3 + 4; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
f286(($l3 + 40) & 0xFFFFFFFF, 1, unpack('V', $__astroPHP_M, $t69)[1]);
continue 4;
} while (false);
f337($l1);
$l5 = ($l8 & 0xFFFFFFFF);
do {
$t70 = f334($l1, 102);
$t71 = $t70;
if ($t71) { break 1; }
$t72 = f749($l1, $l5, 1);
f286(($l3 + 40) & 0xFFFFFFFF, 3, $t72);
continue 4;
} while (false);
$t73 = f750($l1, $l5);
f286(($l3 + 40) & 0xFFFFFFFF, 4, $t73);
continue 3;
} while (false);
$t74 = $l3 + 48; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
$t75 = $l0 + 8; $t76 = unpack('P', $__astroPHP_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
__st64($__astroPHP_M, $t75, $t76);
$t77 = $l3 + 40; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
$t78 = $l0; $t79 = unpack('P', $__astroPHP_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
__st64($__astroPHP_M, $t78, $t79);
$t80 = $l0 + 28; $t81 = 4294967295; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l0 + 20; $t83 = $l8; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
__st64($__astroPHP_M, $t82, $t83);
$t84 = $l0 + 16; $t85 = 1; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
break 4;
} while (false);
$t86 = f751($l1, $l5, 1);
f286(($l3 + 40) & 0xFFFFFFFF, 2, $t86);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t87 = $l3 + 48; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
$t88 = $l0 + 8; $t89 = unpack('P', $__astroPHP_M, $t87)[1]; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
__st64($__astroPHP_M, $t88, $t89);
$t90 = $l3 + 40; if ($t90 < 0 || $t90 + 8 > $__astroPHP_N) __oob($t90);
$t91 = $l0; $t92 = unpack('P', $__astroPHP_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroPHP_N) __oob($t91);
__st64($__astroPHP_M, $t91, $t92);
$t93 = $l3 + 56; if ($t93 < 0 || $t93 + 8 > $__astroPHP_N) __oob($t93);
$t94 = $l0 + 16; $t95 = unpack('P', $__astroPHP_M, $t93)[1]; if ($t94 < 0 || $t94 + 8 > $__astroPHP_N) __oob($t94);
__st64($__astroPHP_M, $t94, $t95);
$t96 = $l3 + 64; if ($t96 < 0 || $t96 + 8 > $__astroPHP_N) __oob($t96);
$t97 = $l0 + 24; $t98 = unpack('P', $__astroPHP_M, $t96)[1]; if ($t97 < 0 || $t97 + 8 > $__astroPHP_N) __oob($t97);
__st64($__astroPHP_M, $t97, $t98);
} while (false);
$__astroPHP_G0 = ($l3 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1390($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroPHP_G0 - 144) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
do {
do {
do {
do {
$t0 = $l2; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 3; } else { break 1; }
} while (false);
$t2 = $l2 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l5 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l5 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l5 = unpack('V', $__astroPHP_M, $t4)[1];
break 4;
} while (false);
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l2 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l5 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l2 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l2 = unpack('V', $__astroPHP_M, $t7)[1];
break 3;
} while (false);
f2577(($l4 + 24) & 0xFFFFFFFF, $l2);
$t8 = $l4 + 24; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l4 + 28; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l1 + 304; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l1 + 308; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
f2784(($l4 + 16) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t8)[1], unpack('V', $__astroPHP_M, $t9)[1], unpack('V', $__astroPHP_M, $t10)[1], unpack('V', $__astroPHP_M, $t11)[1]);
$t12 = $l4 + 20; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l2 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l4 + 16; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l5 = unpack('V', $__astroPHP_M, $t13)[1];
break 2;
} while (false);
f2577(($l4 + 40) & 0xFFFFFFFF, $l2);
$t14 = $l4 + 40; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l4 + 44; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l1 + 304; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l1 + 308; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
f2784(($l4 + 32) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t14)[1], unpack('V', $__astroPHP_M, $t15)[1], unpack('V', $__astroPHP_M, $t16)[1], unpack('V', $__astroPHP_M, $t17)[1]);
$t18 = $l4 + 36; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l2 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l4 + 32; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l5 = unpack('V', $__astroPHP_M, $t19)[1];
} while (false);
$t20 = $l4 + 52; $t21 = $l2; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l4 + 48; $t23 = $l5; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l4 + 84; $t25 = 14; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l4 + 80; $t27 = ($l4 + 48) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
f743(($l4 + 56) & 0xFFFFFFFF, 1048579, ($l4 + 80) & 0xFFFFFFFF);
$t28 = $l1 + 548; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l2 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l1 + 304; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l1 + 308; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
f746(($l4 + 8) & 0xFFFFFFFF, $l2, unpack('V', $__astroPHP_M, $t29)[1], unpack('V', $__astroPHP_M, $t30)[1]);
do {
do {
do {
$t31 = $l4 + 8; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l5 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = ($l5 === 0);
if ($t32) { break 1; }
$t33 = $l4 + 12; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
f2950(($l4 + 80) & 0xFFFFFFFF, ($l4 + 56) & 0xFFFFFFFF, $l5, unpack('V', $__astroPHP_M, $t33)[1]);
f238(($l4 + 68) & 0xFFFFFFFF, ($l4 + 80) & 0xFFFFFFFF);
$t34 = $l4 + 68; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = ((unpack('V', $__astroPHP_M, $t34)[1]) !== 1);
if ($t35) { break 1; }
$t36 = $l1 + 48; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l4 + 72; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l6 = ((unpack('V', $__astroPHP_M, $t37)[1]) + $l2) & 0xFFFFFFFF;
$t38 = $l1 + 56; $t39 = ((unpack('V', $__astroPHP_M, $t36)[1]) + $l6) & 0xFFFFFFFF; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
do {
do {
$t40 = $l3;
if ($t40) { break 1; }
f761(($l4 + 80) & 0xFFFFFFFF, $l1);
break 2;
} while (false);
f747(($l4 + 80) & 0xFFFFFFFF, $l1);
} while (false);
$t41 = $l4 + 88; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$l10 = unpack('P', $__astroPHP_M, $t41)[1];
$t42 = $l4 + 80; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
$t43 = $l1 + 288; $t44 = unpack('P', $__astroPHP_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
$t45 = $l1 + 296; $t46 = $l10; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
__st64($__astroPHP_M, $t45, $t46);
$t47 = ($l6 <= $l2);
if ($t47) { break 1; }
$t48 = $l1 + 304; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = $l1 + 308; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
f2784($l4, $l2, $l6, unpack('V', $__astroPHP_M, $t48)[1], unpack('V', $__astroPHP_M, $t49)[1]);
$t50 = $l4 + 4; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l3 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = $l4; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l7 = unpack('V', $__astroPHP_M, $t51)[1];
do {
do {
$t52 = $l1 + 544; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l8 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = $l8 + 8; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l9 = unpack('V', $__astroPHP_M, $t53)[1];
$t54 = $l9 + 16; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l5 = unpack('V', $__astroPHP_M, $t54)[1];
$t55 = ($l5 < 28);
if ($t55) { break 1; }
$l5 = (($l5 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t56 = $l9; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = ($l5 < (unpack('V', $__astroPHP_M, $t56)[1]));
if ($t57) { break 1; }
$t58 = $l9 + 16; $t59 = $l5; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
break 2;
} while (false);
$t60 = f2853($l8, 4, 28);
$l5 = $t60;
$t61 = ($l5 === 0);
if ($t61) { break 4; }
} while (false);
$t62 = $l5 + 24; $t63 = 4294967295; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l5 + 20; $t65 = $l3; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l5 + 16; $t67 = $l7; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l5 + 12; $t69 = $l3; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l5 + 8; $t71 = $l7; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l5 + 4; $t73 = $l6; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l5; $t75 = $l2; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l1 + 544; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
f417($l0, unpack('V', $__astroPHP_M, $t76)[1], 0, $l5);
break 2;
} while (false);
$t77 = $l0 + 8; $t78 = 0; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l0; $t80 = 4; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
__st64($__astroPHP_M, $t79, $t80);
$t81 = $l1 + 544; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$t82 = $l0 + 12; $t83 = unpack('V', $__astroPHP_M, $t81)[1]; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
} while (false);
f26(($l4 + 56) & 0xFFFFFFFF);
$__astroPHP_G0 = ($l4 + 144) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1391($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 130);
if ($t1) { break 1; }
f1398(($l4 + 8) & 0xFFFFFFFF, $l1);
$t2 = $l4 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l4 + 8; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l6 = ord($__astroPHP_M[$t3]);
do {
do {
$t4 = $l3;
if ($t4) { break 1; }
f283($l1, 130);
break 2;
} while (false);
f780($l1, 130);
} while (false);
$t5 = $l1 + 544; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 548; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = f756(unpack('V', $__astroPHP_M, $t5)[1], $l2, unpack('V', $__astroPHP_M, $t6)[1], $l6, $l5);
$t8 = $l0 + 4; $t9 = $t7; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l1 = 0;
break 2;
} while (false);
do {
do {
$t10 = $l3;
if ($t10) { break 1; }
f283($l1, 130);
break 2;
} while (false);
f780($l1, 130);
} while (false);
$t11 = $l0 + 12; $t12 = 4294967295; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 4; $t14 = $l2; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l1 + 548; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l0 + 8; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$l1 = 1;
} while (false);
$t18 = $l0; $t19 = $l1; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1392($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l1 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l0 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = f586(unpack('V', $__astroPHP_M, $t3)[1], unpack('V', $__astroPHP_M, $t4)[1], 1067995, 5);
$l1 = $t5;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

