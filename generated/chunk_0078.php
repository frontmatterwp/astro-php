<?php
namespace AstroValidation;
function f2727($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4 + 40; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 32; $t3 = 4; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l1 + 52; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l4 + 44; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
f2681(($l4 + 32) & 0xFFFFFFFF, $l2, $l3);
do {
do {
while (true) {
f2726(($l4 + 12) & 0xFFFFFFFF, $l1);
$t7 = $l4 + 16; if ($t7 + 4 > $__hbN) __oob($t7);
$l3 = unpack('V', $__hbM, $t7)[1];
do {
do {
$t8 = $l4 + 12; if ($t8 + 1 > $__hbN) __oob($t8);
$l2 = ord($__hbM[$t8]);
$t9 = ($l2 + 4294967042) & 0xFFFFFFFF;
if ($t9 === 0) { break 4; } elseif ($t9 === 1) { break 2; } else { break 1; }
} while (false);
f2681(($l4 + 32) & 0xFFFFFFFF, $l2, $l3);
continue 2;
} while (false);
f2728(($l4 + 12) & 0xFFFFFFFF, $l1);
$t10 = $l4 + 16; if ($t10 + 4 > $__hbN) __oob($t10);
$l3 = unpack('V', $__hbM, $t10)[1];
do {
do {
$t11 = $l4 + 12; if ($t11 + 1 > $__hbN) __oob($t11);
$l2 = ord($__hbM[$t11]);
$t12 = ($l2 + 4294967042) & 0xFFFFFFFF;
if ($t12 === 0) { break 4; } elseif ($t12 === 1) { break 2; } else { break 1; }
} while (false);
f2681(($l4 + 32) & 0xFFFFFFFF, $l2, $l3);
continue 2;
} while (false);
break;
}
$t13 = $l0; $t14 = 0; if ($t13 + 1 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255);
$t15 = $l4 + 32; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l4 + 15; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l4 + 12; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l0 + 1; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l4 + 40; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l4 + 23; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l4 + 20; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l0 + 9; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
$t27 = $l4 + 27; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = $l0 + 16; $t29 = unpack('V', $__hbM, $t27)[1]; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
break 2;
} while (false);
$t30 = $l0; $t31 = 255; if ($t30 + 1 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255);
$t32 = $l0 + 4; $t33 = $l3; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
} while (false);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f2728($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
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
$l2 = ($__hbG0 - 160) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 24; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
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
do {
$t1 = f2674($l1, 91);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = $l1 + 20; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = unpack('V', $__hbM, $t3)[1];
$t4 = $l1 + 24; if ($t4 + 4 > $__hbN) __oob($t4);
$l4 = unpack('V', $__hbM, $t4)[1];
do {
$t5 = f2674($l1, 92);
$t6 = $t5;
if ($t6) { break 1; }
$t7 = $l1 + 24; if ($t7 + 4 > $__hbN) __oob($t7);
$l4 = unpack('V', $__hbM, $t7)[1];
break 4;
} while (false);
f2700(($l2 + 68) & 0xFFFFFFFF, $l1, $l4);
do {
$t8 = $l2 + 76; if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = ((ord($__hbM[$t8])) === 255);
if ($t9) { break 1; }
do {
do {
$t10 = $l1 + 52; if ($t10 + 4 > $__hbN) __oob($t10);
$l1 = unpack('V', $__hbM, $t10)[1];
$t11 = $l1 + 8; if ($t11 + 4 > $__hbN) __oob($t11);
$l5 = unpack('V', $__hbM, $t11)[1];
$t12 = $l5 + 16; if ($t12 + 4 > $__hbN) __oob($t12);
$l3 = unpack('V', $__hbM, $t12)[1];
$t13 = ($l3 < 12);
if ($t13) { break 1; }
$l3 = (($l3 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t14 = $l5; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = ($l3 < (unpack('V', $__hbM, $t14)[1]));
if ($t15) { break 1; }
$t16 = $l5 + 16; $t17 = $l3; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
break 2;
} while (false);
$t18 = f2853($l1, 4, 12);
$l3 = $t18;
$t19 = ($l3 === 0);
if ($t19) { break 12; }
} while (false);
$t20 = $l2 + 76; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = $l3 + 8; $t22 = unpack('V', $__hbM, $t20)[1]; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l2 + 68; if ($t23 + 8 > $__hbN) __oob($t23);
$t24 = $l3; $t25 = unpack('P', $__hbM, $t23)[1]; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
$l5 = 1;
break 16;
} while (false);
f2701(($l2 + 28) & 0xFFFFFFFF, $l1, $l4);
$t26 = $l2 + 28; if ($t26 + 4 > $__hbN) __oob($t26);
$l6 = unpack('V', $__hbM, $t26)[1];
do {
$t27 = $l2 + 53; if ($t27 + 1 > $__hbN) __oob($t27);
$l5 = ord($__hbM[$t27]);
$t28 = ($l5 !== 255);
if ($t28) { break 1; }
$l5 = 254;
$l3 = $l6;
break 6;
} while (false);
$t29 = $l2 + 45; if ($t29 + 8 > $__hbN) __oob($t29);
$t30 = $l2 + 93; $t31 = unpack('P', $__hbM, $t29)[1]; if ($t30 + 8 > $__hbN) __oob($t30);
__st64($__hbM, $t30, $t31);
$t32 = $l2 + 40; if ($t32 + 8 > $__hbN) __oob($t32);
$t33 = $l2 + 88; $t34 = unpack('P', $__hbM, $t32)[1]; if ($t33 + 8 > $__hbN) __oob($t33);
__st64($__hbM, $t33, $t34);
$t35 = $l2 + 32; if ($t35 + 8 > $__hbN) __oob($t35);
$t36 = $l2 + 80; $t37 = unpack('P', $__hbM, $t35)[1]; if ($t36 + 8 > $__hbN) __oob($t36);
__st64($__hbM, $t36, $t37);
$t38 = ($l5 === 2);
if ($t38) { break 2; }
$t39 = $l2 + 54; if ($t39 + 2 > $__hbN) __oob($t39);
$l7 = (ord($__hbM[$t39]) | (ord($__hbM[$t39 + 1]) << 8));
do {
do {
$t40 = $l1 + 52; if ($t40 + 4 > $__hbN) __oob($t40);
$l8 = unpack('V', $__hbM, $t40)[1];
$t41 = $l8 + 8; if ($t41 + 4 > $__hbN) __oob($t41);
$l1 = unpack('V', $__hbM, $t41)[1];
$t42 = $l1 + 16; if ($t42 + 4 > $__hbN) __oob($t42);
$l3 = unpack('V', $__hbM, $t42)[1];
$t43 = ($l3 < 28);
if ($t43) { break 1; }
$l3 = (($l3 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t44 = $l1; if ($t44 + 4 > $__hbN) __oob($t44);
$t45 = ($l3 < (unpack('V', $__hbM, $t44)[1]));
if ($t45) { break 1; }
$t46 = $l1 + 16; $t47 = $l3; if ($t46 + 4 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255); $__hbM[$t46 + 1] = chr(($t47 >> 8) & 255); $__hbM[$t46 + 2] = chr(($t47 >> 16) & 255); $__hbM[$t46 + 3] = chr(($t47 >> 24) & 255);
break 2;
} while (false);
$t48 = f2853($l8, 4, 28);
$l3 = $t48;
$t49 = ($l3 === 0);
if ($t49) { break 11; }
} while (false);
$t50 = $l3; $t51 = $l6; if ($t50 + 4 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255); $__hbM[$t50 + 1] = chr(($t51 >> 8) & 255); $__hbM[$t50 + 2] = chr(($t51 >> 16) & 255); $__hbM[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l2 + 80; if ($t52 + 8 > $__hbN) __oob($t52);
$t53 = $l3 + 4; $t54 = unpack('P', $__hbM, $t52)[1]; if ($t53 + 8 > $__hbN) __oob($t53);
__st64($__hbM, $t53, $t54);
$t55 = $l2 + 88; if ($t55 + 8 > $__hbN) __oob($t55);
$t56 = $l3 + 12; $t57 = unpack('P', $__hbM, $t55)[1]; if ($t56 + 8 > $__hbN) __oob($t56);
__st64($__hbM, $t56, $t57);
$t58 = $l2 + 93; if ($t58 + 8 > $__hbN) __oob($t58);
$t59 = $l3 + 17; $t60 = unpack('P', $__hbM, $t58)[1]; if ($t59 + 8 > $__hbN) __oob($t59);
__st64($__hbM, $t59, $t60);
$t61 = $l3 + 26; $t62 = $l7; if ($t61 + 2 > $__hbN) __oob($t61);
$__hbM[$t61] = chr($t62 & 255); $__hbM[$t61 + 1] = chr(($t62 >> 8) & 255);
$t63 = $l3 + 25; $t64 = $l5; if ($t63 + 1 > $__hbN) __oob($t63);
$__hbM[$t63] = chr($t64 & 255);
$l5 = 2;
break 5;
} while (false);
$t65 = f2674($l1, 94);
$l6 = $t65;
f2724(($l2 + 28) & 0xFFFFFFFF, $l1);
$t66 = $l2 + 32; if ($t66 + 4 > $__hbN) __oob($t66);
$l5 = unpack('V', $__hbM, $t66)[1];
$t67 = $l2 + 28; if ($t67 + 1 > $__hbN) __oob($t67);
$l7 = ord($__hbM[$t67]);
$t68 = ($l7 === 255);
if ($t68) { break 12; }
$t69 = $l2 + 44; if ($t69 + 4 > $__hbN) __oob($t69);
$l8 = unpack('V', $__hbM, $t69)[1];
$t70 = $l2 + 64; $t71 = $l8; if ($t70 + 4 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255); $__hbM[$t70 + 1] = chr(($t71 >> 8) & 255); $__hbM[$t70 + 2] = chr(($t71 >> 16) & 255); $__hbM[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l2 + 36; if ($t72 + 8 > $__hbN) __oob($t72);
$l14 = unpack('P', $__hbM, $t72)[1];
$t73 = $l2 + 56; $t74 = $l14; if ($t73 + 8 > $__hbN) __oob($t73);
__st64($__hbM, $t73, $t74);
$t75 = $l2 + 28; $t76 = $l5; if ($t75 + 4 > $__hbN) __oob($t75);
$__hbM[$t75] = chr($t76 & 255); $__hbM[$t75 + 1] = chr(($t76 >> 8) & 255); $__hbM[$t75 + 2] = chr(($t76 >> 16) & 255); $__hbM[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l2 + 32; $t78 = $l14; if ($t77 + 8 > $__hbN) __oob($t77);
__st64($__hbM, $t77, $t78);
$t79 = $l2 + 40; $t80 = $l8; if ($t79 + 4 > $__hbN) __oob($t79);
$__hbM[$t79] = chr($t80 & 255); $__hbM[$t79 + 1] = chr(($t80 >> 8) & 255); $__hbM[$t79 + 2] = chr(($t80 >> 16) & 255); $__hbM[$t79 + 3] = chr(($t80 >> 24) & 255);
do {
$t81 = f2674($l1, 93);
$t82 = $t81;
if ($t82) { break 1; }
$l5 = 254;
$t83 = $l1 + 56; if ($t83 + 4 > $__hbN) __oob($t83);
$l6 = unpack('V', $__hbM, $t83)[1];
$t84 = $l1 + 24; if ($t84 + 4 > $__hbN) __oob($t84);
$t85 = f2698(($l6 + $l3) & 0xFFFFFFFF, ($l6 + (unpack('V', $__hbM, $t84)[1])) & 0xFFFFFFFF, 1106559, 12);
$l3 = $t85;
break 5;
} while (false);
$t86 = $l1 + 56; if ($t86 + 4 > $__hbN) __oob($t86);
$l8 = unpack('V', $__hbM, $t86)[1];
$t87 = $l1 + 24; if ($t87 + 4 > $__hbN) __oob($t87);
$l9 = ($l8 + (unpack('V', $__hbM, $t87)[1])) & 0xFFFFFFFF;
$l8 = ($l8 + $l3) & 0xFFFFFFFF;
$t88 = f2730($l7, ($l2 + 28) & 0xFFFFFFFF);
$l4 = $t88;
$t89 = $l6 & $l4;
if ($t89) { break 3; }
do {
do {
$t90 = $l1 + 52; if ($t90 + 4 > $__hbN) __oob($t90);
$l10 = unpack('V', $__hbM, $t90)[1];
$t91 = $l10 + 8; if ($t91 + 4 > $__hbN) __oob($t91);
$l1 = unpack('V', $__hbM, $t91)[1];
$t92 = $l1 + 16; if ($t92 + 4 > $__hbN) __oob($t92);
$l3 = unpack('V', $__hbM, $t92)[1];
$t93 = ($l3 < 28);
if ($t93) { break 1; }
$l3 = (($l3 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t94 = $l1; if ($t94 + 4 > $__hbN) __oob($t94);
$t95 = ($l3 < (unpack('V', $__hbM, $t94)[1]));
if ($t95) { break 1; }
$t96 = $l1 + 16; $t97 = $l3; if ($t96 + 4 > $__hbN) __oob($t96);
$__hbM[$t96] = chr($t97 & 255); $__hbM[$t96 + 1] = chr(($t97 >> 8) & 255); $__hbM[$t96 + 2] = chr(($t97 >> 16) & 255); $__hbM[$t96 + 3] = chr(($t97 >> 24) & 255);
break 2;
} while (false);
$t98 = f2853($l10, 4, 28);
$l3 = $t98;
$t99 = ($l3 === 0);
if ($t99) { break 10; }
} while (false);
$t100 = $l3 + 8; $t101 = $l5; if ($t100 + 4 > $__hbN) __oob($t100);
$__hbM[$t100] = chr($t101 & 255); $__hbM[$t100 + 1] = chr(($t101 >> 8) & 255); $__hbM[$t100 + 2] = chr(($t101 >> 16) & 255); $__hbM[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l3 + 4; $t103 = $l9; if ($t102 + 4 > $__hbN) __oob($t102);
$__hbM[$t102] = chr($t103 & 255); $__hbM[$t102 + 1] = chr(($t103 >> 8) & 255); $__hbM[$t102 + 2] = chr(($t103 >> 16) & 255); $__hbM[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l3; $t105 = $l8; if ($t104 + 4 > $__hbN) __oob($t104);
$__hbM[$t104] = chr($t105 & 255); $__hbM[$t104 + 1] = chr(($t105 >> 8) & 255); $__hbM[$t104 + 2] = chr(($t105 >> 16) & 255); $__hbM[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l2 + 56; if ($t106 + 8 > $__hbN) __oob($t106);
$t107 = $l3 + 12; $t108 = unpack('P', $__hbM, $t106)[1]; if ($t107 + 8 > $__hbN) __oob($t107);
__st64($__hbM, $t107, $t108);
$t109 = $l2 + 64; if ($t109 + 4 > $__hbN) __oob($t109);
$t110 = $l3 + 20; $t111 = unpack('V', $__hbM, $t109)[1]; if ($t110 + 4 > $__hbN) __oob($t110);
$__hbM[$t110] = chr($t111 & 255); $__hbM[$t110 + 1] = chr(($t111 >> 8) & 255); $__hbM[$t110 + 2] = chr(($t111 >> 16) & 255); $__hbM[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l3 + 26; $t113 = $l7; if ($t112 + 1 > $__hbN) __oob($t112);
$__hbM[$t112] = chr($t113 & 255);
$t114 = $l3 + 25; $t115 = $l4; if ($t114 + 1 > $__hbN) __oob($t114);
$__hbM[$t114] = chr($t115 & 255);
$t116 = $l3 + 24; $t117 = $l6; if ($t116 + 1 > $__hbN) __oob($t116);
$__hbM[$t116] = chr($t117 & 255);
$l5 = 4;
break 4;
} while (false);
$t118 = $l1 + 24; $t119 = $l4; if ($t118 + 4 > $__hbN) __oob($t118);
$__hbM[$t118] = chr($t119 & 255); $__hbM[$t118 + 1] = chr(($t119 >> 8) & 255); $__hbM[$t118 + 2] = chr(($t119 >> 16) & 255); $__hbM[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l1 + 20; $t121 = $l3; if ($t120 + 4 > $__hbN) __oob($t120);
$__hbM[$t120] = chr($t121 & 255); $__hbM[$t120 + 1] = chr(($t121 >> 8) & 255); $__hbM[$t120 + 2] = chr(($t121 >> 16) & 255); $__hbM[$t120 + 3] = chr(($t121 >> 24) & 255);
} while (false);
$t122 = f2695($l1, 92, 113, 123);
$t123 = $t122;
if ($t123) { break 3; }
f2731(($l2 + 28) & 0xFFFFFFFF, $l1);
$t124 = $l2 + 28; if ($t124 + 4 > $__hbN) __oob($t124);
$l5 = unpack('V', $__hbM, $t124)[1];
$t125 = $l2 + 40; if ($t125 + 1 > $__hbN) __oob($t125);
$l6 = ord($__hbM[$t125]);
$t126 = ($l6 !== 254);
if ($t126) { break 4; }
$t127 = $l0; $t128 = 254; if ($t127 + 1 > $__hbN) __oob($t127);
$__hbM[$t127] = chr($t128 & 255);
$t129 = $l0 + 4; $t130 = $l5; if ($t129 + 4 > $__hbN) __oob($t129);
$__hbM[$t129] = chr($t130 & 255); $__hbM[$t129 + 1] = chr(($t130 >> 8) & 255); $__hbM[$t129 + 2] = chr(($t130 >> 16) & 255); $__hbM[$t129 + 3] = chr(($t130 >> 24) & 255);
break 13;
} while (false);
$t131 = $l2 + 124; $t132 = 14; if ($t131 + 4 > $__hbN) __oob($t131);
$__hbM[$t131] = chr($t132 & 255); $__hbM[$t131 + 1] = chr(($t132 >> 8) & 255); $__hbM[$t131 + 2] = chr(($t132 >> 16) & 255); $__hbM[$t131 + 3] = chr(($t132 >> 24) & 255);
$t133 = $l2 + 120; $t134 = 1106860; if ($t133 + 4 > $__hbN) __oob($t133);
$__hbM[$t133] = chr($t134 & 255); $__hbM[$t133 + 1] = chr(($t134 >> 8) & 255); $__hbM[$t133 + 2] = chr(($t134 >> 16) & 255); $__hbM[$t133 + 3] = chr(($t134 >> 24) & 255);
f2689(($l2 + 140) & 0xFFFFFFFF, 1049832, ($l2 + 120) & 0xFFFFFFFF);
$l5 = 254;
$t135 = f2632(($l2 + 140) & 0xFFFFFFFF);
$t136 = f2628($t135, $l8, $l9);
$t137 = f2633($t136, 1108579, 74);
$l3 = $t137;
} while (false);
$t138 = ($l5 !== 254);
if ($t138) { break 10; }
break 9;
} while (false);
$t139 = $l2 + 112; $t140 = 0; if ($t139 + 4 > $__hbN) __oob($t139);
$__hbM[$t139] = chr($t140 & 255); $__hbM[$t139 + 1] = chr(($t140 >> 8) & 255); $__hbM[$t139 + 2] = chr(($t140 >> 16) & 255); $__hbM[$t139 + 3] = chr(($t140 >> 24) & 255);
$t141 = $l2 + 104; $t142 = 4; if ($t141 + 8 > $__hbN) __oob($t141);
__st64($__hbM, $t141, $t142);
$t143 = $l1 + 52; if ($t143 + 4 > $__hbN) __oob($t143);
$t144 = $l2 + 116; $t145 = unpack('V', $__hbM, $t143)[1]; if ($t144 + 4 > $__hbN) __oob($t144);
$__hbM[$t144] = chr($t145 & 255); $__hbM[$t144 + 1] = chr(($t145 >> 8) & 255); $__hbM[$t144 + 2] = chr(($t145 >> 16) & 255); $__hbM[$t144 + 3] = chr(($t145 >> 24) & 255);
$l7 = ($l2 + 41) & 0xFFFFFFFF;
$l11 = ((($l2 + 104) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l10 = 0;
while (true) {
$t146 = $l1 + 24; if ($t146 + 4 > $__hbN) __oob($t146);
$l12 = unpack('V', $__hbM, $t146)[1];
$t147 = $l2 + 148; $t148 = 0; if ($t147 + 4 > $__hbN) __oob($t147);
$__hbM[$t147] = chr($t148 & 255); $__hbM[$t147 + 1] = chr(($t148 >> 8) & 255); $__hbM[$t147 + 2] = chr(($t148 >> 16) & 255); $__hbM[$t147 + 3] = chr(($t148 >> 24) & 255);
$t149 = $l2 + 140; $t150 = 4; if ($t149 + 8 > $__hbN) __oob($t149);
__st64($__hbM, $t149, $t150);
$t151 = $l1 + 52; if ($t151 + 4 > $__hbN) __oob($t151);
$t152 = $l2 + 152; $t153 = unpack('V', $__hbM, $t151)[1]; if ($t152 + 4 > $__hbN) __oob($t152);
$__hbM[$t152] = chr($t153 & 255); $__hbM[$t152 + 1] = chr(($t153 >> 8) & 255); $__hbM[$t152 + 2] = chr(($t153 >> 16) & 255); $__hbM[$t152 + 3] = chr(($t153 >> 24) & 255);
$l9 = 4;
$l3 = 0;
while (true) {
f2731(($l2 + 28) & 0xFFFFFFFF, $l1);
$t154 = $l2 + 28; if ($t154 + 4 > $__hbN) __oob($t154);
$l8 = unpack('V', $__hbM, $t154)[1];
$t155 = $l2 + 40; if ($t155 + 1 > $__hbN) __oob($t155);
$l6 = ord($__hbM[$t155]);
$t156 = ($l6 === 254);
if ($t156) { break 4; }
$t157 = $l7; if ($t157 + 2 > $__hbN) __oob($t157);
$t158 = $l2 + 156; $t159 = (ord($__hbM[$t157]) | (ord($__hbM[$t157 + 1]) << 8)); if ($t158 + 2 > $__hbN) __oob($t158);
$__hbM[$t158] = chr($t159 & 255); $__hbM[$t158 + 1] = chr(($t159 >> 8) & 255);
$t160 = $l7 + 2; if ($t160 + 1 > $__hbN) __oob($t160);
$t161 = $l2 + 158; $t162 = ord($__hbM[$t160]); if ($t161 + 1 > $__hbN) __oob($t161);
$__hbM[$t161] = chr($t162 & 255);
do {
$t163 = ($l6 === 255);
if ($t163) { break 1; }
$t164 = $l2 + 32; if ($t164 + 8 > $__hbN) __oob($t164);
$l14 = unpack('P', $__hbM, $t164)[1];
$t165 = $l2 + 158; if ($t165 + 1 > $__hbN) __oob($t165);
$t166 = $l2 + 30; $t167 = ord($__hbM[$t165]); if ($t166 + 1 > $__hbN) __oob($t166);
$__hbM[$t166] = chr($t167 & 255);
$t168 = $l2 + 156; if ($t168 + 2 > $__hbN) __oob($t168);
$t169 = $l2 + 28; $t170 = (ord($__hbM[$t168]) | (ord($__hbM[$t168 + 1]) << 8)); if ($t169 + 2 > $__hbN) __oob($t169);
$__hbM[$t169] = chr($t170 & 255); $__hbM[$t169 + 1] = chr(($t170 >> 8) & 255);
do {
$t171 = $l2 + 148; if ($t171 + 4 > $__hbN) __oob($t171);
$t172 = ($l3 !== (unpack('V', $__hbM, $t171)[1]));
if ($t172) { break 1; }
$t173 = f642(($l2 + 140) & 0xFFFFFFFF, $l3, 1);
$t174 = (($t173 & 255) !== 2);
if ($t174) { break 9; }
$t175 = $l2 + 140; if ($t175 + 4 > $__hbN) __oob($t175);
$l9 = unpack('V', $__hbM, $t175)[1];
$t176 = $l2 + 144; if ($t176 + 4 > $__hbN) __oob($t176);
$l3 = unpack('V', $__hbM, $t176)[1];
} while (false);
$l5 = ($l9 + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t177 = $l5 + 12; $t178 = $l6; if ($t177 + 1 > $__hbN) __oob($t177);
$__hbM[$t177] = chr($t178 & 255);
$t179 = $l5 + 4; $t180 = $l14; if ($t179 + 8 > $__hbN) __oob($t179);
__st64($__hbM, $t179, $t180);
$t181 = $l5; $t182 = $l8; if ($t181 + 4 > $__hbN) __oob($t181);
$__hbM[$t181] = chr($t182 & 255); $__hbM[$t181 + 1] = chr(($t182 >> 8) & 255); $__hbM[$t181 + 2] = chr(($t182 >> 16) & 255); $__hbM[$t181 + 3] = chr(($t182 >> 24) & 255);
$t183 = $l2 + 28; if ($t183 + 2 > $__hbN) __oob($t183);
$t184 = $l5 + 13; $t185 = (ord($__hbM[$t183]) | (ord($__hbM[$t183 + 1]) << 8)); if ($t184 + 2 > $__hbN) __oob($t184);
$__hbM[$t184] = chr($t185 & 255); $__hbM[$t184 + 1] = chr(($t185 >> 8) & 255);
$t186 = $l2 + 30; if ($t186 + 1 > $__hbN) __oob($t186);
$t187 = $l5 + 15; $t188 = ord($__hbM[$t186]); if ($t187 + 1 > $__hbN) __oob($t187);
$__hbM[$t187] = chr($t188 & 255);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t189 = $l2 + 144; $t190 = $l3; if ($t189 + 4 > $__hbN) __oob($t189);
$__hbM[$t189] = chr($t190 & 255); $__hbM[$t189 + 1] = chr(($t190 >> 8) & 255); $__hbM[$t189 + 2] = chr(($t190 >> 16) & 255); $__hbM[$t189 + 3] = chr(($t190 >> 24) & 255);
continue 2;
} while (false);
break;
}
$t191 = $l2 + 140; if ($t191 + 8 > $__hbN) __oob($t191);
$t192 = $l2 + 120; $t193 = unpack('P', $__hbM, $t191)[1]; if ($t192 + 8 > $__hbN) __oob($t192);
__st64($__hbM, $t192, $t193);
$t194 = $l2 + 148; if ($t194 + 8 > $__hbN) __oob($t194);
$t195 = $l2 + 128; $t196 = unpack('P', $__hbM, $t194)[1]; if ($t195 + 8 > $__hbN) __oob($t195);
__st64($__hbM, $t195, $t196);
$t197 = $l1 + 24; if ($t197 + 4 > $__hbN) __oob($t197);
$l8 = unpack('V', $__hbM, $t197)[1];
$t198 = $l1 + 56; if ($t198 + 4 > $__hbN) __oob($t198);
$l6 = unpack('V', $__hbM, $t198)[1];
do {
$t199 = $l2 + 108; if ($t199 + 4 > $__hbN) __oob($t199);
$l5 = unpack('V', $__hbM, $t199)[1];
$t200 = $l2 + 112; if ($t200 + 4 > $__hbN) __oob($t200);
$t201 = ($l5 !== (unpack('V', $__hbM, $t200)[1]));
if ($t201) { break 1; }
$t202 = f720(($l2 + 104) & 0xFFFFFFFF, $l5, 1);
$t203 = (($t202 & 255) !== 2);
if ($t203) { break 8; }
$t204 = $l2 + 108; if ($t204 + 4 > $__hbN) __oob($t204);
$l5 = unpack('V', $__hbM, $t204)[1];
} while (false);
$l9 = (int)(($l3 !== 1));
$l10 = ($l9) ? 1 : $l10;
$t205 = $l2 + 104; if ($t205 + 4 > $__hbN) __oob($t205);
$l13 = unpack('V', $__hbM, $t205)[1];
$l3 = ($l13 + (__mul32($l5, 28))) & 0xFFFFFFFF;
$t206 = $l3 + 4; $t207 = ($l6 + $l8) & 0xFFFFFFFF; if ($t206 + 4 > $__hbN) __oob($t206);
$__hbM[$t206] = chr($t207 & 255); $__hbM[$t206 + 1] = chr(($t207 >> 8) & 255); $__hbM[$t206 + 2] = chr(($t207 >> 16) & 255); $__hbM[$t206 + 3] = chr(($t207 >> 24) & 255);
$t208 = $l3; $t209 = ($l6 + $l12) & 0xFFFFFFFF; if ($t208 + 4 > $__hbN) __oob($t208);
$__hbM[$t208] = chr($t209 & 255); $__hbM[$t208 + 1] = chr(($t209 >> 8) & 255); $__hbM[$t208 + 2] = chr(($t209 >> 16) & 255); $__hbM[$t208 + 3] = chr(($t209 >> 24) & 255);
$t210 = $l2 + 120; if ($t210 + 8 > $__hbN) __oob($t210);
$t211 = $l3 + 8; $t212 = unpack('P', $__hbM, $t210)[1]; if ($t211 + 8 > $__hbN) __oob($t211);
__st64($__hbM, $t211, $t212);
$t213 = $l2 + 128; if ($t213 + 8 > $__hbN) __oob($t213);
$t214 = $l3 + 16; $t215 = unpack('P', $__hbM, $t213)[1]; if ($t214 + 8 > $__hbN) __oob($t214);
__st64($__hbM, $t214, $t215);
$t216 = $l3 + 24; $t217 = $l9; if ($t216 + 1 > $__hbN) __oob($t216);
$__hbM[$t216] = chr($t217 & 255);
$l3 = ($l5 + 1) & 0xFFFFFFFF;
$t218 = $l2 + 108; $t219 = $l3; if ($t218 + 4 > $__hbN) __oob($t218);
$__hbM[$t218] = chr($t219 & 255); $__hbM[$t218 + 1] = chr(($t219 >> 8) & 255); $__hbM[$t218 + 2] = chr(($t219 >> 16) & 255); $__hbM[$t218 + 3] = chr(($t219 >> 24) & 255);
$t220 = f2674($l1, 124);
$t221 = $t220;
if ($t221) { continue 1; }
break;
}
$t222 = $l11 + 8; if ($t222 + 4 > $__hbN) __oob($t222);
$t223 = $l2 + 16; $t224 = unpack('V', $__hbM, $t222)[1]; if ($t223 + 4 > $__hbN) __oob($t223);
$__hbM[$t223] = chr($t224 & 255); $__hbM[$t223 + 1] = chr(($t224 >> 8) & 255); $__hbM[$t223 + 2] = chr(($t224 >> 16) & 255); $__hbM[$t223 + 3] = chr(($t224 >> 24) & 255);
$t225 = $l11; if ($t225 + 8 > $__hbN) __oob($t225);
$t226 = $l2 + 8; $t227 = unpack('P', $__hbM, $t225)[1]; if ($t226 + 8 > $__hbN) __oob($t226);
__st64($__hbM, $t226, $t227);
$t228 = f2674($l1, 125);
$l5 = $t228;
$t229 = $l1 + 56; if ($t229 + 4 > $__hbN) __oob($t229);
$l6 = unpack('V', $__hbM, $t229)[1];
$t230 = $l1 + 24; if ($t230 + 4 > $__hbN) __oob($t230);
$l7 = ($l6 + (unpack('V', $__hbM, $t230)[1])) & 0xFFFFFFFF;
$l6 = ($l6 + $l4) & 0xFFFFFFFF;
$t231 = $l5;
if ($t231) { break 3; }
$t232 = f2698($l6, $l7, 1106617, 24);
$l3 = $t232;
$t233 = $l0; $t234 = 254; if ($t233 + 1 > $__hbN) __oob($t233);
$__hbM[$t233] = chr($t234 & 255);
$t235 = $l0 + 4; $t236 = $l3; if ($t235 + 4 > $__hbN) __oob($t235);
$__hbM[$t235] = chr($t236 & 255); $__hbM[$t235 + 1] = chr(($t236 >> 8) & 255); $__hbM[$t235 + 2] = chr(($t236 >> 16) & 255); $__hbM[$t235 + 3] = chr(($t236 >> 24) & 255);
break 10;
} while (false);
$t237 = $l2 + 41; if ($t237 + 2 > $__hbN) __oob($t237);
$t238 = $l2 + 24; $t239 = (ord($__hbM[$t237]) | (ord($__hbM[$t237 + 1]) << 8)); if ($t238 + 2 > $__hbN) __oob($t238);
$__hbM[$t238] = chr($t239 & 255); $__hbM[$t238 + 1] = chr(($t239 >> 8) & 255);
$t240 = $l2 + 43; if ($t240 + 1 > $__hbN) __oob($t240);
$t241 = $l2 + 26; $t242 = ord($__hbM[$t240]); if ($t241 + 1 > $__hbN) __oob($t241);
$__hbM[$t241] = chr($t242 & 255);
do {
$t243 = ($l6 === 255);
if ($t243) { break 1; }
$t244 = $l2 + 32; if ($t244 + 8 > $__hbN) __oob($t244);
$l14 = unpack('P', $__hbM, $t244)[1];
do {
do {
$t245 = $l1 + 52; if ($t245 + 4 > $__hbN) __oob($t245);
$l7 = unpack('V', $__hbM, $t245)[1];
$t246 = $l7 + 8; if ($t246 + 4 > $__hbN) __oob($t246);
$l1 = unpack('V', $__hbM, $t246)[1];
$t247 = $l1 + 16; if ($t247 + 4 > $__hbN) __oob($t247);
$l3 = unpack('V', $__hbM, $t247)[1];
$t248 = ($l3 < 16);
if ($t248) { break 1; }
$l3 = (($l3 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t249 = $l1; if ($t249 + 4 > $__hbN) __oob($t249);
$t250 = ($l3 < (unpack('V', $__hbM, $t249)[1]));
if ($t250) { break 1; }
$t251 = $l1 + 16; $t252 = $l3; if ($t251 + 4 > $__hbN) __oob($t251);
$__hbM[$t251] = chr($t252 & 255); $__hbM[$t251 + 1] = chr(($t252 >> 8) & 255); $__hbM[$t251 + 2] = chr(($t252 >> 16) & 255); $__hbM[$t251 + 3] = chr(($t252 >> 24) & 255);
break 2;
} while (false);
$t253 = f2853($l7, 4, 16);
$l3 = $t253;
$t254 = ($l3 === 0);
if ($t254) { break 5; }
} while (false);
$t255 = $l3 + 12; $t256 = $l6; if ($t255 + 1 > $__hbN) __oob($t255);
$__hbM[$t255] = chr($t256 & 255);
$t257 = $l3 + 4; $t258 = $l14; if ($t257 + 8 > $__hbN) __oob($t257);
__st64($__hbM, $t257, $t258);
$t259 = $l3; $t260 = $l5; if ($t259 + 4 > $__hbN) __oob($t259);
$__hbM[$t259] = chr($t260 & 255); $__hbM[$t259 + 1] = chr(($t260 >> 8) & 255); $__hbM[$t259 + 2] = chr(($t260 >> 16) & 255); $__hbM[$t259 + 3] = chr(($t260 >> 24) & 255);
$t261 = $l2 + 24; if ($t261 + 2 > $__hbN) __oob($t261);
$t262 = $l3 + 13; $t263 = (ord($__hbM[$t261]) | (ord($__hbM[$t261 + 1]) << 8)); if ($t262 + 2 > $__hbN) __oob($t262);
$__hbM[$t262] = chr($t263 & 255); $__hbM[$t262 + 1] = chr(($t263 >> 8) & 255);
$t264 = $l2 + 26; if ($t264 + 1 > $__hbN) __oob($t264);
$t265 = $l3 + 15; $t266 = ord($__hbM[$t264]); if ($t265 + 1 > $__hbN) __oob($t265);
$__hbM[$t265] = chr($t266 & 255);
$t267 = $l0 + 4; $t268 = $l3; if ($t267 + 4 > $__hbN) __oob($t267);
$__hbM[$t267] = chr($t268 & 255); $__hbM[$t267 + 1] = chr(($t268 >> 8) & 255); $__hbM[$t267 + 2] = chr(($t268 >> 16) & 255); $__hbM[$t267 + 3] = chr(($t268 >> 24) & 255);
$t269 = $l0; $t270 = 3; if ($t269 + 1 > $__hbN) __oob($t269);
$__hbM[$t269] = chr($t270 & 255);
break 10;
} while (false);
$t271 = $l0 + 4; $t272 = 0; if ($t271 + 4 > $__hbN) __oob($t271);
$__hbM[$t271] = chr($t272 & 255); $__hbM[$t271 + 1] = chr(($t272 >> 8) & 255); $__hbM[$t271 + 2] = chr(($t272 >> 16) & 255); $__hbM[$t271 + 3] = chr(($t272 >> 24) & 255);
$t273 = $l0; $t274 = 255; if ($t273 + 1 > $__hbN) __oob($t273);
$__hbM[$t273] = chr($t274 & 255);
break 9;
} while (false);
$t275 = $l0; $t276 = 254; if ($t275 + 1 > $__hbN) __oob($t275);
$__hbM[$t275] = chr($t276 & 255);
$t277 = $l0 + 4; $t278 = $l8; if ($t277 + 4 > $__hbN) __oob($t277);
$__hbM[$t277] = chr($t278 & 255); $__hbM[$t277 + 1] = chr(($t278 >> 8) & 255); $__hbM[$t277 + 2] = chr(($t278 >> 16) & 255); $__hbM[$t277 + 3] = chr(($t278 >> 24) & 255);
break 8;
} while (false);
do {
do {
$t279 = $l1 + 52; if ($t279 + 4 > $__hbN) __oob($t279);
$l8 = unpack('V', $__hbM, $t279)[1];
$t280 = $l8 + 8; if ($t280 + 4 > $__hbN) __oob($t280);
$l1 = unpack('V', $__hbM, $t280)[1];
$t281 = $l1 + 16; if ($t281 + 4 > $__hbN) __oob($t281);
$l5 = unpack('V', $__hbM, $t281)[1];
$t282 = ($l5 < 28);
if ($t282) { break 1; }
$l5 = (($l5 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t283 = $l1; if ($t283 + 4 > $__hbN) __oob($t283);
$t284 = ($l5 < (unpack('V', $__hbM, $t283)[1]));
if ($t284) { break 1; }
$t285 = $l1 + 16; $t286 = $l5; if ($t285 + 4 > $__hbN) __oob($t285);
$__hbM[$t285] = chr($t286 & 255); $__hbM[$t285 + 1] = chr(($t286 >> 8) & 255); $__hbM[$t285 + 2] = chr(($t286 >> 16) & 255); $__hbM[$t285 + 3] = chr(($t286 >> 24) & 255);
break 2;
} while (false);
$t287 = f2853($l8, 4, 28);
$l5 = $t287;
$t288 = ($l5 === 0);
if ($t288) { break 2; }
} while (false);
$t289 = $l5 + 8; $t290 = $l13; if ($t289 + 4 > $__hbN) __oob($t289);
$__hbM[$t289] = chr($t290 & 255); $__hbM[$t289 + 1] = chr(($t290 >> 8) & 255); $__hbM[$t289 + 2] = chr(($t290 >> 16) & 255); $__hbM[$t289 + 3] = chr(($t290 >> 24) & 255);
$t291 = $l5 + 4; $t292 = $l7; if ($t291 + 4 > $__hbN) __oob($t291);
$__hbM[$t291] = chr($t292 & 255); $__hbM[$t291 + 1] = chr(($t292 >> 8) & 255); $__hbM[$t291 + 2] = chr(($t292 >> 16) & 255); $__hbM[$t291 + 3] = chr(($t292 >> 24) & 255);
$t293 = $l5; $t294 = $l6; if ($t293 + 4 > $__hbN) __oob($t293);
$__hbM[$t293] = chr($t294 & 255); $__hbM[$t293 + 1] = chr(($t294 >> 8) & 255); $__hbM[$t293 + 2] = chr(($t294 >> 16) & 255); $__hbM[$t293 + 3] = chr(($t294 >> 24) & 255);
$t295 = $l2 + 8; if ($t295 + 8 > $__hbN) __oob($t295);
$t296 = $l5 + 12; $t297 = unpack('P', $__hbM, $t295)[1]; if ($t296 + 8 > $__hbN) __oob($t296);
__st64($__hbM, $t296, $t297);
$t298 = $l2 + 16; if ($t298 + 4 > $__hbN) __oob($t298);
$t299 = $l5 + 20; $t300 = unpack('V', $__hbM, $t298)[1]; if ($t299 + 4 > $__hbN) __oob($t299);
$__hbM[$t299] = chr($t300 & 255); $__hbM[$t299 + 1] = chr(($t300 >> 8) & 255); $__hbM[$t299 + 2] = chr(($t300 >> 16) & 255); $__hbM[$t299 + 3] = chr(($t300 >> 24) & 255);
$t301 = $l5 + 24; $t302 = ($l3) ? $l10 : 1; if ($t301 + 1 > $__hbN) __oob($t301);
$__hbM[$t301] = chr($t302 & 255);
$t303 = $l0 + 4; $t304 = $l5; if ($t303 + 4 > $__hbN) __oob($t303);
$__hbM[$t303] = chr($t304 & 255); $__hbM[$t303 + 1] = chr(($t304 >> 8) & 255); $__hbM[$t303 + 2] = chr(($t304 >> 16) & 255); $__hbM[$t303 + 3] = chr(($t304 >> 24) & 255);
$t305 = $l0; $t306 = 5; if ($t305 + 1 > $__hbN) __oob($t305);
$__hbM[$t305] = chr($t306 & 255);
break 7;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = $l5;
} while (false);
$t307 = $l0; $t308 = 254; if ($t307 + 1 > $__hbN) __oob($t307);
$__hbM[$t307] = chr($t308 & 255);
$t309 = $l0 + 4; $t310 = $l3; if ($t309 + 4 > $__hbN) __oob($t309);
$__hbM[$t309] = chr($t310 & 255); $__hbM[$t309 + 1] = chr(($t310 >> 8) & 255); $__hbM[$t309 + 2] = chr(($t310 >> 16) & 255); $__hbM[$t309 + 3] = chr(($t310 >> 24) & 255);
break 2;
} while (false);
$t311 = $l0 + 4; $t312 = $l3; if ($t311 + 4 > $__hbN) __oob($t311);
$__hbM[$t311] = chr($t312 & 255); $__hbM[$t311 + 1] = chr(($t312 >> 8) & 255); $__hbM[$t311 + 2] = chr(($t312 >> 16) & 255); $__hbM[$t311 + 3] = chr(($t312 >> 24) & 255);
$t313 = $l0; $t314 = $l5; if ($t313 + 1 > $__hbN) __oob($t313);
$__hbM[$t313] = chr($t314 & 255);
} while (false);
$__hbG0 = ($l2 + 160) & 0xFFFFFFFF;
}

function f2729($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4 + 16; $t1 = $l3; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 12; $t3 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l4 + 44; $t5 = 14; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l4 + 36; $t7 = 14; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l4 + 32; $t9 = 1106860; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l4 + 40; $t11 = ($l4 + 12) & 0xFFFFFFFF; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
f2689(($l4 + 20) & 0xFFFFFFFF, 1049023, ($l4 + 32) & 0xFFFFFFFF);
$t12 = f2632(($l4 + 20) & 0xFFFFFFFF);
$t13 = f2628($t12, $l0, $l1);
$t14 = f2633($t13, 1108473, 43);
$l3 = $t14;
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
return $l3;
}

function f2730($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
do {
do {
do {
$t0 = $l0 & 255;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 2; } elseif ($t0 === 2) { break 3; } else { break 1; }
} while (false);
$t1 = $l1 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l0 = ((unpack('V', $__hbM, $t1)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t2 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ((unpack('V', $__hbM, $t2)[1]) + 4294967288) & 0xFFFFFFFF;
while (true) {
$l1 = (int)(($l0 !== 0));
$t3 = ($l0 === 0);
if ($t3) { break 4; }
$l0 = ($l0 + 4294967288) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$t4 = f2675($l2);
$t5 = ($t4 === 0);
if ($t5) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t6 = $l1 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$l0 = ((unpack('V', $__hbM, $t6)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t7 = $l1; if ($t7 + 4 > $__hbN) __oob($t7);
$l2 = ((unpack('V', $__hbM, $t7)[1]) + 4294967288) & 0xFFFFFFFF;
while (true) {
$l1 = (int)(($l0 === 0));
$t8 = ($l0 === 0);
if ($t8) { break 3; }
$l0 = ($l0 + 4294967288) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$t9 = f2675($l2);
$t10 = $t9;
if ($t10) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t11 = $l1 + 4; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = unpack('V', $__hbM, $t11)[1];
if ($t12) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t13 = $l1; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = f2675(unpack('V', $__hbM, $t13)[1]);
$l1 = $t14;
} while (false);
return $l1;
}

function f2731($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 24; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
f2686(($l2 + 16) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 20; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
f2715(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
do {
$t2 = $l2 + 16; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) !== 1);
if ($t3) { break 1; }
$t4 = $l2 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = (((unpack('V', $__hbM, $t4)[1]) & 1) === 0);
if ($t5) { break 1; }
do {
$t6 = (((($l4 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t6) { break 1; }
do {
$t7 = $l2 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$l5 = unpack('V', $__hbM, $t7)[1];
$t8 = (((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t8) { break 1; }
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
do {
do {
do {
do {
do {
$t9 = ($l4 + 4294967263) & 0xFFFFFFFF;
if ($t9 === 0) { break 3; } elseif ($t9 === 1) { break 22; } elseif ($t9 === 2) { break 4; } elseif ($t9 === 3) { break 5; } elseif ($t9 === 4) { break 6; } elseif ($t9 === 5) { break 2; } elseif ($t9 === 6) { break 22; } elseif ($t9 === 7) { break 23; } elseif ($t9 === 8) { break 23; } elseif ($t9 === 9) { break 7; } elseif ($t9 === 10) { break 8; } elseif ($t9 === 11) { break 9; } elseif ($t9 === 12) { break 23; } elseif ($t9 === 13) { break 10; } elseif ($t9 === 14) { break 23; } elseif ($t9 === 15) { break 22; } elseif ($t9 === 16) { break 22; } elseif ($t9 === 17) { break 22; } elseif ($t9 === 18) { break 22; } elseif ($t9 === 19) { break 22; } elseif ($t9 === 20) { break 22; } elseif ($t9 === 21) { break 22; } elseif ($t9 === 22) { break 22; } elseif ($t9 === 23) { break 22; } elseif ($t9 === 24) { break 22; } elseif ($t9 === 25) { break 11; } elseif ($t9 === 26) { break 12; } elseif ($t9 === 27) { break 13; } elseif ($t9 === 28) { break 14; } elseif ($t9 === 29) { break 15; } elseif ($t9 === 30) { break 16; } elseif ($t9 === 31) { break 17; } else { break 1; }
} while (false);
do {
$t10 = ($l4 + 4294967205) & 0xFFFFFFFF;
if ($t10 === 0) { break 23; } elseif ($t10 === 1) { break 23; } elseif ($t10 === 2) { break 23; } elseif ($t10 === 3) { break 18; } elseif ($t10 === 4) { break 22; } elseif ($t10 === 5) { break 20; } else { break 1; }
} while (false);
$t11 = ($l4 + 4294967173) & 0xFFFFFFFF;
if ($t11 === 0) { break 22; } elseif ($t11 === 1) { break 22; } elseif ($t11 === 2) { break 22; } elseif ($t11 === 3) { break 18; } else { break 21; }
} while (false);
$t12 = ($l5 === 38);
if ($t12) { break 21; }
break 20;
} while (false);
$t13 = ($l5 === 33);
if ($t13) { break 20; }
break 19;
} while (false);
$t14 = ($l5 === 35);
if ($t14) { break 19; }
break 18;
} while (false);
$t15 = ($l5 === 36);
if ($t15) { break 18; }
break 17;
} while (false);
$t16 = ($l5 === 37);
if ($t16) { break 17; }
break 16;
} while (false);
$t17 = ($l5 === 42);
if ($t17) { break 16; }
break 15;
} while (false);
$t18 = ($l5 === 43);
if ($t18) { break 15; }
break 14;
} while (false);
$t19 = ($l5 === 44);
if ($t19) { break 14; }
break 13;
} while (false);
$t20 = ($l5 === 46);
if ($t20) { break 13; }
break 12;
} while (false);
$t21 = ($l5 === 58);
if ($t21) { break 12; }
break 11;
} while (false);
$t22 = ($l5 === 59);
if ($t22) { break 11; }
break 10;
} while (false);
$t23 = ($l5 === 60);
if ($t23) { break 10; }
break 9;
} while (false);
$t24 = ($l5 === 61);
if ($t24) { break 9; }
break 8;
} while (false);
$t25 = ($l5 === 62);
if ($t25) { break 8; }
break 7;
} while (false);
$t26 = ($l5 === 63);
if ($t26) { break 7; }
break 6;
} while (false);
$t27 = ($l5 === 64);
if ($t27) { break 6; }
break 5;
} while (false);
$t28 = ($l5 === 94);
if ($t28) { break 5; }
break 4;
} while (false);
$t29 = ($l5 === 126);
if ($t29) { break 4; }
break 3;
} while (false);
$t30 = ($l5 === 96);
if ($t30) { break 3; }
break 2;
} while (false);
do {
$l5 = ($l4 + 4294967256) & 0xFFFFFFFF;
$t31 = ($l5 > 7);
if ($t31) { break 1; }
$t32 = ((1 << ($l5 & 31)) & 0xFFFFFFFF) & 163;
if ($t32) { break 3; }
} while (false);
$t33 = ((($l4 + 4294967205) & 0xFFFFFFFF) < 3);
if ($t33) { break 2; }
$t34 = ((($l4 + 4294967173) & 0xFFFFFFFF) < 3);
if ($t34) { break 2; }
} while (false);
$l5 = 8;
do {
$t35 = $l1 + 20; if ($t35 + 4 > $__hbN) __oob($t35);
$l6 = unpack('V', $__hbM, $t35)[1];
$t36 = $l1 + 8; if ($t36 + 4 > $__hbN) __oob($t36);
$t37 = ($l6 >= (unpack('V', $__hbM, $t36)[1]));
if ($t37) { break 1; }
$t38 = $l1 + 4; if ($t38 + 4 > $__hbN) __oob($t38);
$t39 = (((unpack('V', $__hbM, $t38)[1]) + (($l6 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 12; if ($t39 + 1 > $__hbN) __oob($t39);
$l5 = 67848 >> ((((ord($__hbM[$t39])) << (3 & 31)) & 0xFFFFFFFF) & 31);
} while (false);
f2687($l1);
$t40 = $l0 + 12; $t41 = $l5; if ($t40 + 1 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255);
$t42 = $l0 + 8; $t43 = $l4; if ($t42 + 4 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255); $__hbM[$t42 + 1] = chr(($t43 >> 8) & 255); $__hbM[$t42 + 2] = chr(($t43 >> 16) & 255); $__hbM[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l1 + 56; if ($t44 + 4 > $__hbN) __oob($t44);
$l4 = unpack('V', $__hbM, $t44)[1];
$t45 = $l1 + 24; if ($t45 + 4 > $__hbN) __oob($t45);
$t46 = $l0 + 4; $t47 = ($l4 + (unpack('V', $__hbM, $t45)[1])) & 0xFFFFFFFF; if ($t46 + 4 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255); $__hbM[$t46 + 1] = chr(($t47 >> 8) & 255); $__hbM[$t46 + 2] = chr(($t47 >> 16) & 255); $__hbM[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l0; $t49 = ($l4 + $l3) & 0xFFFFFFFF; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
break 2;
} while (false);
$t50 = $l1 + 20; if ($t50 + 4 > $__hbN) __oob($t50);
$l4 = unpack('V', $__hbM, $t50)[1];
do {
do {
$t51 = f2674($l1, 92);
$t52 = ($t51 === 0);
if ($t52) { break 1; }
f2702(($l2 + 28) & 0xFFFFFFFF, $l1, $l3);
$t53 = $l2 + 28; if ($t53 + 4 > $__hbN) __oob($t53);
$l5 = unpack('V', $__hbM, $t53)[1];
do {
$t54 = $l2 + 40; if ($t54 + 1 > $__hbN) __oob($t54);
$l6 = ord($__hbM[$t54]);
$t55 = ($l6 !== 254);
if ($t55) { break 1; }
$t56 = $l0 + 12; $t57 = 254; if ($t56 + 1 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255);
$t58 = $l0; $t59 = $l5; if ($t58 + 4 > $__hbN) __oob($t58);
$__hbM[$t58] = chr($t59 & 255); $__hbM[$t58 + 1] = chr(($t59 >> 8) & 255); $__hbM[$t58 + 2] = chr(($t59 >> 16) & 255); $__hbM[$t58 + 3] = chr(($t59 >> 24) & 255);
break 4;
} while (false);
$t60 = $l2 + 41; if ($t60 + 2 > $__hbN) __oob($t60);
$t61 = $l2 + 44; $t62 = (ord($__hbM[$t60]) | (ord($__hbM[$t60 + 1]) << 8)); if ($t61 + 2 > $__hbN) __oob($t61);
$__hbM[$t61] = chr($t62 & 255); $__hbM[$t61 + 1] = chr(($t62 >> 8) & 255);
$t63 = $l2 + 43; if ($t63 + 1 > $__hbN) __oob($t63);
$t64 = $l2 + 46; $t65 = ord($__hbM[$t63]); if ($t64 + 1 > $__hbN) __oob($t64);
$__hbM[$t64] = chr($t65 & 255);
do {
$t66 = ($l6 === 255);
if ($t66) { break 1; }
$t67 = $l2 + 32; if ($t67 + 8 > $__hbN) __oob($t67);
$l8 = unpack('P', $__hbM, $t67)[1];
$t68 = $l0 + 12; $t69 = $l6; if ($t68 + 1 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255);
$t70 = $l0 + 4; $t71 = $l8; if ($t70 + 8 > $__hbN) __oob($t70);
__st64($__hbM, $t70, $t71);
$t72 = $l0; $t73 = $l5; if ($t72 + 4 > $__hbN) __oob($t72);
$__hbM[$t72] = chr($t73 & 255); $__hbM[$t72 + 1] = chr(($t73 >> 8) & 255); $__hbM[$t72 + 2] = chr(($t73 >> 16) & 255); $__hbM[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l2 + 44; if ($t74 + 2 > $__hbN) __oob($t74);
$t75 = $l0 + 13; $t76 = (ord($__hbM[$t74]) | (ord($__hbM[$t74 + 1]) << 8)); if ($t75 + 2 > $__hbN) __oob($t75);
$__hbM[$t75] = chr($t76 & 255); $__hbM[$t75 + 1] = chr(($t76 >> 8) & 255);
$t77 = $l2 + 46; if ($t77 + 1 > $__hbN) __oob($t77);
$t78 = $l0 + 15; $t79 = ord($__hbM[$t77]); if ($t78 + 1 > $__hbN) __oob($t78);
$__hbM[$t78] = chr($t79 & 255);
break 4;
} while (false);
f2686($l2, $l1);
do {
$t80 = $l2; if ($t80 + 4 > $__hbN) __oob($t80);
$t81 = ((unpack('V', $__hbM, $t80)[1]) !== 1);
if ($t81) { break 1; }
do {
do {
$t82 = $l2 + 4; if ($t82 + 4 > $__hbN) __oob($t82);
$l5 = unpack('V', $__hbM, $t82)[1];
$l7 = ((((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232)) ? 4294967295 : $l5;
$l6 = ($l7 + 4294967263) & 0xFFFFFFFF;
$t83 = ($l6 > 31);
if ($t83) { break 1; }
$t84 = ((1 << ($l6 & 31)) & 0xFFFFFFFF) & 3187677237;
if ($t84) { break 2; }
} while (false);
$t85 = ($l7 === 126);
if ($t85) { break 1; }
$t86 = ($l7 !== 96);
if ($t86) { break 2; }
} while (false);
f2687($l1);
$t87 = $l0 + 12; $t88 = 2; if ($t87 + 1 > $__hbN) __oob($t87);
$__hbM[$t87] = chr($t88 & 255);
$t89 = $l0 + 8; $t90 = $l5; if ($t89 + 4 > $__hbN) __oob($t89);
$__hbM[$t89] = chr($t90 & 255); $__hbM[$t89 + 1] = chr(($t90 >> 8) & 255); $__hbM[$t89 + 2] = chr(($t90 >> 16) & 255); $__hbM[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l1 + 56; if ($t91 + 4 > $__hbN) __oob($t91);
$l4 = unpack('V', $__hbM, $t91)[1];
$t92 = $l1 + 24; if ($t92 + 4 > $__hbN) __oob($t92);
$t93 = $l0 + 4; $t94 = ($l4 + (unpack('V', $__hbM, $t92)[1])) & 0xFFFFFFFF; if ($t93 + 4 > $__hbN) __oob($t93);
$__hbM[$t93] = chr($t94 & 255); $__hbM[$t93 + 1] = chr(($t94 >> 8) & 255); $__hbM[$t93 + 2] = chr(($t94 >> 16) & 255); $__hbM[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l0; $t96 = ($l4 + $l3) & 0xFFFFFFFF; if ($t95 + 4 > $__hbN) __oob($t95);
$__hbM[$t95] = chr($t96 & 255); $__hbM[$t95 + 1] = chr(($t96 >> 8) & 255); $__hbM[$t95 + 2] = chr(($t96 >> 16) & 255); $__hbM[$t95 + 3] = chr(($t96 >> 24) & 255);
break 4;
} while (false);
$t97 = f2674($l1, 98);
$t98 = $t97;
if ($t98) { break 2; }
$t99 = $l1 + 24; $t100 = $l3; if ($t99 + 4 > $__hbN) __oob($t99);
$__hbM[$t99] = chr($t100 & 255); $__hbM[$t99 + 1] = chr(($t100 >> 8) & 255); $__hbM[$t99 + 2] = chr(($t100 >> 16) & 255); $__hbM[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l1 + 20; $t102 = $l4; if ($t101 + 4 > $__hbN) __oob($t101);
$__hbM[$t101] = chr($t102 & 255); $__hbM[$t101 + 1] = chr(($t102 >> 8) & 255); $__hbM[$t101 + 2] = chr(($t102 >> 16) & 255); $__hbM[$t101 + 3] = chr(($t102 >> 24) & 255);
} while (false);
$t103 = $l0 + 12; $t104 = 255; if ($t103 + 1 > $__hbN) __oob($t103);
$__hbM[$t103] = chr($t104 & 255);
break 2;
} while (false);
$t105 = $l0 + 12; $t106 = 7; if ($t105 + 1 > $__hbN) __oob($t105);
$__hbM[$t105] = chr($t106 & 255);
$t107 = $l0 + 8; $t108 = 8; if ($t107 + 4 > $__hbN) __oob($t107);
$__hbM[$t107] = chr($t108 & 255); $__hbM[$t107 + 1] = chr(($t108 >> 8) & 255); $__hbM[$t107 + 2] = chr(($t108 >> 16) & 255); $__hbM[$t107 + 3] = chr(($t108 >> 24) & 255);
$t109 = $l1 + 56; if ($t109 + 4 > $__hbN) __oob($t109);
$l4 = unpack('V', $__hbM, $t109)[1];
$t110 = $l1 + 24; if ($t110 + 4 > $__hbN) __oob($t110);
$t111 = $l0 + 4; $t112 = ($l4 + (unpack('V', $__hbM, $t110)[1])) & 0xFFFFFFFF; if ($t111 + 4 > $__hbN) __oob($t111);
$__hbM[$t111] = chr($t112 & 255); $__hbM[$t111 + 1] = chr(($t112 >> 8) & 255); $__hbM[$t111 + 2] = chr(($t112 >> 16) & 255); $__hbM[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l0; $t114 = ($l4 + $l3) & 0xFFFFFFFF; if ($t113 + 4 > $__hbN) __oob($t113);
$__hbM[$t113] = chr($t114 & 255); $__hbM[$t113 + 1] = chr(($t114 >> 8) & 255); $__hbM[$t113 + 2] = chr(($t114 >> 16) & 255); $__hbM[$t113 + 3] = chr(($t114 >> 24) & 255);
} while (false);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f2732($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4 + 16; $t1 = $l3; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 12; $t3 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = f2627(($l4 + 12) & 0xFFFFFFFF, 1107544);
$l3 = $t4;
$t5 = $l4 + 44; $t6 = 14; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 36; $t8 = 14; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 32; $t10 = 1106860; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 40; $t12 = ($l4 + 12) & 0xFFFFFFFF; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
f2689(($l4 + 20) & 0xFFFFFFFF, 1049893, ($l4 + 32) & 0xFFFFFFFF);
$t13 = f2632(($l4 + 20) & 0xFFFFFFFF);
$t14 = f2628($t13, $l0, $l1);
$t15 = f2633($t14, ($l3) ? 1107596 : 1107552, ($l3) ? 46 : 44);
$l3 = $t15;
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
return $l3;
}

function f2733($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l1 + 24; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 20; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
$l6 = 0;
$l7 = 1;
do {
while (true) {
$t2 = ($l2 === 0);
if ($t2) { break 2; }
f2686(($l3 + 8) & 0xFFFFFFFF, $l1);
$t3 = $l3 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l3 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
f2615($l3, unpack('V', $__hbM, $t3)[1], unpack('V', $__hbM, $t4)[1]);
do {
$t5 = $l3; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = (((unpack('V', $__hbM, $t5)[1]) & 1) === 0);
if ($t6) { break 1; }
$t7 = $l3 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
$l8 = unpack('V', $__hbM, $t7)[1];
f2687($l1);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l6 = ($l8 + (($l6 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t8 = $l1 + 24; $t9 = $l4; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l1 + 20; $t11 = $l5; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$l7 = 0;
} while (false);
$t12 = $l0 + 4; $t13 = $l6; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; $t15 = $l7; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f2734($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 20; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 24; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
while (true) {
f2686(($l2 + 8) & 0xFFFFFFFF, $l1);
$l5 = 0;
do {
do {
do {
$t2 = $l2 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = (unpack('V', $__hbM, $t2)[1]) & 1;
if ($t3) { break 1; }
break 2;
} while (false);
do {
$t4 = $l2 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$l6 = unpack('V', $__hbM, $t4)[1];
$t5 = (((($l6 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t5) { break 1; }
$t6 = ($l6 === 95);
if ($t6) { break 3; }
$t7 = (($l6 > 96)) ? ((int)(($l6 < 123))) : ((($l6 > 64)) ? ((int)(($l6 < 91))) : ((int)(((($l6 + 4294967248) & 0xFFFFFFFF) < 10))));
if ($t7) { break 3; }
} while (false);
$t8 = $l1 + 24; if ($t8 + 4 > $__hbN) __oob($t8);
$l7 = unpack('V', $__hbM, $t8)[1];
do {
$t9 = $l1 + 20; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = ($l3 !== (unpack('V', $__hbM, $t9)[1]));
if ($t10) { break 1; }
$t11 = ($l4 === $l7);
if ($t11) { break 2; }
} while (false);
f2688($l2, $l1, $l4, $l7);
$t12 = $l2 + 4; if ($t12 + 4 > $__hbN) __oob($t12);
$l6 = unpack('V', $__hbM, $t12)[1];
$t13 = $l2; if ($t13 + 4 > $__hbN) __oob($t13);
$l5 = unpack('V', $__hbM, $t13)[1];
} while (false);
$t14 = $l0 + 4; $t15 = $l6; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0; $t17 = $l5; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2687($l1);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f2735($l0, $l1, $l2, $l3) {
$l4 = 0;
$l4 = 1110184;
do {
$t0 = f586($l0, $l1, 1106713, 16);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = f586($l0, $l1, 1117688, 2);
$t3 = $t2;
if ($t3) { break 1; }
$l4 = 1115728;
$t4 = f586($l0, $l1, 1117690, 6);
$t5 = $t4;
if ($t5) { break 1; }
$t6 = f586($l0, $l1, 1117696, 2);
$t7 = $t6;
if ($t7) { break 1; }
do {
$t8 = f586($l0, $l1, 1117698, 17);
$t9 = $t8;
if ($t9) { break 1; }
$t10 = f586($l0, $l1, 1117715, 3);
$t11 = $t10;
if ($t11) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l4 = 1115752;
$t12 = f2622(1115728, $l2, $l3);
$t13 = ($t12 === 0);
if ($t13) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$t14 = f2622($l4, $l2, $l3);
return $t14;
}

function f2736($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4 + 16; $t1 = $l3; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 12; $t3 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l4 + 44; $t5 = 14; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l4 + 36; $t7 = 14; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l4 + 32; $t9 = 1106860; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l4 + 40; $t11 = ($l4 + 12) & 0xFFFFFFFF; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
f2689(($l4 + 20) & 0xFFFFFFFF, 1048584, ($l4 + 32) & 0xFFFFFFFF);
$t12 = f2632(($l4 + 20) & 0xFFFFFFFF);
$t13 = f2628($t12, $l0, $l1);
$t14 = f2633($t13, 1107642, 64);
$l3 = $t14;
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
return $l3;
}

function f2737($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$l3 = 0;
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l4 === 0);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = (((unpack('V', $__hbM, $t2)[1]) - (unpack('V', $__hbM, $t3)[1])) & 0xFFFFFFFF) >> (2 & 31);
$l3 = (($l3 < $l4)) ? $l3 : $l4;
} while (false);
f2536(($l2 + 8) & 0xFFFFFFFF, $l3, 4, 4);
$t4 = $l2 + 28; $t5 = 0; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l2 + 8; if ($t6 + 8 > $__hbN) __oob($t6);
$t7 = $l2 + 20; $t8 = unpack('P', $__hbM, $t6)[1]; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
f2656(($l2 + 20) & 0xFFFFFFFF, $l1);
$t9 = $l2 + 28; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l0 + 8; $t11 = unpack('V', $__hbM, $t9)[1]; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l2 + 20; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l0; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f2738($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2836(($l1 + 8) & 0xFFFFFFFF, $l0, unpack('V', $__hbM, $t0)[1], 1, 4, 28);
do {
$t1 = $l1 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l0 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l0 === 4294967295);
if ($t2) { break 1; }
$t3 = $l1 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
f2937($l0, unpack('V', $__hbM, $t3)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
}

function f2739($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l3 + 16; $t1 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 12; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$l4 = ($l0 + 16) & 0xFFFFFFFF;
$t4 = f2668($l4, ($l3 + 12) & 0xFFFFFFFF);
$l10 = $t4;
$t5 = $l3 + 20; $t6 = ($l3 + 12) & 0xFFFFFFFF; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
f2641($l0, 1, $l4);
$t7 = $l3 + 28; $t8 = $l0; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l3 + 24; $t10 = ($l3 + 20) & 0xFFFFFFFF; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
f2760($l3, $l0, $l10, ($l3 + 24) & 0xFFFFFFFF, 1105980);
do {
$t11 = $l3; if ($t11 + 4 > $__hbN) __oob($t11);
$l4 = unpack('V', $__hbM, $t11)[1];
$t12 = ($l4 !== 1);
if ($t12) { break 1; }
$t13 = $l0; if ($t13 + 4 > $__hbN) __oob($t13);
$l5 = unpack('V', $__hbM, $t13)[1];
$t14 = $l3 + 4; if ($t14 + 4 > $__hbN) __oob($t14);
$l6 = unpack('V', $__hbM, $t14)[1];
$l7 = ($l5 + $l6) & 0xFFFFFFFF;
$t15 = $l7; if ($t15 + 1 > $__hbN) __oob($t15);
$l8 = ord($__hbM[$t15]);
$l9 = ((__shru64($l10, 25)) & 0xFFFFFFFF);
$t16 = $l7; $t17 = $l9; if ($t16 + 1 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255);
$t18 = $l0 + 4; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = (((($l5 + ((unpack('V', $__hbM, $t18)[1]) & (($l6 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t20 = $l9; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
$t21 = $l0 + 12; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = $l0 + 12; $t23 = ((unpack('V', $__hbM, $t21)[1]) + 1) & 0xFFFFFFFF; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l0 + 8; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = $l0 + 8; $t26 = ((unpack('V', $__hbM, $t24)[1]) - ($l8 & 1)) & 0xFFFFFFFF; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$l0 = ($l5 - (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t27 = (($l0 + 4294967292) & 0xFFFFFFFF); $t28 = $l2; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = (($l0 + 4294967288) & 0xFFFFFFFF); $t30 = $l1; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
} while (false);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
return ($l4 ^ 4294967295) & 1;
}

function f2740($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l0 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l1 === 0);
if ($t2) { break 2; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
f1815($l0);
$l0 = ($l0 + 28) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}

function f2741($l0) {
f2828($l0, 4, 28);
}

function f2742($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
f2536(($l2 + 8) & 0xFFFFFFFF, (((unpack('V', $__hbM, $t0)[1]) - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF) >> (3 & 31), 4, 8);
$t2 = $l2 + 28; $t3 = 0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 8; if ($t4 + 8 > $__hbN) __oob($t4);
$t5 = $l2 + 20; $t6 = unpack('P', $__hbM, $t4)[1]; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
f2651(($l2 + 20) & 0xFFFFFFFF, $l1);
$t7 = $l2 + 28; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l0 + 8; $t9 = unpack('V', $__hbM, $t7)[1]; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 20; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l0; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f2743($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l6 = unpack('V', $__hbM, $t1)[1];
$t2 = $l1 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l7 = unpack('V', $__hbM, $t2)[1];
$t3 = $l4 + 12; $t4 = $l7; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$l6 = ($l6 + $l2) & 0xFFFFFFFF;
$l2 = ($l5 + $l2) & 0xFFFFFFFF;
$t5 = $l1 + 12; if ($t5 + 1 > $__hbN) __oob($t5);
$l1 = ord($__hbM[$t5]);
do {
do {
do {
$t6 = $l3;
if ($t6) { break 1; }
$t7 = f2645(1106764, ($l4 + 12) & 0xFFFFFFFF);
$t8 = ($t7 === 0);
if ($t8) { break 2; }
} while (false);
$t9 = $l4 + 28; $t10 = $l1; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
$t11 = $l4 + 24; $t12 = $l7; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 20; $t14 = $l6; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4 + 16; $t16 = $l2; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
f2757($l0, ($l4 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
$t17 = $l4 + 28; $t18 = $l1; if ($t17 + 1 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255);
$t19 = $l4 + 20; $t20 = $l6; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l4 + 16; $t22 = $l2; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l4 + 24; $t24 = (((($l7 + 4294901760) & 0xFFFFFFFF) >> (10 & 31)) + 55296) & 0xFFFFFFFF; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
f2757($l0, ($l4 + 16) & 0xFFFFFFFF);
$t25 = $l4 + 28; $t26 = $l1; if ($t25 + 1 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255);
$t27 = $l4 + 24; $t28 = ($l7 & 1023) | 56320; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l4 + 20; $t30 = $l6; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l4 + 16; $t32 = $l2; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
f2757($l0, ($l4 + 16) & 0xFFFFFFFF);
} while (false);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
}

function f2744($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l2 = 0;
do {
$t0 = $l0 + 20; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l3 >= (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = (((unpack('V', $__hbM, $t3)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ($l1 !== (unpack('V', $__hbM, $t4)[1]));
if ($t5) { break 1; }
f2747($l0);
$l2 = 1;
} while (false);
return $l2;
}

function f2745($l0, $l1) {
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f2667(($l2 + 4) & 0xFFFFFFFF, 1117964, 65);
$t0 = f2632(($l2 + 4) & 0xFFFFFFFF);
$t1 = f2628($t0, $l0, $l1);
$l1 = $t1;
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l1;
}

function f2746($l0) {
$l1 = 0;
$l1 = 0;
do {
do {
do {
$t0 = ($l0 + 4294967286) & 0xFFFFFFFF;
if ($t0 === 0) { break 2; } elseif ($t0 === 1) { break 3; } elseif ($t0 === 2) { break 3; } elseif ($t0 === 3) { break 2; } else { break 1; }
} while (false);
$t1 = ((($l0 + 4294959064) & 0xFFFFFFFF) >= 2);
if ($t1) { break 2; }
} while (false);
$l1 = 1;
} while (false);
return $l1;
}

