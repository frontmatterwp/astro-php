<?php
namespace AstroValidation;
function f1092($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
f283($l0, 22);
$t0 = f334($l0, 143);
$l5 = $t0;
f1232($l4, $l0, $l3, $l2, $l5);
$t1 = $l4 + 44; $t2 = 0; if ($t1 + 2 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255);
$t3 = $l4 + 28; $t4 = 0; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = f1233($l0, $l1, $l4, $l2, $l5, $l3, 0, ($l4 + 28) & 0xFFFFFFFF);
$l0 = $t5;
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
return $l0;
}

function f1093($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f337($l1);
$t0 = $l1 + 553; if ($t0 + 1 > $__hbN) __oob($t0);
$l3 = ord($__hbM[$t0]);
$t1 = $l1 + 553; $t2 = $l3 | 1; if ($t1 + 1 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255);
f316(($l2 + 8) & 0xFFFFFFFF, $l1);
$t3 = $l2 + 8; if ($t3 + 1 > $__hbN) __oob($t3);
$l4 = ord($__hbM[$t3]);
$t4 = $l2 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$l5 = unpack('V', $__hbM, $t4)[1];
$t5 = $l1 + 553; $t6 = $l3; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
f283($l1, 131);
$t7 = $l0 + 4; $t8 = $l5; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0; $t10 = $l4; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1094($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4 + 8; $t1 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 4; $t3 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l4 + 28; $t5 = 14; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l4 + 24; $t7 = ($l4 + 4) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
f743(($l4 + 12) & 0xFFFFFFFF, 1061264, ($l4 + 24) & 0xFFFFFFFF);
$t8 = f2632(($l4 + 12) & 0xFFFFFFFF);
$t9 = f2628($t8, $l2, $l3);
$l1 = $t9;
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
return $l1;
}

function f1095($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
f1027(($l4 + 4) & 0xFFFFFFFF, $l0);
$t0 = $l4 + 12; if ($t0 + 1 > $__hbN) __oob($t0);
$l5 = ord($__hbM[$t0]);
$t1 = $l4 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l6 = unpack('V', $__hbM, $t1)[1];
$t2 = $l4 + 4; if ($t2 + 1 > $__hbN) __oob($t2);
$l7 = ord($__hbM[$t2]);
$t3 = f1031($l0, 0, 0, 2);
$l8 = $t3;
do {
do {
do {
$t4 = $l2 & 255;
if ($t4 === 0) { break 3; } elseif ($t4 === 1) { break 1; } elseif ($t4 === 2) { break 2; } else { break 3; }
} while (false);
f992($l0, $l8);
break 2;
} while (false);
f994($l0, $l8);
} while (false);
f483($l0, $l3, 0, 1);
$t5 = $l0 + 544; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 548; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = f818(unpack('V', $__hbM, $t5)[1], $l1, unpack('V', $__hbM, $t6)[1], $l2, $l7, $l6, 19, $l8, 0, 0, $l5 & 1);
$l0 = $t7;
$__hbG0 = ($l4 + 16) & 0xFFFFFFFF;
return $l0;
}

function f1096($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l1 = ($__hbG0 - 112) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
f914(($l1 + 12) & 0xFFFFFFFF, $l0, 0, 0);
do {
do {
do {
do {
do {
$t1 = f1018($l0, 41);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = f1018($l0, 44);
$t4 = $t3;
if ($t4) { break 2; }
$t5 = f334($l0, 143);
$l3 = $t5;
$t6 = $l0 + 296; if ($t6 + 1 > $__hbN) __oob($t6);
$t7 = $l0 + 553; if ($t7 + 1 > $__hbN) __oob($t7);
$l4 = ord($__hbM[$t7]);
$t8 = f916(ord($__hbM[$t6]), ($l4 & 2) >> (1 & 31), ($l4 & 4) >> (2 & 31));
$l5 = $t8;
f1027(($l1 + 80) & 0xFFFFFFFF, $l0);
$t9 = $l1 + 88; if ($t9 + 1 > $__hbN) __oob($t9);
$l6 = ord($__hbM[$t9]);
$t10 = $l1 + 84; if ($t10 + 4 > $__hbN) __oob($t10);
$l4 = unpack('V', $__hbM, $t10)[1];
$t11 = $l1 + 80; if ($t11 + 1 > $__hbN) __oob($t11);
$l7 = ord($__hbM[$t11]);
do {
do {
$t12 = $l3;
if ($t12) { break 1; }
$t13 = $l0 + 296; if ($t13 + 1 > $__hbN) __oob($t13);
$t14 = ((ord($__hbM[$t13])) + 4294967189) & 0xFFFFFFFF;
if ($t14 === 0) { break 1; } elseif ($t14 === 1) { break 2; } elseif ($t14 === 2) { break 2; } elseif ($t14 === 3) { break 1; } else { break 2; }
} while (false);
f483($l0, ($l1 + 12) & 0xFFFFFFFF, 256, 1);
$t15 = $l1 + 28; if ($t15 + 2 > $__hbN) __oob($t15);
$t16 = f1031($l0, (((ord($__hbM[$t15]) | (ord($__hbM[$t15 + 1]) << 8))) & 256) >> (8 & 31), $l3, 2);
$l3 = $t16;
$t17 = $l0 + 544; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l0 + 548; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = f818(unpack('V', $__hbM, $t17)[1], $l2, unpack('V', $__hbM, $t18)[1], 0, $l7, $l4, 19, $l3, 1, 0, $l6 & 1);
$l0 = $t19;
break 6;
} while (false);
f483($l0, ($l1 + 12) & 0xFFFFFFFF, 0, 1);
do {
do {
$t20 = ($l5 === 0);
if ($t20) { break 1; }
$t21 = $l0 + 296; if ($t21 + 1 > $__hbN) __oob($t21);
$t22 = ((ord($__hbM[$t21])) !== 99);
if ($t22) { break 2; }
} while (false);
$t23 = f1097($l0, $l2, $l7, $l4, $l6 & 1);
$l0 = $t23;
break 6;
} while (false);
$t24 = (($l7 & 255) !== 64);
if ($t24) { break 3; }
$t25 = $l4 + 8; if ($t25 + 8 > $__hbN) __oob($t25);
$t26 = $l1 + 32; $t27 = unpack('P', $__hbM, $t25)[1]; if ($t26 + 8 > $__hbN) __oob($t26);
__st64($__hbM, $t26, $t27);
$t28 = $l4 + 16; if ($t28 + 4 > $__hbN) __oob($t28);
$t29 = $l1 + 40; $t30 = unpack('V', $__hbM, $t28)[1]; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l4; if ($t31 + 4 > $__hbN) __oob($t31);
$l3 = unpack('V', $__hbM, $t31)[1];
$t32 = $l4 + 4; if ($t32 + 4 > $__hbN) __oob($t32);
$l7 = unpack('V', $__hbM, $t32)[1];
$t33 = $l1 + 100; $t34 = 4294967295; if ($t33 + 8 > $__hbN) __oob($t33);
__st64($__hbM, $t33, $t34);
$t35 = $l1 + 84; $t36 = $l7; if ($t35 + 4 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255); $__hbM[$t35 + 1] = chr(($t36 >> 8) & 255); $__hbM[$t35 + 2] = chr(($t36 >> 16) & 255); $__hbM[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l1 + 80; $t38 = $l3; if ($t37 + 4 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255); $__hbM[$t37 + 1] = chr(($t38 >> 8) & 255); $__hbM[$t37 + 2] = chr(($t38 >> 16) & 255); $__hbM[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l4 + 16; if ($t39 + 4 > $__hbN) __oob($t39);
$t40 = $l1 + 96; $t41 = unpack('V', $__hbM, $t39)[1]; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l4 + 8; if ($t42 + 8 > $__hbN) __oob($t42);
$t43 = $l1 + 88; $t44 = unpack('P', $__hbM, $t42)[1]; if ($t43 + 8 > $__hbN) __oob($t43);
__st64($__hbM, $t43, $t44);
$t45 = f426($l0, ($l1 + 80) & 0xFFFFFFFF);
$l5 = $t45;
$t46 = f334($l0, 103);
$t47 = ($t46 === 0);
if ($t47) { break 4; }
f316($l1, $l0);
$t48 = $l1; if ($t48 + 1 > $__hbN) __oob($t48);
$l8 = ord($__hbM[$t48]);
$t49 = $l1 + 4; if ($t49 + 4 > $__hbN) __oob($t49);
$l9 = unpack('V', $__hbM, $t49)[1];
$t50 = $l1 + 84; $t51 = $l7; if ($t50 + 4 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255); $__hbM[$t50 + 1] = chr(($t51 >> 8) & 255); $__hbM[$t50 + 2] = chr(($t51 >> 16) & 255); $__hbM[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l1 + 80; $t53 = $l3; if ($t52 + 4 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255); $__hbM[$t52 + 1] = chr(($t53 >> 8) & 255); $__hbM[$t52 + 2] = chr(($t53 >> 16) & 255); $__hbM[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l1 + 32; if ($t54 + 8 > $__hbN) __oob($t54);
$t55 = $l1 + 88; $t56 = unpack('P', $__hbM, $t54)[1]; if ($t55 + 8 > $__hbN) __oob($t55);
__st64($__hbM, $t55, $t56);
$t57 = $l1 + 40; if ($t57 + 4 > $__hbN) __oob($t57);
$t58 = $l1 + 96; $t59 = unpack('V', $__hbM, $t57)[1]; if ($t58 + 4 > $__hbN) __oob($t58);
$__hbM[$t58] = chr($t59 & 255); $__hbM[$t58 + 1] = chr(($t59 >> 8) & 255); $__hbM[$t58 + 2] = chr(($t59 >> 16) & 255); $__hbM[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l1 + 100; $t61 = 4294967295; if ($t60 + 8 > $__hbN) __oob($t60);
__st64($__hbM, $t60, $t61);
$t62 = f426($l0, ($l1 + 80) & 0xFFFFFFFF);
$l3 = $t62;
$t63 = $l1 + 76; $t64 = 0; if ($t63 + 1 > $__hbN) __oob($t63);
$__hbM[$t63] = chr($t64 & 255);
$t65 = $l1 + 72; $t66 = 4294967295; if ($t65 + 4 > $__hbN) __oob($t65);
$__hbM[$t65] = chr($t66 & 255); $__hbM[$t65 + 1] = chr(($t66 >> 8) & 255); $__hbM[$t65 + 2] = chr(($t66 >> 16) & 255); $__hbM[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l1 + 68; $t68 = $l9; if ($t67 + 4 > $__hbN) __oob($t67);
$__hbM[$t67] = chr($t68 & 255); $__hbM[$t67 + 1] = chr(($t68 >> 8) & 255); $__hbM[$t67 + 2] = chr(($t68 >> 16) & 255); $__hbM[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l1 + 64; $t70 = $l8; if ($t69 + 1 > $__hbN) __oob($t69);
$__hbM[$t69] = chr($t70 & 255);
$t71 = $l1 + 60; $t72 = $l3; if ($t71 + 4 > $__hbN) __oob($t71);
$__hbM[$t71] = chr($t72 & 255); $__hbM[$t71 + 1] = chr(($t72 >> 8) & 255); $__hbM[$t71 + 2] = chr(($t72 >> 16) & 255); $__hbM[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l1 + 56; $t74 = 0; if ($t73 + 1 > $__hbN) __oob($t73);
$__hbM[$t73] = chr($t74 & 255);
$t75 = $l1 + 48; $t76 = $l2; if ($t75 + 4 > $__hbN) __oob($t75);
$__hbM[$t75] = chr($t76 & 255); $__hbM[$t75 + 1] = chr(($t76 >> 8) & 255); $__hbM[$t75 + 2] = chr(($t76 >> 16) & 255); $__hbM[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l0 + 548; if ($t77 + 4 > $__hbN) __oob($t77);
$t78 = $l1 + 52; $t79 = unpack('V', $__hbM, $t77)[1]; if ($t78 + 4 > $__hbN) __oob($t78);
$__hbM[$t78] = chr($t79 & 255); $__hbM[$t78 + 1] = chr(($t79 >> 8) & 255); $__hbM[$t78 + 2] = chr(($t79 >> 16) & 255); $__hbM[$t78 + 3] = chr(($t79 >> 24) & 255);
f1098(($l1 + 80) & 0xFFFFFFFF, ($l0 + 252) & 0xFFFFFFFF, $l2, ($l1 + 48) & 0xFFFFFFFF);
break 4;
} while (false);
$t80 = f1095($l0, $l2, 1, ($l1 + 12) & 0xFFFFFFFF);
$l0 = $t80;
break 4;
} while (false);
$t81 = f1095($l0, $l2, 2, ($l1 + 12) & 0xFFFFFFFF);
$l0 = $t81;
break 3;
} while (false);
$t82 = f244($l0);
$l0 = $t82;
break 2;
} while (false);
$t83 = $l0 + 544; if ($t83 + 4 > $__hbN) __oob($t83);
$t84 = $l0 + 548; if ($t84 + 4 > $__hbN) __oob($t84);
$t85 = f818(unpack('V', $__hbM, $t83)[1], $l2, unpack('V', $__hbM, $t84)[1], 0, 64, $l4, 7, $l5, 0, 1, $l6 & 1);
$l0 = $t85;
} while (false);
$__hbG0 = ($l1 + 112) & 0xFFFFFFFF;
return $l0;
}

function f1097($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l5 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l5;
f283($l0, 99);
f316(($l5 + 8) & 0xFFFFFFFF, $l0);
$t0 = $l0 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 548; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l5 + 8; if ($t2 + 1 > $__hbN) __oob($t2);
$t3 = $l5 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = f818(unpack('V', $__hbM, $t0)[1], $l1, unpack('V', $__hbM, $t1)[1], 0, $l2, $l3, ord($__hbM[$t2]), unpack('V', $__hbM, $t3)[1], 0, 0, $l4);
$l0 = $t4;
$__hbG0 = ($l5 + 16) & 0xFFFFFFFF;
return $l0;
}

function f1098($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4 + 16; $t1 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$l5 = ($l1 + 16) & 0xFFFFFFFF;
$t2 = f2621($l5, ($l4 + 16) & 0xFFFFFFFF);
$l10 = $t2;
$t3 = $l4 + 20; $t4 = ($l4 + 16) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
f467($l1, 1, $l5);
$t5 = $l4 + 28; $t6 = $l1; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 24; $t8 = ($l4 + 20) & 0xFFFFFFFF; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
f1325(($l4 + 8) & 0xFFFFFFFF, $l1, $l10, ($l4 + 24) & 0xFFFFFFFF, 1067568);
$t9 = $l1; if ($t9 + 4 > $__hbN) __oob($t9);
$l5 = unpack('V', $__hbM, $t9)[1];
$t10 = $l4 + 12; if ($t10 + 4 > $__hbN) __oob($t10);
$l6 = unpack('V', $__hbM, $t10)[1];
do {
do {
$t11 = $l4 + 8; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ((unpack('V', $__hbM, $t11)[1]) !== 1);
if ($t12) { break 1; }
$l7 = ($l5 + $l6) & 0xFFFFFFFF;
$t13 = $l7; if ($t13 + 1 > $__hbN) __oob($t13);
$l8 = ord($__hbM[$t13]);
$l9 = (($l10 & 0xFFFFFFFF)) >> (25 & 31);
$t14 = $l7; $t15 = $l9; if ($t14 + 1 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255);
$t16 = $l1 + 4; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = (((($l5 + ((unpack('V', $__hbM, $t16)[1]) & (($l6 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t18 = $l9; if ($t17 + 1 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255);
$t19 = $l0 + 28; $t20 = 255; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
$t21 = $l1 + 12; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = $l1 + 12; $t23 = ((unpack('V', $__hbM, $t21)[1]) + 1) & 0xFFFFFFFF; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l1 + 8; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = $l1 + 8; $t26 = ((unpack('V', $__hbM, $t24)[1]) - ($l8 & 1)) & 0xFFFFFFFF; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$l1 = ($l5 + (__mul32(((0 - $l6) & 0xFFFFFFFF), 36))) & 0xFFFFFFFF;
$t27 = (($l1 + 4294967260) & 0xFFFFFFFF); $t28 = $l2; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$l1 = ($l1 + 4294967264) & 0xFFFFFFFF;
$t29 = $l3; if ($t29 + 8 > $__hbN) __oob($t29);
$t30 = $l1; $t31 = unpack('P', $__hbM, $t29)[1]; if ($t30 + 8 > $__hbN) __oob($t30);
__st64($__hbM, $t30, $t31);
$t32 = $l3 + 8; if ($t32 + 8 > $__hbN) __oob($t32);
$t33 = $l1 + 8; $t34 = unpack('P', $__hbM, $t32)[1]; if ($t33 + 8 > $__hbN) __oob($t33);
__st64($__hbM, $t33, $t34);
$t35 = $l3 + 16; if ($t35 + 8 > $__hbN) __oob($t35);
$t36 = $l1 + 16; $t37 = unpack('P', $__hbM, $t35)[1]; if ($t36 + 8 > $__hbN) __oob($t36);
__st64($__hbM, $t36, $t37);
$t38 = $l3 + 24; if ($t38 + 8 > $__hbN) __oob($t38);
$t39 = $l1 + 24; $t40 = unpack('P', $__hbM, $t38)[1]; if ($t39 + 8 > $__hbN) __oob($t39);
__st64($__hbM, $t39, $t40);
break 2;
} while (false);
$l1 = ((($l5 + (__mul32(((0 - $l6) & 0xFFFFFFFF), 36))) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF;
$t41 = $l1 + 24; if ($t41 + 8 > $__hbN) __oob($t41);
$t42 = $l0 + 24; $t43 = unpack('P', $__hbM, $t41)[1]; if ($t42 + 8 > $__hbN) __oob($t42);
__st64($__hbM, $t42, $t43);
$t44 = $l1 + 16; if ($t44 + 8 > $__hbN) __oob($t44);
$t45 = $l0 + 16; $t46 = unpack('P', $__hbM, $t44)[1]; if ($t45 + 8 > $__hbN) __oob($t45);
__st64($__hbM, $t45, $t46);
$t47 = $l1 + 8; if ($t47 + 8 > $__hbN) __oob($t47);
$t48 = $l0 + 8; $t49 = unpack('P', $__hbM, $t47)[1]; if ($t48 + 8 > $__hbN) __oob($t48);
__st64($__hbM, $t48, $t49);
$t50 = $l1; if ($t50 + 8 > $__hbN) __oob($t50);
$t51 = $l0; $t52 = unpack('P', $__hbM, $t50)[1]; if ($t51 + 8 > $__hbN) __oob($t51);
__st64($__hbM, $t51, $t52);
$t53 = $l3; if ($t53 + 8 > $__hbN) __oob($t53);
$t54 = $l1; $t55 = unpack('P', $__hbM, $t53)[1]; if ($t54 + 8 > $__hbN) __oob($t54);
__st64($__hbM, $t54, $t55);
$t56 = $l3 + 8; if ($t56 + 8 > $__hbN) __oob($t56);
$t57 = $l1 + 8; $t58 = unpack('P', $__hbM, $t56)[1]; if ($t57 + 8 > $__hbN) __oob($t57);
__st64($__hbM, $t57, $t58);
$t59 = $l3 + 16; if ($t59 + 8 > $__hbN) __oob($t59);
$t60 = $l1 + 16; $t61 = unpack('P', $__hbM, $t59)[1]; if ($t60 + 8 > $__hbN) __oob($t60);
__st64($__hbM, $t60, $t61);
$t62 = $l3 + 24; if ($t62 + 8 > $__hbN) __oob($t62);
$t63 = $l1 + 24; $t64 = unpack('P', $__hbM, $t62)[1]; if ($t63 + 8 > $__hbN) __oob($t63);
__st64($__hbM, $t63, $t64);
} while (false);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
}

function f1099($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l5 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l5;
do {
do {
do {
$t0 = f334($l1, 103);
$t1 = $t0;
if ($t1) { break 1; }
$l1 = $l4;
break 2;
} while (false);
f316(($l5 + 8) & 0xFFFFFFFF, $l1);
$t2 = $l1 + 548; if ($t2 + 4 > $__hbN) __oob($t2);
$l6 = unpack('V', $__hbM, $t2)[1];
$t3 = $l5 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$l7 = unpack('V', $__hbM, $t3)[1];
$t4 = $l5 + 8; if ($t4 + 1 > $__hbN) __oob($t4);
$l8 = ord($__hbM[$t4]);
do {
do {
$t5 = $l1 + 544; if ($t5 + 4 > $__hbN) __oob($t5);
$l9 = unpack('V', $__hbM, $t5)[1];
$t6 = $l9 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$l10 = unpack('V', $__hbM, $t6)[1];
$t7 = $l10 + 16; if ($t7 + 4 > $__hbN) __oob($t7);
$l1 = unpack('V', $__hbM, $t7)[1];
$t8 = ($l1 < 28);
if ($t8) { break 1; }
$l1 = (($l1 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t9 = $l10; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = ($l1 < (unpack('V', $__hbM, $t9)[1]));
if ($t10) { break 1; }
$t11 = $l10 + 16; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
break 2;
} while (false);
$t13 = f2853($l9, 4, 28);
$l1 = $t13;
$t14 = ($l1 === 0);
if ($t14) { break 3; }
} while (false);
$t15 = $l1 + 24; $t16 = 4294967295; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l1 + 20; $t18 = $l7; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l1 + 16; $t20 = $l8; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
$t21 = $l1 + 12; $t22 = $l4; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l1 + 8; $t24 = $l3; if ($t23 + 1 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255);
$t25 = $l1 + 4; $t26 = $l6; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l1; $t28 = $l2; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$l3 = 3;
} while (false);
$t29 = $l0 + 4; $t30 = $l1; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l0; $t32 = $l3; if ($t31 + 1 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255);
$__hbG0 = ($l5 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1100($l0, $l1) {
$t0 = f447(1080783, 35);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1080818, 52);
return $t2;
}

function f1101($l0, $l1) {
$t0 = f509(1077862, 4, 1077866, 43);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1102($l0, $l1) {
$t0 = f447(1081837, 42);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1103($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
f961(($l2 + 8) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$t2 = $l2 + 8; if ($t2 + 1 > $__hbN) __oob($t2);
$l5 = ord($__hbM[$t2]);
$t3 = $l1 + 553; if ($t3 + 1 > $__hbN) __oob($t3);
$l6 = ord($__hbM[$t3]);
$t4 = $l1 + 553; $t5 = $l6 | 1; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
f1099($l2, $l1, $l3, $l5, $l4);
$t6 = $l2; if ($t6 + 1 > $__hbN) __oob($t6);
$l3 = ord($__hbM[$t6]);
$t7 = $l2 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
$l4 = unpack('V', $__hbM, $t7)[1];
$t8 = $l1 + 553; $t9 = $l6; if ($t8 + 1 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255);
$t10 = $l0 + 4; $t11 = $l4; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0; $t13 = $l3; if ($t12 + 1 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1104($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
f891(($l2 + 4) & 0xFFFFFFFF, $l1);
do {
do {
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l3 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$t2 = $l4 + 16; if ($t2 + 4 > $__hbN) __oob($t2);
$l1 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l1 < 28);
if ($t3) { break 1; }
$l1 = (($l1 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t4 = $l4; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ($l1 < (unpack('V', $__hbM, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l4 + 16; $t7 = $l1; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
break 2;
} while (false);
$t8 = f2853($l3, 4, 28);
$l1 = $t8;
$t9 = $l1;
if ($t9) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l2 + 28; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l1 + 24; $t12 = unpack('V', $__hbM, $t10)[1]; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l2 + 20; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l1 + 16; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l2 + 12; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l1 + 8; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = $l2 + 4; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l1; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = $l0 + 4; $t23 = $l1; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l0; $t25 = 0; if ($t24 + 1 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f1105($l0, $l1) {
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
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l8 = unpack('P', $__hbM, $t0)[1];
f283($l1, 108);
$l3 = ($l8 & 0xFFFFFFFF);
f343(($l2 + 12) & 0xFFFFFFFF, $l1, 131, $l3, ((__shru64($l8, 32)) & 0xFFFFFFFF));
f283($l1, 131);
$t1 = $l1 + 548; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$t2 = $l1 + 544; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
do {
do {
$t3 = $l2 + 36; if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = ((ord($__hbM[$t3])) !== 255);
if ($t4) { break 1; }
$l6 = 0;
break 2;
} while (false);
$t5 = f425($l1, ($l2 + 28) & 0xFFFFFFFF);
$l6 = $t5;
} while (false);
do {
do {
$t6 = $l5 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$l7 = unpack('V', $__hbM, $t6)[1];
$t7 = $l7 + 16; if ($t7 + 4 > $__hbN) __oob($t7);
$l1 = unpack('V', $__hbM, $t7)[1];
$t8 = ($l1 < 32);
if ($t8) { break 1; }
$l1 = (($l1 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t9 = $l7; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = ($l1 < (unpack('V', $__hbM, $t9)[1]));
if ($t10) { break 1; }
$t11 = $l7 + 16; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
break 2;
} while (false);
$t13 = f2853($l5, 4, 32);
$l1 = $t13;
$t14 = $l1;
if ($t14) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t15 = $l1 + 4; $t16 = $l4; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l1; $t18 = $l3; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l2 + 12; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l1 + 8; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = $l2 + 20; if ($t22 + 8 > $__hbN) __oob($t22);
$t23 = $l1 + 16; $t24 = unpack('P', $__hbM, $t22)[1]; if ($t23 + 8 > $__hbN) __oob($t23);
__st64($__hbM, $t23, $t24);
$t25 = $l1 + 28; $t26 = 4294967295; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l1 + 24; $t28 = $l6; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0 + 4; $t30 = $l1; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l0; $t32 = 2; if ($t31 + 1 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f1106($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l8 = unpack('P', $__hbM, $t0)[1];
f283($l1, 109);
$l3 = ($l8 & 0xFFFFFFFF);
f336(($l2 + 44) & 0xFFFFFFFF, $l1, 132, $l3, ((__shru64($l8, 32)) & 0xFFFFFFFF));
$t1 = $l2 + 76; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l2 + 40; $t3 = unpack('V', $__hbM, $t1)[1]; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 68; if ($t4 + 8 > $__hbN) __oob($t4);
$l8 = unpack('P', $__hbM, $t4)[1];
$t5 = $l2 + 32; $t6 = $l8; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
$t7 = $l2 + 60; if ($t7 + 8 > $__hbN) __oob($t7);
$t8 = $l2 + 24; $t9 = unpack('P', $__hbM, $t7)[1]; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
do {
do {
do {
$t10 = (((((($l8 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF) & 255) < 254);
if ($t10) { break 1; }
f283($l1, 132);
$t11 = $l1 + 548; if ($t11 + 4 > $__hbN) __oob($t11);
$l4 = unpack('V', $__hbM, $t11)[1];
$t12 = $l1 + 544; if ($t12 + 4 > $__hbN) __oob($t12);
$l5 = unpack('V', $__hbM, $t12)[1];
do {
do {
$t13 = $l2 + 68; if ($t13 + 1 > $__hbN) __oob($t13);
$t14 = ((ord($__hbM[$t13])) !== 255);
if ($t14) { break 1; }
$l6 = 0;
break 2;
} while (false);
$t15 = f425($l1, ($l2 + 60) & 0xFFFFFFFF);
$l6 = $t15;
} while (false);
do {
do {
$t16 = $l5 + 8; if ($t16 + 4 > $__hbN) __oob($t16);
$l7 = unpack('V', $__hbM, $t16)[1];
$t17 = $l7 + 16; if ($t17 + 4 > $__hbN) __oob($t17);
$l1 = unpack('V', $__hbM, $t17)[1];
$t18 = ($l1 < 32);
if ($t18) { break 1; }
$l1 = (($l1 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t19 = $l7; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = ($l1 < (unpack('V', $__hbM, $t19)[1]));
if ($t20) { break 1; }
$t21 = $l7 + 16; $t22 = $l1; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
break 2;
} while (false);
$t23 = f2853($l5, 4, 32);
$l1 = $t23;
$t24 = ($l1 === 0);
if ($t24) { break 4; }
} while (false);
$t25 = $l1 + 4; $t26 = $l4; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l1; $t28 = $l3; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l2 + 44; if ($t29 + 8 > $__hbN) __oob($t29);
$t30 = $l1 + 8; $t31 = unpack('P', $__hbM, $t29)[1]; if ($t30 + 8 > $__hbN) __oob($t30);
__st64($__hbM, $t30, $t31);
$t32 = $l2 + 52; if ($t32 + 8 > $__hbN) __oob($t32);
$t33 = $l1 + 16; $t34 = unpack('P', $__hbM, $t32)[1]; if ($t33 + 8 > $__hbN) __oob($t33);
__st64($__hbM, $t33, $t34);
$t35 = $l1 + 28; $t36 = 4294967295; if ($t35 + 4 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255); $__hbM[$t35 + 1] = chr(($t36 >> 8) & 255); $__hbM[$t35 + 2] = chr(($t36 >> 16) & 255); $__hbM[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l1 + 24; $t38 = $l6; if ($t37 + 4 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255); $__hbM[$t37 + 1] = chr(($t38 >> 8) & 255); $__hbM[$t37 + 2] = chr(($t38 >> 16) & 255); $__hbM[$t37 + 3] = chr(($t38 >> 24) & 255);
$l7 = 1;
break 2;
} while (false);
f2577(($l2 + 16) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF);
$t39 = $l2 + 16; if ($t39 + 4 > $__hbN) __oob($t39);
$t40 = $l2 + 20; if ($t40 + 4 > $__hbN) __oob($t40);
$t41 = f1107(unpack('V', $__hbM, $t39)[1], unpack('V', $__hbM, $t40)[1]);
f275(($l2 + 8) & 0xFFFFFFFF, $l1, $t41);
$t42 = $l2 + 12; if ($t42 + 4 > $__hbN) __oob($t42);
$l1 = unpack('V', $__hbM, $t42)[1];
$t43 = $l2 + 8; if ($t43 + 1 > $__hbN) __oob($t43);
$l7 = ord($__hbM[$t43]);
} while (false);
$t44 = $l0; $t45 = $l7; if ($t44 + 1 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255);
$t46 = $l0 + 4; $t47 = $l1; if ($t46 + 4 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255); $__hbM[$t46 + 1] = chr(($t47 >> 8) & 255); $__hbM[$t46 + 2] = chr(($t47 >> 16) & 255); $__hbM[$t46 + 3] = chr(($t47 >> 24) & 255);
$__hbG0 = ($l2 + 80) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1107($l0, $l1) {
$t0 = f447(1078197, 20);
$t1 = f2633($t0, 1078217, 35);
$t2 = f2628($t1, $l0, $l1);
return $t2;
}

function f1108($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l7 = unpack('P', $__hbM, $t0)[1];
f337($l1);
$t1 = $l1 + 288; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
f961(($l2 + 8) & 0xFFFFFFFF, $l1);
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = unpack('V', $__hbM, $t2)[1];
$t3 = $l2 + 8; if ($t3 + 1 > $__hbN) __oob($t3);
$l5 = ord($__hbM[$t3]);
do {
$t4 = $l1 + 296; if ($t4 + 8 > $__hbN) __oob($t4);
$t5 = (((((unpack('P', $__hbM, $t4)[1]) & 0xFFFFFFFF)) & 255) !== 126);
if ($t5) { break 1; }
$t6 = $l1 + 552; if ($t6 + 1 > $__hbN) __oob($t6);
$t7 = (((ord($__hbM[$t6])) & 1) === 0);
if ($t7) { break 1; }
$t8 = $l1 + 288; if ($t8 + 8 > $__hbN) __oob($t8);
$l8 = unpack('P', $__hbM, $t8)[1];
f337($l1);
$t9 = f1100(($l8 & 0xFFFFFFFF), ((__shru64($l8, 32)) & 0xFFFFFFFF));
f306(($l1 + 320) & 0xFFFFFFFF, $t9);
} while (false);
$t10 = $l1 + 553; if ($t10 + 1 > $__hbN) __oob($t10);
$l6 = ord($__hbM[$t10]);
$t11 = $l1 + 553; $t12 = $l6 | 1; if ($t11 + 1 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255);
f1099($l2, $l1, $l3, $l5, $l4);
$t13 = $l2 + 4; if ($t13 + 4 > $__hbN) __oob($t13);
$l4 = unpack('V', $__hbM, $t13)[1];
$t14 = $l2; if ($t14 + 1 > $__hbN) __oob($t14);
$l3 = ord($__hbM[$t14]);
$t15 = $l1 + 553; $t16 = $l6; if ($t15 + 1 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255);
do {
$t17 = ($l3 !== 3);
if ($t17) { break 1; }
$t18 = $l4; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l4 + 4; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = f1102(unpack('V', $__hbM, $t18)[1], unpack('V', $__hbM, $t19)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t20);
} while (false);
$t21 = $l0 + 16; $t22 = 4294967295; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0 + 12; $t24 = $l4; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0 + 8; $t26 = $l3; if ($t25 + 1 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255);
$t27 = $l0; $t28 = $l7; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l1 + 548; if ($t29 + 4 > $__hbN) __oob($t29);
$t30 = $l0 + 4; $t31 = unpack('V', $__hbM, $t29)[1]; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1109($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f961(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 8; if ($t0 + 1 > $__hbN) __oob($t0);
$l3 = ord($__hbM[$t0]);
$t1 = $l2 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$t2 = f963($l1);
$t3 = $l0 + 8; $t4 = $t2; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; $t6 = $l4; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = $l3; if ($t7 + 1 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1110($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__hbM, $__hbN;
global $__hbG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l8 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l8;
f283($l1, 134);
$l9 = 255;
do {
$t0 = (($l5 & 255) !== 64);
if ($t0) { break 1; }
f2604(($l8 + 24) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF);
$t1 = $l8 + 28; if ($t1 + 4 > $__hbN) __oob($t1);
$l10 = __mul32((unpack('V', $__hbM, $t1)[1]), 36);
$t2 = $l8 + 24; if ($t2 + 4 > $__hbN) __oob($t2);
$l11 = unpack('V', $__hbM, $t2)[1];
while (true) {
$t3 = ($l10 === 0);
if ($t3) { break 2; }
f957($l1, $l11);
$l10 = ($l10 + 4294967260) & 0xFFFFFFFF;
$l11 = ($l11 + 36) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = 0;
$l13 = 0;
do {
$t4 = $l1 + 296; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = (((((ord($__hbM[$t4])) + 123) & 0xFFFFFFFF) & 255) < 2);
if ($t5) { break 1; }
$t6 = $l1 + 553; if ($t6 + 1 > $__hbN) __oob($t6);
$l10 = ord($__hbM[$t6]);
$t7 = $l1 + 553; $t8 = $l10 | 1; if ($t7 + 1 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255);
f830(($l8 + 16) & 0xFFFFFFFF, $l1);
$t9 = $l8 + 20; if ($t9 + 4 > $__hbN) __oob($t9);
$l13 = unpack('V', $__hbM, $t9)[1];
$t10 = $l8 + 16; if ($t10 + 1 > $__hbN) __oob($t10);
$l9 = ord($__hbM[$t10]);
$t11 = $l1 + 553; $t12 = $l10; if ($t11 + 1 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255);
} while (false);
f283($l1, 134);
$l14 = 255;
do {
$t13 = $l1 + 296; if ($t13 + 1 > $__hbN) __oob($t13);
$t14 = ((ord($__hbM[$t13])) === 133);
if ($t14) { break 1; }
$t15 = $l1 + 553; if ($t15 + 1 > $__hbN) __oob($t15);
$l10 = ord($__hbM[$t15]);
$t16 = $l1 + 553; $t17 = $l10 | 1; if ($t16 + 1 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255);
f830(($l8 + 8) & 0xFFFFFFFF, $l1);
$t18 = $l8 + 12; if ($t18 + 4 > $__hbN) __oob($t18);
$l12 = unpack('V', $__hbM, $t18)[1];
$t19 = $l8 + 8; if ($t19 + 1 > $__hbN) __oob($t19);
$l14 = ord($__hbM[$t19]);
$t20 = $l1 + 553; $t21 = $l10; if ($t20 + 1 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255);
} while (false);
f284($l1, 133, $l3, $l4);
do {
$t22 = ($l7 === 0);
if ($t22) { break 1; }
$t23 = $l1 + 548; if ($t23 + 4 > $__hbN) __oob($t23);
$t24 = f1111($l2, unpack('V', $__hbM, $t23)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t24);
} while (false);
f285($l8, $l1, 6);
$t25 = $l1 + 548; if ($t25 + 4 > $__hbN) __oob($t25);
$l7 = unpack('V', $__hbM, $t25)[1];
$t26 = $l8 + 4; if ($t26 + 4 > $__hbN) __oob($t26);
$l4 = unpack('V', $__hbM, $t26)[1];
$t27 = $l8; if ($t27 + 1 > $__hbN) __oob($t27);
$l3 = ord($__hbM[$t27]);
do {
do {
do {
$t28 = $l1 + 544; if ($t28 + 4 > $__hbN) __oob($t28);
$l1 = unpack('V', $__hbM, $t28)[1];
$t29 = $l1 + 8; if ($t29 + 4 > $__hbN) __oob($t29);
$l11 = unpack('V', $__hbM, $t29)[1];
$t30 = $l11 + 16; if ($t30 + 4 > $__hbN) __oob($t30);
$l10 = unpack('V', $__hbM, $t30)[1];
$t31 = ($l10 < 48);
if ($t31) { break 1; }
$l10 = (($l10 + 4294967248) & 0xFFFFFFFF) & 4294967292;
$t32 = $l11; if ($t32 + 4 > $__hbN) __oob($t32);
$t33 = ($l10 < (unpack('V', $__hbM, $t32)[1]));
if ($t33) { break 1; }
$t34 = $l11 + 16; $t35 = $l10; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
break 2;
} while (false);
$t36 = f2853($l1, 4, 48);
$l10 = $t36;
$t37 = ($l10 === 0);
if ($t37) { break 2; }
} while (false);
$t38 = $l10 + 40; $t39 = 4294967295; if ($t38 + 8 > $__hbN) __oob($t38);
__st64($__hbM, $t38, $t39);
$t40 = $l10 + 32; $t41 = $l3; if ($t40 + 1 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255);
$t42 = $l10 + 28; $t43 = $l12; if ($t42 + 4 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255); $__hbM[$t42 + 1] = chr(($t43 >> 8) & 255); $__hbM[$t42 + 2] = chr(($t43 >> 16) & 255); $__hbM[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l10 + 24; $t45 = $l14; if ($t44 + 1 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255);
$t46 = $l10 + 20; $t47 = $l13; if ($t46 + 4 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255); $__hbM[$t46 + 1] = chr(($t47 >> 8) & 255); $__hbM[$t46 + 2] = chr(($t47 >> 16) & 255); $__hbM[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l10 + 16; $t49 = $l9; if ($t48 + 1 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255);
$t50 = $l10 + 12; $t51 = $l6; if ($t50 + 4 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255); $__hbM[$t50 + 1] = chr(($t51 >> 8) & 255); $__hbM[$t50 + 2] = chr(($t51 >> 16) & 255); $__hbM[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l10 + 8; $t53 = $l5; if ($t52 + 1 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255);
$t54 = $l10 + 4; $t55 = $l7; if ($t54 + 4 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255); $__hbM[$t54 + 1] = chr(($t55 >> 8) & 255); $__hbM[$t54 + 2] = chr(($t55 >> 16) & 255); $__hbM[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l10; $t57 = $l2; if ($t56 + 4 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255); $__hbM[$t56 + 1] = chr(($t57 >> 8) & 255); $__hbM[$t56 + 2] = chr(($t57 >> 16) & 255); $__hbM[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l10 + 36; $t59 = $l4; if ($t58 + 4 > $__hbN) __oob($t58);
$__hbM[$t58] = chr($t59 & 255); $__hbM[$t58 + 1] = chr(($t59 >> 8) & 255); $__hbM[$t58 + 2] = chr(($t59 >> 16) & 255); $__hbM[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l0 + 4; $t61 = $l10; if ($t60 + 4 > $__hbN) __oob($t60);
$__hbM[$t60] = chr($t61 & 255); $__hbM[$t60 + 1] = chr(($t61 >> 8) & 255); $__hbM[$t60 + 2] = chr(($t61 >> 16) & 255); $__hbM[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l0; $t63 = 9; if ($t62 + 1 > $__hbN) __oob($t62);
$__hbM[$t62] = chr($t63 & 255);
$__hbG0 = ($l8 + 32) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1111($l0, $l1) {
$t0 = f447(1083534, 64);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1082955, 41);
return $t2;
}

function f1112($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$l3 = 0;
do {
$t0 = $l1 + 296; if ($t0 + 8 > $__hbN) __oob($t0);
$t1 = (((((unpack('P', $__hbM, $t0)[1]) & 0xFFFFFFFF)) & 255) !== 3);
if ($t1) { break 1; }
$t2 = $l1 + 288; if ($t2 + 8 > $__hbN) __oob($t2);
$l6 = unpack('P', $__hbM, $t2)[1];
f337($l1);
$t3 = $l1 + 304; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l1 + 308; if ($t4 + 4 > $__hbN) __oob($t4);
$l4 = ($l6 & 0xFFFFFFFF);
$t5 = $l1 + 548; if ($t5 + 4 > $__hbN) __oob($t5);
$l1 = unpack('V', $__hbM, $t5)[1];
f757(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t3)[1], unpack('V', $__hbM, $t4)[1], ($l4 + 2) & 0xFFFFFFFF, $l1, 1069432);
$t6 = $l2 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$l3 = unpack('V', $__hbM, $t6)[1];
$t7 = $l2 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$l5 = unpack('V', $__hbM, $t7)[1];
$t8 = $l0 + 16; $t9 = 4294967295; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0 + 12; $t11 = $l5; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 4; $t13 = $l1; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; $t15 = $l4; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
$t16 = $l0 + 8; $t17 = $l3; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1113($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__hbM, $__hbN;
global $__hbG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l8 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l8;
f337($l1);
f830(($l8 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l8 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l9 = unpack('V', $__hbM, $t0)[1];
$t1 = $l8 + 8; if ($t1 + 1 > $__hbN) __oob($t1);
$l10 = ord($__hbM[$t1]);
f284($l1, 133, $l3, $l4);
do {
$t2 = ($l5 === 0);
if ($t2) { break 1; }
$t3 = $l1 + 548; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = f1111($l2, unpack('V', $__hbM, $t3)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t4);
} while (false);
f285($l8, $l1, 6);
$t5 = $l1 + 548; if ($t5 + 4 > $__hbN) __oob($t5);
$l3 = unpack('V', $__hbM, $t5)[1];
$t6 = $l8 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$l5 = unpack('V', $__hbM, $t6)[1];
$t7 = $l8; if ($t7 + 1 > $__hbN) __oob($t7);
$l11 = ord($__hbM[$t7]);
do {
do {
do {
$t8 = $l1 + 544; if ($t8 + 4 > $__hbN) __oob($t8);
$l12 = unpack('V', $__hbM, $t8)[1];
$t9 = $l12 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$l4 = unpack('V', $__hbM, $t9)[1];
$t10 = $l4 + 16; if ($t10 + 4 > $__hbN) __oob($t10);
$l1 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l1 < 40);
if ($t11) { break 1; }
$l1 = (($l1 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t12 = $l4; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = ($l1 < (unpack('V', $__hbM, $t12)[1]));
if ($t13) { break 1; }
$t14 = $l4 + 16; $t15 = $l1; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
break 2;
} while (false);
$t16 = f2853($l12, 4, 40);
$l1 = $t16;
$t17 = ($l1 === 0);
if ($t17) { break 2; }
} while (false);
$t18 = $l1 + 32; $t19 = 4294967295; if ($t18 + 8 > $__hbN) __oob($t18);
__st64($__hbM, $t18, $t19);
$t20 = $l1 + 24; $t21 = $l11; if ($t20 + 1 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255);
$t22 = $l1 + 16; $t23 = $l10; if ($t22 + 1 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255);
$t24 = $l1 + 12; $t25 = $l7; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l1 + 8; $t27 = $l6; if ($t26 + 1 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255);
$t28 = $l1 + 4; $t29 = $l3; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1; $t31 = $l2; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l1 + 28; $t33 = $l5; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l1 + 20; $t35 = $l9; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l0 + 4; $t37 = $l1; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0; $t39 = 7; if ($t38 + 1 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255);
$__hbG0 = ($l8 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1114($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__hbM, $__hbN;
global $__hbG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l8 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l8;
f337($l1);
f316(($l8 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l8 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l9 = unpack('V', $__hbM, $t0)[1];
$t1 = $l8 + 8; if ($t1 + 1 > $__hbN) __oob($t1);
$l10 = ord($__hbM[$t1]);
f284($l1, 133, $l3, $l4);
f285($l8, $l1, 6);
$t2 = $l1 + 548; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$t3 = $l8 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l11 = unpack('V', $__hbM, $t3)[1];
$t4 = $l8; if ($t4 + 1 > $__hbN) __oob($t4);
$l12 = ord($__hbM[$t4]);
do {
do {
$t5 = $l1 + 544; if ($t5 + 4 > $__hbN) __oob($t5);
$l13 = unpack('V', $__hbM, $t5)[1];
$t6 = $l13 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$l4 = unpack('V', $__hbM, $t6)[1];
$t7 = $l4 + 16; if ($t7 + 4 > $__hbN) __oob($t7);
$l1 = unpack('V', $__hbM, $t7)[1];
$t8 = ($l1 < 44);
if ($t8) { break 1; }
$l1 = (($l1 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t9 = $l4; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = ($l1 < (unpack('V', $__hbM, $t9)[1]));
if ($t10) { break 1; }
$t11 = $l4 + 16; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
break 2;
} while (false);
$t13 = f2853($l13, 4, 44);
$l1 = $t13;
$t14 = $l1;
if ($t14) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t15 = $l1 + 40; $t16 = $l5; if ($t15 + 1 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255);
$t17 = $l1 + 32; $t18 = 4294967295; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = $l1 + 24; $t20 = $l12; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
$t21 = $l1 + 16; $t22 = $l10; if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
$t23 = $l1 + 12; $t24 = $l7; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1 + 8; $t26 = $l6; if ($t25 + 1 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255);
$t27 = $l1 + 4; $t28 = $l3; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l1; $t30 = $l2; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l1 + 28; $t32 = $l11; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l1 + 20; $t34 = $l9; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0 + 4; $t36 = $l1; if ($t35 + 4 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255); $__hbM[$t35 + 1] = chr(($t36 >> 8) & 255); $__hbM[$t35 + 2] = chr(($t36 >> 16) & 255); $__hbM[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l0; $t38 = 8; if ($t37 + 1 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255);
$__hbG0 = ($l8 + 16) & 0xFFFFFFFF;
}

function f1115($l0, $l1) {
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = f447(1074689, 22);
$l3 = $t0;
f393(($l2 + 8) & 0xFFFFFFFF, $l0, $l1, 1074711, 40);
$t1 = f437($l3, ($l2 + 8) & 0xFFFFFFFF);
$t2 = f2633($t1, 1074751, 87);
$l1 = $t2;
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l1;
}

function f1116($l0, $l1) {
$t0 = f447(1082996, 59);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1081324, 42);
return $t2;
}

function f1117($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__hbM, $__hbN;
global $__hbG0;
$l7 = 0;
$l8 = 0;
$l7 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l7;
do {
do {
do {
$t0 = $l1 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$l8 = ord($__hbM[$t0]);
$t1 = ($l8 === 25);
if ($t1) { break 1; }
$t2 = ($l8 === 43);
if ($t2) { break 2; }
f1110(($l7 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 64, $l5, $l6);
$l1 = 9;
$t3 = $l7 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$l6 = unpack('V', $__hbM, $t3)[1];
break 3;
} while (false);
f1113(($l7 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l6, 16, $l5);
$l1 = 7;
$t4 = $l7 + 20; if ($t4 + 4 > $__hbN) __oob($t4);
$l6 = unpack('V', $__hbM, $t4)[1];
break 2;
} while (false);
f1114(($l7 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l6, 16, $l5);
$l1 = 8;
$t5 = $l7 + 28; if ($t5 + 4 > $__hbN) __oob($t5);
$l6 = unpack('V', $__hbM, $t5)[1];
} while (false);
$t6 = $l0; $t7 = $l1; if ($t6 + 1 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255);
$t8 = $l0 + 4; $t9 = $l6; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$__hbG0 = ($l7 + 32) & 0xFFFFFFFF;
}

function f1118($l0) {
global $__hbM, $__hbN;
global $__hbG0;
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
$l1 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l11 = unpack('P', $__hbM, $t0)[1];
f337($l0);
$l2 = 255;
do {
$t1 = f334($l0, 110);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
f1109(($l1 + 28) & 0xFFFFFFFF, $l0);
f283($l0, 133);
$t3 = $l1 + 36; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = unpack('V', $__hbM, $t3)[1];
$t4 = $l1 + 32; if ($t4 + 4 > $__hbN) __oob($t4);
$l4 = unpack('V', $__hbM, $t4)[1];
$t5 = $l1 + 28; if ($t5 + 1 > $__hbN) __oob($t5);
$l2 = ord($__hbM[$t5]);
} while (false);
$t6 = f1029($l0);
$l5 = $t6;
do {
do {
$t7 = (($l2 & 255) !== 255);
if ($t7) { break 1; }
break 2;
} while (false);
$t8 = $l1 + 44; $t9 = $l4; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l1 + 40; $t11 = $l2; if ($t10 + 1 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255);
f2577(($l1 + 16) & 0xFFFFFFFF, ($l1 + 40) & 0xFFFFFFFF);
$t12 = $l1 + 16; if ($t12 + 4 > $__hbN) __oob($t12);
$l6 = unpack('V', $__hbM, $t12)[1];
f2577(($l1 + 8) & 0xFFFFFFFF, ($l1 + 40) & 0xFFFFFFFF);
do {
$t13 = $l3;
if ($t13) { break 1; }
$t14 = $l1 + 12; if ($t14 + 4 > $__hbN) __oob($t14);
$l7 = unpack('V', $__hbM, $t14)[1];
break 2;
} while (false);
$t15 = $l3 + 4; if ($t15 + 4 > $__hbN) __oob($t15);
$l7 = unpack('V', $__hbM, $t15)[1];
} while (false);
$t16 = $l0 + 548; if ($t16 + 4 > $__hbN) __oob($t16);
$l8 = unpack('V', $__hbM, $t16)[1];
do {
do {
$t17 = $l0 + 544; if ($t17 + 4 > $__hbN) __oob($t17);
$l9 = unpack('V', $__hbM, $t17)[1];
$t18 = $l9 + 8; if ($t18 + 4 > $__hbN) __oob($t18);
$l10 = unpack('V', $__hbM, $t18)[1];
$t19 = $l10 + 16; if ($t19 + 4 > $__hbN) __oob($t19);
$l0 = unpack('V', $__hbM, $t19)[1];
$t20 = ($l0 < 44);
if ($t20) { break 1; }
$l0 = (($l0 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t21 = $l10; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = ($l0 < (unpack('V', $__hbM, $t21)[1]));
if ($t22) { break 1; }
$t23 = $l10 + 16; $t24 = $l0; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
break 2;
} while (false);
$t25 = f2853($l9, 4, 44);
$l0 = $t25;
$t26 = $l0;
if ($t26) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t27 = $l0 + 36; $t28 = 4294967295; if ($t27 + 8 > $__hbN) __oob($t27);
__st64($__hbM, $t27, $t28);
$t29 = $l0 + 32; $t30 = $l5; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l0 + 28; $t32 = 4294967295; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l0 + 24; $t34 = $l3; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0 + 20; $t36 = $l4; if ($t35 + 4 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255); $__hbM[$t35 + 1] = chr(($t36 >> 8) & 255); $__hbM[$t35 + 2] = chr(($t36 >> 16) & 255); $__hbM[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l0 + 16; $t38 = $l2; if ($t37 + 1 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255);
$t39 = $l0 + 12; $t40 = $l7; if ($t39 + 4 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255); $__hbM[$t39 + 2] = chr(($t40 >> 16) & 255); $__hbM[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l0 + 8; $t42 = $l6; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l0 + 4; $t44 = $l8; if ($t43 + 4 > $__hbN) __oob($t43);
$__hbM[$t43] = chr($t44 & 255); $__hbM[$t43 + 1] = chr(($t44 >> 8) & 255); $__hbM[$t43 + 2] = chr(($t44 >> 16) & 255); $__hbM[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l0; $t46 = $l11; if ($t45 + 4 > $__hbN) __oob($t45);
$__hbM[$t45] = chr($t46 & 255); $__hbM[$t45 + 1] = chr(($t46 >> 8) & 255); $__hbM[$t45 + 2] = chr(($t46 >> 16) & 255); $__hbM[$t45 + 3] = chr(($t46 >> 24) & 255);
$__hbG0 = ($l1 + 48) & 0xFFFFFFFF;
return $l0;
}

function f1119($l0, $l1) {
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
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l12 = unpack('P', $__hbM, $t0)[1];
f337($l1);
f878(($l2 + 24) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 28; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = $l2 + 24; if ($t2 + 1 > $__hbN) __oob($t2);
$l4 = ord($__hbM[$t2]);
f285(($l2 + 16) & 0xFFFFFFFF, $l1, 1);
$t3 = $l2 + 20; if ($t3 + 4 > $__hbN) __oob($t3);
$l5 = unpack('V', $__hbM, $t3)[1];
$t4 = $l2 + 16; if ($t4 + 1 > $__hbN) __oob($t4);
$l6 = ord($__hbM[$t4]);
do {
do {
$t5 = f334($l1, 16);
$t6 = $t5;
if ($t6) { break 1; }
$l7 = 255;
break 2;
} while (false);
f285(($l2 + 8) & 0xFFFFFFFF, $l1, 1);
$t7 = $l2 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$l8 = unpack('V', $__hbM, $t7)[1];
$t8 = $l2 + 8; if ($t8 + 1 > $__hbN) __oob($t8);
$l7 = ord($__hbM[$t8]);
} while (false);
$t9 = $l1 + 548; if ($t9 + 4 > $__hbN) __oob($t9);
$l9 = unpack('V', $__hbM, $t9)[1];
do {
do {
$t10 = $l1 + 544; if ($t10 + 4 > $__hbN) __oob($t10);
$l10 = unpack('V', $__hbM, $t10)[1];
$t11 = $l10 + 8; if ($t11 + 4 > $__hbN) __oob($t11);
$l11 = unpack('V', $__hbM, $t11)[1];
$t12 = $l11 + 16; if ($t12 + 4 > $__hbN) __oob($t12);
$l1 = unpack('V', $__hbM, $t12)[1];
$t13 = ($l1 < 36);
if ($t13) { break 1; }
$l1 = (($l1 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t14 = $l11; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = ($l1 < (unpack('V', $__hbM, $t14)[1]));
if ($t15) { break 1; }
$t16 = $l11 + 16; $t17 = $l1; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
break 2;
} while (false);
$t18 = f2853($l10, 4, 36);
$l1 = $t18;
$t19 = $l1;
if ($t19) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t20 = $l1 + 32; $t21 = 4294967295; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l1 + 28; $t23 = $l8; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l1 + 24; $t25 = $l7; if ($t24 + 1 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255);
$t26 = $l1 + 16; $t27 = $l6; if ($t26 + 1 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255);
$t28 = $l1 + 8; $t29 = $l4; if ($t28 + 1 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255);
$t30 = $l1 + 4; $t31 = $l9; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l1; $t33 = $l12; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l1 + 20; $t35 = $l5; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l1 + 12; $t37 = $l3; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0 + 4; $t39 = $l1; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0; $t41 = 10; if ($t40 + 1 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

