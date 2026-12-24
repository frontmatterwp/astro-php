<?php
namespace AstroValidation;
function f1575($l0, $l1, $l2) {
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
$l3 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l3 + 8; $t2 = unpack('V', $__hbM, $t0)[1]; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1; if ($t3 + 8 > $__hbN) __oob($t3);
$l10 = unpack('P', $__hbM, $t3)[1];
$t4 = $l3; $t5 = $l10; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$t6 = $l2 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l3 + 24; $t8 = unpack('V', $__hbM, $t6)[1]; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2; if ($t9 + 8 > $__hbN) __oob($t9);
$t10 = $l3 + 16; $t11 = unpack('P', $__hbM, $t9)[1]; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
do {
do {
$t12 = ((($l10 & 0xFFFFFFFF)) === 4294967295);
if ($t12) { break 1; }
$t13 = $l3 + 8; if ($t13 + 4 > $__hbN) __oob($t13);
$l4 = unpack('V', $__hbM, $t13)[1];
$t14 = $l3 + 4; if ($t14 + 4 > $__hbN) __oob($t14);
$l5 = unpack('V', $__hbM, $t14)[1];
break 2;
} while (false);
$l4 = 1;
do {
$t15 = $l3 + 4; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = ((unpack('V', $__hbM, $t15)[1]) === 1);
if ($t16) { break 1; }
$l5 = 4;
$l4 = 0;
break 2;
} while (false);
$l5 = ($l3 + 8) & 0xFFFFFFFF;
} while (false);
$t17 = $l1 + 12; if ($t17 + 1 > $__hbN) __oob($t17);
$l6 = ord($__hbM[$t17]);
$t18 = $l2 + 12; if ($t18 + 1 > $__hbN) __oob($t18);
$l7 = ord($__hbM[$t18]);
do {
do {
do {
do {
do {
do {
$t19 = $l3 + 16; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = ((unpack('V', $__hbM, $t19)[1]) === 4294967295);
if ($t20) { break 1; }
$t21 = $l3 + 24; if ($t21 + 4 > $__hbN) __oob($t21);
$l8 = unpack('V', $__hbM, $t21)[1];
$t22 = $l3 + 20; if ($t22 + 4 > $__hbN) __oob($t22);
$l9 = unpack('V', $__hbM, $t22)[1];
break 2;
} while (false);
$l8 = 1;
$t23 = $l3 + 20; if ($t23 + 4 > $__hbN) __oob($t23);
$t24 = ((unpack('V', $__hbM, $t23)[1]) !== 1);
if ($t24) { break 2; }
$l9 = ($l3 + 24) & 0xFFFFFFFF;
} while (false);
$t25 = ($l4 === 0);
if ($t25) { break 1; }
$t26 = $l8;
if ($t26) { break 2; }
} while (false);
$t27 = 0 + 1094312; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = $l3 + 40; $t29 = unpack('V', $__hbM, $t27)[1]; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = 0 + 1094304; if ($t30 + 8 > $__hbN) __oob($t30);
$t31 = $l3 + 32; $t32 = unpack('P', $__hbM, $t30)[1]; if ($t31 + 8 > $__hbN) __oob($t31);
__st64($__hbM, $t31, $t32);
break 2;
} while (false);
do {
$t33 = ($l8 === 1);
if ($t33) { break 1; }
do {
$t34 = ($l4 !== 1);
if ($t34) { break 1; }
$t35 = $l5; if ($t35 + 4 > $__hbN) __oob($t35);
$l4 = unpack('V', $__hbM, $t35)[1];
$t36 = $l2 + 8; if ($t36 + 4 > $__hbN) __oob($t36);
$t37 = $l3 + 56; $t38 = unpack('V', $__hbM, $t36)[1]; if ($t37 + 4 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255); $__hbM[$t37 + 1] = chr(($t38 >> 8) & 255); $__hbM[$t37 + 2] = chr(($t38 >> 16) & 255); $__hbM[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l2; if ($t39 + 8 > $__hbN) __oob($t39);
$t40 = $l3 + 48; $t41 = unpack('P', $__hbM, $t39)[1]; if ($t40 + 8 > $__hbN) __oob($t40);
__st64($__hbM, $t40, $t41);
f1516(($l3 + 48) & 0xFFFFFFFF, $l4);
$t42 = $l3 + 56; if ($t42 + 4 > $__hbN) __oob($t42);
$t43 = $l3 + 40; $t44 = unpack('V', $__hbM, $t42)[1]; if ($t43 + 4 > $__hbN) __oob($t43);
$__hbM[$t43] = chr($t44 & 255); $__hbM[$t43 + 1] = chr(($t44 >> 8) & 255); $__hbM[$t43 + 2] = chr(($t44 >> 16) & 255); $__hbM[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l3 + 48; if ($t45 + 8 > $__hbN) __oob($t45);
$t46 = $l3 + 32; $t47 = unpack('P', $__hbM, $t45)[1]; if ($t46 + 8 > $__hbN) __oob($t46);
__st64($__hbM, $t46, $t47);
break 4;
} while (false);
f1554(($l3 + 32) & 0xFFFFFFFF, $l5, $l4, $l9, $l8);
break 2;
} while (false);
$t48 = $l9; if ($t48 + 4 > $__hbN) __oob($t48);
$l4 = unpack('V', $__hbM, $t48)[1];
$t49 = $l1 + 8; if ($t49 + 4 > $__hbN) __oob($t49);
$t50 = $l3 + 56; $t51 = unpack('V', $__hbM, $t49)[1]; if ($t50 + 4 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255); $__hbM[$t50 + 1] = chr(($t51 >> 8) & 255); $__hbM[$t50 + 2] = chr(($t51 >> 16) & 255); $__hbM[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l1; if ($t52 + 8 > $__hbN) __oob($t52);
$t53 = $l3 + 48; $t54 = unpack('P', $__hbM, $t52)[1]; if ($t53 + 8 > $__hbN) __oob($t53);
__st64($__hbM, $t53, $t54);
f1516(($l3 + 48) & 0xFFFFFFFF, $l4);
$t55 = $l3 + 56; if ($t55 + 4 > $__hbN) __oob($t55);
$t56 = $l3 + 40; $t57 = unpack('V', $__hbM, $t55)[1]; if ($t56 + 4 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255); $__hbM[$t56 + 1] = chr(($t57 >> 8) & 255); $__hbM[$t56 + 2] = chr(($t57 >> 16) & 255); $__hbM[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l3 + 48; if ($t58 + 8 > $__hbN) __oob($t58);
$t59 = $l3 + 32; $t60 = unpack('P', $__hbM, $t58)[1]; if ($t59 + 8 > $__hbN) __oob($t59);
__st64($__hbM, $t59, $t60);
$l1 = $l2;
break 2;
} while (false);
f1473($l2);
} while (false);
f1473($l1);
$t61 = f1584($l6, $l7);
f1561($l0, $t61 & 255, ($l3 + 32) & 0xFFFFFFFF);
$__hbG0 = ($l3 + 64) & 0xFFFFFFFF;
}

function f1576($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 12; if ($t0 + 1 > $__hbN) __oob($t0);
$l3 = ord($__hbM[$t0]);
$t1 = $l1 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l2 + 24; $t3 = unpack('V', $__hbM, $t1)[1]; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l1; if ($t4 + 8 > $__hbN) __oob($t4);
$t5 = $l2 + 16; $t6 = unpack('P', $__hbM, $t4)[1]; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
f1516(($l2 + 16) & 0xFFFFFFFF, 2);
$t7 = $l2 + 24; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l2 + 8; $t9 = unpack('V', $__hbM, $t7)[1]; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 16; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l2; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
f1561($l0, $l3, $l2);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f1577($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
$t0 = $l2 + 12; if ($t0 + 1 > $__hbN) __oob($t0);
$l4 = ord($__hbM[$t0]);
$t1 = ($l4 !== 1);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 + 8 > $__hbN) __oob($t2);
$t3 = $l0 + 8; $t4 = unpack('P', $__hbM, $t2)[1]; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
$t5 = $l1; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = $l0; $t7 = unpack('P', $__hbM, $t5)[1]; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
f1473($l2);
break 2;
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
$t8 = $l1 + 12; if ($t8 + 1 > $__hbN) __oob($t8);
$l5 = ord($__hbM[$t8]);
$t9 = $l5;
if ($t9 === 0) { break 2; } elseif ($t9 === 1) { break 1; } elseif ($t9 === 2) { break 3; } else { break 2; }
} while (false);
$t10 = $l2 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l0 + 8; $t12 = unpack('V', $__hbM, $t10)[1]; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l2; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l0; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l2 + 13; if ($t16 + 2 > $__hbN) __oob($t16);
$t17 = $l0 + 13; $t18 = (ord($__hbM[$t16]) | (ord($__hbM[$t16 + 1]) << 8)); if ($t17 + 2 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255);
$t19 = $l2 + 15; if ($t19 + 1 > $__hbN) __oob($t19);
$t20 = $l0 + 15; $t21 = ord($__hbM[$t19]); if ($t20 + 1 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255);
$t22 = $l0 + 12; $t23 = (2 - $l4) & 0xFFFFFFFF; if ($t22 + 1 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255);
break 8;
} while (false);
$t24 = ($l4 === 0);
if ($t24) { break 2; }
break 3;
} while (false);
$t25 = ($l4 === 0);
if ($t25) { break 2; }
} while (false);
$t26 = f1592($l1, $l2);
$t27 = $t26 & 255;
if ($t27 === 0) { break 3; } elseif ($t27 === 1) { break 4; } else { break 2; }
} while (false);
$t28 = $l1 + 8; if ($t28 + 4 > $__hbN) __oob($t28);
$t29 = $l3 + 24; $t30 = unpack('V', $__hbM, $t28)[1]; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l1; if ($t31 + 8 > $__hbN) __oob($t31);
$t32 = $l3 + 16; $t33 = unpack('P', $__hbM, $t31)[1]; if ($t32 + 8 > $__hbN) __oob($t32);
__st64($__hbM, $t32, $t33);
$t34 = $l2 + 8; if ($t34 + 4 > $__hbN) __oob($t34);
$t35 = $l3 + 40; $t36 = unpack('V', $__hbM, $t34)[1]; if ($t35 + 4 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255); $__hbM[$t35 + 1] = chr(($t36 >> 8) & 255); $__hbM[$t35 + 2] = chr(($t36 >> 16) & 255); $__hbM[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l2; if ($t37 + 8 > $__hbN) __oob($t37);
$t38 = $l3 + 32; $t39 = unpack('P', $__hbM, $t37)[1]; if ($t38 + 8 > $__hbN) __oob($t38);
__st64($__hbM, $t38, $t39);
f1511(($l3 + 4) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
f1561($l0, $l5, ($l3 + 4) & 0xFFFFFFFF);
break 5;
} while (false);
$t40 = $l2 + 8; if ($t40 + 4 > $__hbN) __oob($t40);
$t41 = $l3 + 24; $t42 = unpack('V', $__hbM, $t40)[1]; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2; if ($t43 + 8 > $__hbN) __oob($t43);
$t44 = $l3 + 16; $t45 = unpack('P', $__hbM, $t43)[1]; if ($t44 + 8 > $__hbN) __oob($t44);
__st64($__hbM, $t44, $t45);
$t46 = $l1 + 8; if ($t46 + 4 > $__hbN) __oob($t46);
$t47 = $l3 + 40; $t48 = unpack('V', $__hbM, $t46)[1]; if ($t47 + 4 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255); $__hbM[$t47 + 1] = chr(($t48 >> 8) & 255); $__hbM[$t47 + 2] = chr(($t48 >> 16) & 255); $__hbM[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l1; if ($t49 + 8 > $__hbN) __oob($t49);
$t50 = $l3 + 32; $t51 = unpack('P', $__hbM, $t49)[1]; if ($t50 + 8 > $__hbN) __oob($t50);
__st64($__hbM, $t50, $t51);
f1556(($l3 + 4) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
f1561($l0, (2 - $l5) & 0xFFFFFFFF, ($l3 + 4) & 0xFFFFFFFF);
break 4;
} while (false);
$t52 = 0 + 1094456; if ($t52 + 8 > $__hbN) __oob($t52);
$t53 = $l0 + 8; $t54 = unpack('P', $__hbM, $t52)[1]; if ($t53 + 8 > $__hbN) __oob($t53);
__st64($__hbM, $t53, $t54);
$t55 = 0 + 1094448; if ($t55 + 8 > $__hbN) __oob($t55);
$t56 = $l0; $t57 = unpack('P', $__hbM, $t55)[1]; if ($t56 + 8 > $__hbN) __oob($t56);
__st64($__hbM, $t56, $t57);
f1473($l2);
break 2;
} while (false);
$t58 = $l1 + 8; if ($t58 + 4 > $__hbN) __oob($t58);
$t59 = $l3 + 24; $t60 = unpack('V', $__hbM, $t58)[1]; if ($t59 + 4 > $__hbN) __oob($t59);
$__hbM[$t59] = chr($t60 & 255); $__hbM[$t59 + 1] = chr(($t60 >> 8) & 255); $__hbM[$t59 + 2] = chr(($t60 >> 16) & 255); $__hbM[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l1; if ($t61 + 8 > $__hbN) __oob($t61);
$t62 = $l3 + 16; $t63 = unpack('P', $__hbM, $t61)[1]; if ($t62 + 8 > $__hbN) __oob($t62);
__st64($__hbM, $t62, $t63);
$t64 = $l2 + 8; if ($t64 + 4 > $__hbN) __oob($t64);
$t65 = $l3 + 40; $t66 = unpack('V', $__hbM, $t64)[1]; if ($t65 + 4 > $__hbN) __oob($t65);
$__hbM[$t65] = chr($t66 & 255); $__hbM[$t65 + 1] = chr(($t66 >> 8) & 255); $__hbM[$t65 + 2] = chr(($t66 >> 16) & 255); $__hbM[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l2; if ($t67 + 8 > $__hbN) __oob($t67);
$t68 = $l3 + 32; $t69 = unpack('P', $__hbM, $t67)[1]; if ($t68 + 8 > $__hbN) __oob($t68);
__st64($__hbM, $t68, $t69);
f1556(($l3 + 4) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
f1561($l0, $l5, ($l3 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
f1473($l1);
} while (false);
$__hbG0 = ($l3 + 48) & 0xFFFFFFFF;
}

function f1578($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
$t0 = $l2 + 12; if ($t0 + 1 > $__hbN) __oob($t0);
$l4 = ord($__hbM[$t0]);
$t1 = ($l4 !== 1);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 + 8 > $__hbN) __oob($t2);
$t3 = $l0 + 8; $t4 = unpack('P', $__hbM, $t2)[1]; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
$t5 = $l1; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = $l0; $t7 = unpack('P', $__hbM, $t5)[1]; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
break 2;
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
$t8 = $l1 + 12; if ($t8 + 1 > $__hbN) __oob($t8);
$l5 = ord($__hbM[$t8]);
$t9 = $l5;
if ($t9 === 0) { break 2; } elseif ($t9 === 1) { break 1; } elseif ($t9 === 2) { break 3; } else { break 2; }
} while (false);
f1604($l3, $l2);
$t10 = $l3; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l0; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$t13 = $l3 + 12; if ($t13 + 1 > $__hbN) __oob($t13);
$t14 = $l3 + 12; $t15 = (2 - (ord($__hbM[$t13]))) & 0xFFFFFFFF; if ($t14 + 1 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255);
$t16 = $l3 + 8; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l0 + 8; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
break 8;
} while (false);
$t19 = ($l4 === 0);
if ($t19) { break 2; }
break 3;
} while (false);
$t20 = ($l4 === 0);
if ($t20) { break 2; }
} while (false);
$t21 = f1592($l1, $l2);
$t22 = $t21 & 255;
if ($t22 === 0) { break 3; } elseif ($t22 === 1) { break 4; } else { break 2; }
} while (false);
$t23 = $l1 + 8; if ($t23 + 4 > $__hbN) __oob($t23);
$t24 = $l3 + 8; $t25 = unpack('V', $__hbM, $t23)[1]; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l1; if ($t26 + 8 > $__hbN) __oob($t26);
$t27 = $l3; $t28 = unpack('P', $__hbM, $t26)[1]; if ($t27 + 8 > $__hbN) __oob($t27);
__st64($__hbM, $t27, $t28);
f1513($l3, $l2);
$t29 = $l3 + 8; if ($t29 + 4 > $__hbN) __oob($t29);
$t30 = $l3 + 24; $t31 = unpack('V', $__hbM, $t29)[1]; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l3; if ($t32 + 8 > $__hbN) __oob($t32);
$t33 = $l3 + 16; $t34 = unpack('P', $__hbM, $t32)[1]; if ($t33 + 8 > $__hbN) __oob($t33);
__st64($__hbM, $t33, $t34);
f1561($l0, $l5, ($l3 + 16) & 0xFFFFFFFF);
break 5;
} while (false);
$t35 = $l1 + 8; if ($t35 + 4 > $__hbN) __oob($t35);
$t36 = $l3 + 8; $t37 = unpack('V', $__hbM, $t35)[1]; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l1; if ($t38 + 8 > $__hbN) __oob($t38);
$t39 = $l3; $t40 = unpack('P', $__hbM, $t38)[1]; if ($t39 + 8 > $__hbN) __oob($t39);
__st64($__hbM, $t39, $t40);
f1552(($l3 + 16) & 0xFFFFFFFF, $l2, $l3);
f1561($l0, (2 - $l5) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF);
break 4;
} while (false);
$t41 = 0 + 1094456; if ($t41 + 8 > $__hbN) __oob($t41);
$t42 = $l0 + 8; $t43 = unpack('P', $__hbM, $t41)[1]; if ($t42 + 8 > $__hbN) __oob($t42);
__st64($__hbM, $t42, $t43);
$t44 = 0 + 1094448; if ($t44 + 8 > $__hbN) __oob($t44);
$t45 = $l0; $t46 = unpack('P', $__hbM, $t44)[1]; if ($t45 + 8 > $__hbN) __oob($t45);
__st64($__hbM, $t45, $t46);
break 2;
} while (false);
$t47 = $l1 + 8; if ($t47 + 4 > $__hbN) __oob($t47);
$t48 = $l3 + 8; $t49 = unpack('V', $__hbM, $t47)[1]; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l1; if ($t50 + 8 > $__hbN) __oob($t50);
$t51 = $l3; $t52 = unpack('P', $__hbM, $t50)[1]; if ($t51 + 8 > $__hbN) __oob($t51);
__st64($__hbM, $t51, $t52);
f1560($l3, $l2);
$t53 = $l3 + 8; if ($t53 + 4 > $__hbN) __oob($t53);
$t54 = $l3 + 24; $t55 = unpack('V', $__hbM, $t53)[1]; if ($t54 + 4 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255); $__hbM[$t54 + 1] = chr(($t55 >> 8) & 255); $__hbM[$t54 + 2] = chr(($t55 >> 16) & 255); $__hbM[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l3; if ($t56 + 8 > $__hbN) __oob($t56);
$t57 = $l3 + 16; $t58 = unpack('P', $__hbM, $t56)[1]; if ($t57 + 8 > $__hbN) __oob($t57);
__st64($__hbM, $t57, $t58);
f1561($l0, $l5, ($l3 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
f1473($l1);
} while (false);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
}

function f1579($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = f1490($l1, 1);
$l3 = $t0;
f1514(($l2 + 4) & 0xFFFFFFFF, $l1);
do {
$t1 = ($l3 === 0);
if ($t1) { break 1; }
f1608(($l2 + 4) & 0xFFFFFFFF, 1);
} while (false);
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 24; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 4; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = $l2 + 16; $t7 = unpack('P', $__hbM, $t5)[1]; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = $l1 + 12; if ($t8 + 1 > $__hbN) __oob($t8);
f1561($l0, ord($__hbM[$t8]), ($l2 + 16) & 0xFFFFFFFF);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f1580($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
do {
$t0 = $l2 + 12; if ($t0 + 1 > $__hbN) __oob($t0);
$l4 = ord($__hbM[$t0]);
$t1 = ($l4 !== 1);
if ($t1) { break 1; }
f1604($l0, $l1);
break 2;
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
$t2 = $l1 + 12; if ($t2 + 1 > $__hbN) __oob($t2);
$l5 = ord($__hbM[$t2]);
$t3 = $l5;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 9; } elseif ($t3 === 2) { break 2; } else { break 1; }
} while (false);
$t4 = ($l4 === 0);
if ($t4) { break 2; }
break 3;
} while (false);
$t5 = ($l4 === 0);
if ($t5) { break 2; }
} while (false);
$t6 = f1592($l1, $l2);
$t7 = $t6 & 255;
if ($t7 === 0) { break 3; } elseif ($t7 === 1) { break 4; } else { break 2; }
} while (false);
$t8 = $l2 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l3 + 24; $t10 = unpack('V', $__hbM, $t8)[1]; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2; if ($t11 + 8 > $__hbN) __oob($t11);
$t12 = $l3 + 16; $t13 = unpack('P', $__hbM, $t11)[1]; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
f1513(($l3 + 16) & 0xFFFFFFFF, $l1);
$t14 = $l3 + 24; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = $l3 + 8; $t16 = unpack('V', $__hbM, $t14)[1]; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l3 + 16; if ($t17 + 8 > $__hbN) __oob($t17);
$t18 = $l3; $t19 = unpack('P', $__hbM, $t17)[1]; if ($t18 + 8 > $__hbN) __oob($t18);
__st64($__hbM, $t18, $t19);
break 4;
} while (false);
$t20 = $l2 + 8; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = $l3 + 24; $t22 = unpack('V', $__hbM, $t20)[1]; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l2; if ($t23 + 8 > $__hbN) __oob($t23);
$t24 = $l3 + 16; $t25 = unpack('P', $__hbM, $t23)[1]; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
f1560(($l3 + 16) & 0xFFFFFFFF, $l1);
$t26 = $l3 + 24; if ($t26 + 4 > $__hbN) __oob($t26);
$t27 = $l3 + 8; $t28 = unpack('V', $__hbM, $t26)[1]; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l3 + 16; if ($t29 + 8 > $__hbN) __oob($t29);
$t30 = $l3; $t31 = unpack('P', $__hbM, $t29)[1]; if ($t30 + 8 > $__hbN) __oob($t30);
__st64($__hbM, $t30, $t31);
f1561($l0, (2 - $l5) & 0xFFFFFFFF, $l3);
break 6;
} while (false);
$t32 = 0 + 1094456; if ($t32 + 8 > $__hbN) __oob($t32);
$t33 = $l0 + 8; $t34 = unpack('P', $__hbM, $t32)[1]; if ($t33 + 8 > $__hbN) __oob($t33);
__st64($__hbM, $t33, $t34);
$t35 = 0 + 1094448; if ($t35 + 8 > $__hbN) __oob($t35);
$t36 = $l0; $t37 = unpack('P', $__hbM, $t35)[1]; if ($t36 + 8 > $__hbN) __oob($t36);
__st64($__hbM, $t36, $t37);
break 4;
} while (false);
$t38 = $l2 + 8; if ($t38 + 4 > $__hbN) __oob($t38);
$t39 = $l3 + 24; $t40 = unpack('V', $__hbM, $t38)[1]; if ($t39 + 4 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255); $__hbM[$t39 + 2] = chr(($t40 >> 16) & 255); $__hbM[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l2; if ($t41 + 8 > $__hbN) __oob($t41);
$t42 = $l3 + 16; $t43 = unpack('P', $__hbM, $t41)[1]; if ($t42 + 8 > $__hbN) __oob($t42);
__st64($__hbM, $t42, $t43);
f1552($l3, $l1, ($l3 + 16) & 0xFFFFFFFF);
} while (false);
f1561($l0, $l5, $l3);
break 3;
} while (false);
$t44 = $l2 + 8; if ($t44 + 4 > $__hbN) __oob($t44);
$t45 = $l0 + 8; $t46 = unpack('V', $__hbM, $t44)[1]; if ($t45 + 4 > $__hbN) __oob($t45);
$__hbM[$t45] = chr($t46 & 255); $__hbM[$t45 + 1] = chr(($t46 >> 8) & 255); $__hbM[$t45 + 2] = chr(($t46 >> 16) & 255); $__hbM[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l2; if ($t47 + 8 > $__hbN) __oob($t47);
$t48 = $l0; $t49 = unpack('P', $__hbM, $t47)[1]; if ($t48 + 8 > $__hbN) __oob($t48);
__st64($__hbM, $t48, $t49);
$t50 = $l2 + 13; if ($t50 + 2 > $__hbN) __oob($t50);
$t51 = $l0 + 13; $t52 = (ord($__hbM[$t50]) | (ord($__hbM[$t50 + 1]) << 8)); if ($t51 + 2 > $__hbN) __oob($t51);
$__hbM[$t51] = chr($t52 & 255); $__hbM[$t51 + 1] = chr(($t52 >> 8) & 255);
$t53 = $l2 + 15; if ($t53 + 1 > $__hbN) __oob($t53);
$t54 = $l0 + 15; $t55 = ord($__hbM[$t53]); if ($t54 + 1 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255);
$t56 = $l0 + 12; $t57 = (2 - $l4) & 0xFFFFFFFF; if ($t56 + 1 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255);
break 2;
} while (false);
f1473($l2);
} while (false);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
}

function f1581($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
$t0 = $l2 + 12; if ($t0 + 1 > $__hbN) __oob($t0);
$l4 = ord($__hbM[$t0]);
$t1 = ($l4 !== 1);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 + 8 > $__hbN) __oob($t2);
$t3 = $l0 + 8; $t4 = unpack('P', $__hbM, $t2)[1]; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
$t5 = $l1; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = $l0; $t7 = unpack('P', $__hbM, $t5)[1]; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
$t8 = $l1 + 12; if ($t8 + 1 > $__hbN) __oob($t8);
$l5 = ord($__hbM[$t8]);
$t9 = $l5;
if ($t9 === 0) { break 2; } elseif ($t9 === 1) { break 1; } elseif ($t9 === 2) { break 3; } else { break 2; }
} while (false);
f1604($l0, $l2);
break 5;
} while (false);
$t10 = ($l4 === 0);
if ($t10) { break 2; }
break 3;
} while (false);
$t11 = ($l4 === 0);
if ($t11) { break 2; }
} while (false);
$t12 = $l1 + 8; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = $l3 + 24; $t14 = unpack('V', $__hbM, $t12)[1]; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l1; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l3 + 16; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
f1513(($l3 + 16) & 0xFFFFFFFF, $l2);
$t18 = $l3 + 24; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l3 + 8; $t20 = unpack('V', $__hbM, $t18)[1]; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l3 + 16; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l3; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
f1561($l0, $l5, $l3);
break 3;
} while (false);
do {
do {
do {
$t24 = f1592($l1, $l2);
$t25 = $t24 & 255;
if ($t25 === 0) { break 2; } elseif ($t25 === 1) { break 3; } else { break 1; }
} while (false);
$t26 = $l1 + 8; if ($t26 + 4 > $__hbN) __oob($t26);
$t27 = $l3 + 24; $t28 = unpack('V', $__hbM, $t26)[1]; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l1; if ($t29 + 8 > $__hbN) __oob($t29);
$t30 = $l3 + 16; $t31 = unpack('P', $__hbM, $t29)[1]; if ($t30 + 8 > $__hbN) __oob($t30);
__st64($__hbM, $t30, $t31);
f1552($l3, $l2, ($l3 + 16) & 0xFFFFFFFF);
f1561($l0, $l4, $l3);
break 4;
} while (false);
$t32 = 0 + 1094456; if ($t32 + 8 > $__hbN) __oob($t32);
$t33 = $l0 + 8; $t34 = unpack('P', $__hbM, $t32)[1]; if ($t33 + 8 > $__hbN) __oob($t33);
__st64($__hbM, $t33, $t34);
$t35 = 0 + 1094448; if ($t35 + 8 > $__hbN) __oob($t35);
$t36 = $l0; $t37 = unpack('P', $__hbM, $t35)[1]; if ($t36 + 8 > $__hbN) __oob($t36);
__st64($__hbM, $t36, $t37);
break 2;
} while (false);
$t38 = $l1 + 8; if ($t38 + 4 > $__hbN) __oob($t38);
$t39 = $l3 + 24; $t40 = unpack('V', $__hbM, $t38)[1]; if ($t39 + 4 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255); $__hbM[$t39 + 2] = chr(($t40 >> 16) & 255); $__hbM[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l1; if ($t41 + 8 > $__hbN) __oob($t41);
$t42 = $l3 + 16; $t43 = unpack('P', $__hbM, $t41)[1]; if ($t42 + 8 > $__hbN) __oob($t42);
__st64($__hbM, $t42, $t43);
f1560(($l3 + 16) & 0xFFFFFFFF, $l2);
$t44 = $l3 + 24; if ($t44 + 4 > $__hbN) __oob($t44);
$t45 = $l3 + 8; $t46 = unpack('V', $__hbM, $t44)[1]; if ($t45 + 4 > $__hbN) __oob($t45);
$__hbM[$t45] = chr($t46 & 255); $__hbM[$t45 + 1] = chr(($t46 >> 8) & 255); $__hbM[$t45 + 2] = chr(($t46 >> 16) & 255); $__hbM[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l3 + 16; if ($t47 + 8 > $__hbN) __oob($t47);
$t48 = $l3; $t49 = unpack('P', $__hbM, $t47)[1]; if ($t48 + 8 > $__hbN) __oob($t48);
__st64($__hbM, $t48, $t49);
f1561($l0, $l5, $l3);
break 2;
} while (false);
f1473($l1);
} while (false);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
}

function f1582($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
f1534(($l4 + 8) & 0xFFFFFFFF, $l0, $l1, $l3, 1095524);
$t0 = $l4 + 20; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
$t1 = $l4 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l6 = unpack('V', $__hbM, $t1)[1];
$t2 = $l4 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l1 = unpack('V', $__hbM, $t2)[1];
$t3 = $l4 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
f1506(($l4 + 8) & 0xFFFFFFFF, $l1, ($l1 + (((unpack('V', $__hbM, $t3)[1]) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l2, $l3);
$l2 = 0;
$t4 = $l4 + 28; if ($t4 + 4 > $__hbN) __oob($t4);
$l3 = unpack('V', $__hbM, $t4)[1];
$t5 = $l4 + 24; if ($t5 + 4 > $__hbN) __oob($t5);
$l0 = unpack('V', $__hbM, $t5)[1];
$l1 = ($l3 - $l0) & 0xFFFFFFFF;
$l1 = (($l1 > $l3)) ? 0 : $l1;
$l3 = ($l0 << (2 & 31)) & 0xFFFFFFFF;
$t6 = $l4 + 16; if ($t6 + 4 > $__hbN) __oob($t6);
$l7 = unpack('V', $__hbM, $t6)[1];
$t7 = $l4 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$l8 = unpack('V', $__hbM, $t7)[1];
do {
while (true) {
$t8 = ($l1 === 0);
if ($t8) { break 2; }
$l0 = ($l8 + $l3) & 0xFFFFFFFF;
$t9 = (($l7 + $l3) & 0xFFFFFFFF); if ($t9 + 4 > $__hbN) __oob($t9);
$l9 = unpack('V', $__hbM, $t9)[1];
$t10 = $l0; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l0;
$l0 = ($l9 + (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$l2 = ($l0 + ($l2 & 255)) & 0xFFFFFFFF;
$t12 = $t11; $t13 = $l2; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$l2 = (((int)(($l0 < $l9))) | ((int)(($l2 < $l0)))) & 1;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = 0;
do {
$t14 = (($l2 & 255) === 0);
if ($t14) { break 1; }
$l3 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
while (true) {
do {
$t15 = $l3;
if ($t15) { break 1; }
$l0 = 1;
break 3;
} while (false);
$t16 = $l6; if ($t16 + 4 > $__hbN) __oob($t16);
$l1 = ((unpack('V', $__hbM, $t16)[1]) + 1) & 0xFFFFFFFF;
$t17 = $l6; $t18 = $l1; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$l3 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$t19 = ($l1 === 0);
if ($t19) { continue 1; }
break;
}
} while (false);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
return $l0;
}

function f1583($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l5;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$l6 = ((($l1 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t1 = ($l6 === 0);
if ($t1) { break 1; }
$t2 = $l6; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = unpack('V', $__hbM, $t2)[1];
if ($t3) { break 1; }
$l6 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
$l7 = ($l1 + 4294967292) & 0xFFFFFFFF;
$l8 = $l2;
while (true) {
do {
$t4 = $l6;
if ($t4) { break 1; }
$l2 = 0;
break 3;
} while (false);
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l9 = ($l7 + $l6) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
$t5 = $l9; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = ((unpack('V', $__hbM, $t5)[1]) === 0);
if ($t6) { continue 1; }
break;
}
do {
$l6 = ($l8 + 1) & 0xFFFFFFFF;
$t7 = ($l6 > $l2);
if ($t7) { break 1; }
$l2 = $l6;
break 2;
} while (false);
f2958(0, $l6, $l2, 1095000);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t8 = ($l4 === 0);
if ($t8) { break 1; }
$l6 = ((($l3 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t9 = ($l6 === 0);
if ($t9) { break 1; }
$t10 = $l6; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = unpack('V', $__hbM, $t10)[1];
if ($t11) { break 1; }
$l6 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$l7 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l8 = $l4;
while (true) {
do {
$t12 = $l6;
if ($t12) { break 1; }
$l4 = 0;
break 3;
} while (false);
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l9 = ($l7 + $l6) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
$t13 = $l9; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = ((unpack('V', $__hbM, $t13)[1]) === 0);
if ($t14) { continue 1; }
break;
}
do {
$l6 = ($l8 + 1) & 0xFFFFFFFF;
$t15 = ($l6 > $l4);
if ($t15) { break 1; }
$l4 = $l6;
break 2;
} while (false);
f2958(0, $l6, $l4, 1095016);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
$t16 = f1563($l1, $l2, $l3, $l4);
$t17 = $t16 & 255;
if ($t17 === 0) { break 2; } elseif ($t17 === 1) { break 3; } else { break 1; }
} while (false);
f1518(($l5 + 20) & 0xFFFFFFFF, $l3, $l4);
$t18 = $l5 + 24; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l5 + 28; if ($t19 + 4 > $__hbN) __oob($t19);
f1564(unpack('V', $__hbM, $t18)[1], unpack('V', $__hbM, $t19)[1], $l1, $l2);
f1562(($l0 + 4) & 0xFFFFFFFF, ($l5 + 20) & 0xFFFFFFFF);
$t20 = $l0; $t21 = 0; if ($t20 + 1 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255);
break 3;
} while (false);
$t22 = $l0; $t23 = 1; if ($t22 + 1 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255);
$t24 = 0 + 1094304; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l0 + 4; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
$t27 = 0 + 1094312; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = $l0 + 12; $t29 = unpack('V', $__hbM, $t27)[1]; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
break 2;
} while (false);
f1518(($l5 + 8) & 0xFFFFFFFF, $l1, $l2);
$t30 = $l5 + 12; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = $l5 + 16; if ($t31 + 4 > $__hbN) __oob($t31);
f1564(unpack('V', $__hbM, $t30)[1], unpack('V', $__hbM, $t31)[1], $l3, $l4);
f1562(($l0 + 4) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF);
$t32 = $l0; $t33 = 2; if ($t32 + 1 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255);
} while (false);
$__hbG0 = ($l5 + 32) & 0xFFFFFFFF;
}

function f1584($l0, $l1) {
$l2 = 0;
$l2 = 1;
do {
do {
$t0 = (($l0 & 255) === 1);
if ($t0) { break 1; }
$l2 = $l1;
do {
do {
do {
$t1 = $l1 & 255;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 4; } elseif ($t1 === 2) { break 2; } else { break 1; }
} while (false);
$t2 = $l0 & 255;
if ($t2) { break 2; }
break 4;
} while (false);
$t3 = $l0 & 255;
if ($t3) { break 3; }
} while (false);
$l2 = 0;
} while (false);
$s0 = $l2;
return $s0;
} while (false);
return 2;
}

function f1585($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0; $t1 = 17179869188; if ($t0 + 8 > $__hbN) __oob($t0);
__st64($__hbM, $t0, $t1);
$t2 = $l1 + 12; $t3 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
f1607(($l1 + 12) & 0xFFFFFFFF);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
}

function f1586($l0, $l1, $l2) {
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
$l11 = 0.0;
$l12 = 0;
$l3 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
do {
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = unpack('V', $__hbM, $t2)[1];
if ($t3) { break 2; }
break 3;
} while (false);
$t4 = $l1 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ((unpack('V', $__hbM, $t4)[1]) !== 1);
if ($t5) { break 2; }
} while (false);
do {
do {
do {
do {
$t6 = ((__popcnt($l2)) === 1);
if ($t6) { break 1; }
do {
do {
$t7 = ($l2 !== 10);
if ($t7) { break 1; }
$l2 = 0;
do {
$t8 = f1550($l1);
$l11 = ceil((__fdiv((__u64tof($t8)), (3.321928094887362))));
$t9 = ($l11 <= (-1.0));
if ($t9) { break 1; }
$t10 = ($l11 >= (4294967296.0));
if ($t10) { break 1; }
$l2 = __trunc_u32($l11);
} while (false);
f1531(($l3 + 8) & 0xFFFFFFFF, $l2);
f1515(($l3 + 20) & 0xFFFFFFFF, $l1);
do {
do {
$t11 = $l3 + 20; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ((unpack('V', $__hbM, $t11)[1]) === 4294967295);
if ($t12) { break 1; }
$t13 = $l3 + 28; if ($t13 + 4 > $__hbN) __oob($t13);
$l2 = unpack('V', $__hbM, $t13)[1];
$t14 = ($l2 > 31);
if ($t14) { break 2; }
} while (false);
$t15 = $l3 + 28; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l3 + 40; $t17 = unpack('V', $__hbM, $t15)[1]; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l3 + 20; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l3 + 32; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$l4 = ($l3 + 40) & 0xFFFFFFFF;
while (true) {
do {
do {
do {
$t21 = $l3 + 32; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = ((unpack('V', $__hbM, $t21)[1]) === 4294967295);
if ($t22) { break 1; }
$t23 = $l3 + 40; if ($t23 + 4 > $__hbN) __oob($t23);
$l2 = unpack('V', $__hbM, $t23)[1];
$t24 = ($l2 > 1);
if ($t24) { break 3; }
$t25 = ($l2 === 0);
if ($t25) { break 2; }
$t26 = $l3 + 36; if ($t26 + 4 > $__hbN) __oob($t26);
$l4 = unpack('V', $__hbM, $t26)[1];
break 11;
} while (false);
$t27 = $l3 + 36; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = unpack('V', $__hbM, $t27)[1];
if ($t28) { break 10; }
} while (false);
f2967(0, 0, 1095348);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t29 = $l3 + 40; if ($t29 + 4 > $__hbN) __oob($t29);
$t30 = $l3 + 72; $t31 = unpack('V', $__hbM, $t29)[1]; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l3 + 32; if ($t32 + 8 > $__hbN) __oob($t32);
$t33 = $l3 + 64; $t34 = unpack('P', $__hbM, $t32)[1]; if ($t33 + 8 > $__hbN) __oob($t33);
__st64($__hbM, $t33, $t34);
f1587(($l3 + 48) & 0xFFFFFFFF, ($l3 + 64) & 0xFFFFFFFF, 10000);
$t35 = $l3 + 56; if ($t35 + 4 > $__hbN) __oob($t35);
$t36 = $l3 + 72; $t37 = unpack('V', $__hbM, $t35)[1]; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l3 + 48; if ($t38 + 8 > $__hbN) __oob($t38);
$t39 = $l3 + 64; $t40 = unpack('P', $__hbM, $t38)[1]; if ($t39 + 8 > $__hbN) __oob($t39);
__st64($__hbM, $t39, $t40);
$t41 = $l3 + 60; if ($t41 + 4 > $__hbN) __oob($t41);
$l5 = unpack('V', $__hbM, $t41)[1];
$l2 = 4;
do {
while (true) {
$t42 = ($l2 === 0);
if ($t42) { break 2; }
$l1 = __divu($l5, 10);
f133(($l3 + 8) & 0xFFFFFFFF, ($l5 - (__mul32($l1, 10))) & 0xFFFFFFFF);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l5 = $l1;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t43 = $l3 + 72; if ($t43 + 4 > $__hbN) __oob($t43);
$t44 = $l3 + 40; $t45 = unpack('V', $__hbM, $t43)[1]; if ($t44 + 4 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255); $__hbM[$t44 + 1] = chr(($t45 >> 8) & 255); $__hbM[$t44 + 2] = chr(($t45 >> 16) & 255); $__hbM[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l3 + 64; if ($t46 + 8 > $__hbN) __oob($t46);
$t47 = $l3 + 32; $t48 = unpack('P', $__hbM, $t46)[1]; if ($t47 + 8 > $__hbN) __oob($t47);
__st64($__hbM, $t47, $t48);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1530(($l3 + 64) & 0xFFFFFFFF);
$t49 = $l3 + 56; $t50 = 17179879184; if ($t49 + 8 > $__hbN) __oob($t49);
__st64($__hbM, $t49, $t50);
$t51 = $l3 + 48; $t52 = 8589934591; if ($t51 + 8 > $__hbN) __oob($t51);
__st64($__hbM, $t51, $t52);
$l6 = (($l2 >> (1 & 31)) + 1) & 0xFFFFFFFF;
f1540(($l3 + 64) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
while (true) {
$t53 = $l3 + 72; if ($t53 + 4 > $__hbN) __oob($t53);
$l1 = unpack('V', $__hbM, $t53)[1];
$t54 = ($l1 === 0);
if ($t54) { break 3; }
$t55 = $l3 + 68; if ($t55 + 4 > $__hbN) __oob($t55);
$l7 = unpack('V', $__hbM, $t55)[1];
$l5 = ($l7 + (($l1 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l2 = ($l5 + 4294967280) & 0xFFFFFFFF;
$t56 = ($l2 === 0);
if ($t56) { break 3; }
do {
do {
$t57 = $l2; if ($t57 + 4 > $__hbN) __oob($t57);
$t58 = ((unpack('V', $__hbM, $t57)[1]) === 4294967295);
if ($t58) { break 1; }
$t59 = (($l5 + 4294967288) & 0xFFFFFFFF); if ($t59 + 4 > $__hbN) __oob($t59);
$l4 = unpack('V', $__hbM, $t59)[1];
break 2;
} while (false);
$t60 = (($l5 + 4294967284) & 0xFFFFFFFF); if ($t60 + 4 > $__hbN) __oob($t60);
$l4 = unpack('V', $__hbM, $t60)[1];
} while (false);
do {
$t61 = ($l4 > $l6);
if ($t61) { break 1; }
f1509(($l3 + 48) & 0xFFFFFFFF, $l2, $l2);
$t62 = (($l5 + 4294967292) & 0xFFFFFFFF); if ($t62 + 4 > $__hbN) __oob($t62);
$t63 = $l3 + 60; $t64 = ((unpack('V', $__hbM, $t62)[1]) << (1 & 31)) & 0xFFFFFFFF; if ($t63 + 4 > $__hbN) __oob($t63);
$__hbM[$t63] = chr($t64 & 255); $__hbM[$t63 + 1] = chr(($t64 >> 8) & 255); $__hbM[$t63 + 2] = chr(($t64 >> 16) & 255); $__hbM[$t63 + 3] = chr(($t64 >> 24) & 255);
f1540(($l3 + 64) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
$t65 = $l3 + 28; if ($t65 + 4 > $__hbN) __oob($t65);
$t66 = $l3 + 56; $t67 = unpack('V', $__hbM, $t65)[1]; if ($t66 + 4 > $__hbN) __oob($t66);
$__hbM[$t66] = chr($t67 & 255); $__hbM[$t66 + 1] = chr(($t67 >> 8) & 255); $__hbM[$t66 + 2] = chr(($t67 >> 16) & 255); $__hbM[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l3 + 20; if ($t68 + 8 > $__hbN) __oob($t68);
$t69 = $l3 + 48; $t70 = unpack('P', $__hbM, $t68)[1]; if ($t69 + 8 > $__hbN) __oob($t69);
__st64($__hbM, $t69, $t70);
f1588(($l3 + 48) & 0xFFFFFFFF, 10000, 4, $l7, $l1, ($l1 + 4294967295) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, 10);
$t71 = $l3 + 16; if ($t71 + 4 > $__hbN) __oob($t71);
$l2 = ((unpack('V', $__hbM, $t71)[1]) + 4294967295) & 0xFFFFFFFF;
$t72 = $l3 + 12; if ($t72 + 4 > $__hbN) __oob($t72);
$l1 = unpack('V', $__hbM, $t72)[1];
while (true) {
do {
do {
$t73 = ($l2 === 4294967295);
if ($t73) { break 1; }
$l5 = ($l1 + $l2) & 0xFFFFFFFF;
$t74 = ($l5 === 0);
if ($t74) { break 1; }
$t75 = $l5; if ($t75 + 1 > $__hbN) __oob($t75);
$t76 = ((ord($__hbM[$t75])) === 0);
if ($t76) { break 2; }
} while (false);
$t77 = $l3 + 16; if ($t77 + 4 > $__hbN) __oob($t77);
$t78 = $l0 + 8; $t79 = unpack('V', $__hbM, $t77)[1]; if ($t78 + 4 > $__hbN) __oob($t78);
$__hbM[$t78] = chr($t79 & 255); $__hbM[$t78 + 1] = chr(($t79 >> 8) & 255); $__hbM[$t78 + 2] = chr(($t79 >> 16) & 255); $__hbM[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l3 + 8; if ($t80 + 8 > $__hbN) __oob($t80);
$t81 = $l0; $t82 = unpack('P', $__hbM, $t80)[1]; if ($t81 + 8 > $__hbN) __oob($t81);
__st64($__hbM, $t81, $t82);
f1486(($l3 + 64) & 0xFFFFFFFF);
break 10;
} while (false);
$t83 = $l3 + 16; $t84 = $l2; if ($t83 + 4 > $__hbN) __oob($t83);
$__hbM[$t83] = chr($t84 & 255); $__hbM[$t83 + 1] = chr(($t84 >> 8) & 255); $__hbM[$t83 + 2] = chr(($t84 >> 16) & 255); $__hbM[$t83 + 3] = chr(($t84 >> 24) & 255);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 0;
do {
$t85 = f1550($l1);
$t86 = f3025((float)$l2);
$l11 = ceil((__fdiv((__u64tof($t85)), $t86)));
$t87 = (((int)(($l11 > (-1.0)))) === 0);
if ($t87) { break 1; }
$t88 = (((int)(($l11 < (4294967296.0)))) === 0);
if ($t88) { break 1; }
$l5 = __trunc_u32($l11);
} while (false);
f1531(($l3 + 8) & 0xFFFFFFFF, $l5);
f1515(($l3 + 20) & 0xFFFFFFFF, $l1);
do {
$t89 = ($l2 >= 257);
if ($t89) { break 1; }
$l5 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$t90 = $l5 + 1097820; if ($t90 + 4 > $__hbN) __oob($t90);
$l8 = unpack('V', $__hbM, $t90)[1];
$t91 = $l5 + 1097816; if ($t91 + 4 > $__hbN) __oob($t91);
$l7 = unpack('V', $__hbM, $t91)[1];
do {
$t92 = $l3 + 20; if ($t92 + 4 > $__hbN) __oob($t92);
$t93 = ((unpack('V', $__hbM, $t92)[1]) === 4294967295);
if ($t93) { break 1; }
$t94 = $l3 + 28; if ($t94 + 4 > $__hbN) __oob($t94);
$l5 = unpack('V', $__hbM, $t94)[1];
$t95 = ($l5 > 31);
if ($t95) { break 5; }
} while (false);
$t96 = $l3 + 28; if ($t96 + 4 > $__hbN) __oob($t96);
$t97 = $l3 + 40; $t98 = unpack('V', $__hbM, $t96)[1]; if ($t97 + 4 > $__hbN) __oob($t97);
$__hbM[$t97] = chr($t98 & 255); $__hbM[$t97 + 1] = chr(($t98 >> 8) & 255); $__hbM[$t97 + 2] = chr(($t98 >> 16) & 255); $__hbM[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l3 + 20; if ($t99 + 8 > $__hbN) __oob($t99);
$t100 = $l3 + 32; $t101 = unpack('P', $__hbM, $t99)[1]; if ($t100 + 8 > $__hbN) __oob($t100);
__st64($__hbM, $t100, $t101);
$l6 = ($l3 + 40) & 0xFFFFFFFF;
while (true) {
do {
do {
do {
$t102 = $l3 + 32; if ($t102 + 4 > $__hbN) __oob($t102);
$t103 = ((unpack('V', $__hbM, $t102)[1]) === 4294967295);
if ($t103) { break 1; }
$t104 = $l3 + 40; if ($t104 + 4 > $__hbN) __oob($t104);
$l5 = unpack('V', $__hbM, $t104)[1];
$t105 = ($l5 > 1);
if ($t105) { break 3; }
$t106 = ($l5 === 0);
if ($t106) { break 2; }
$t107 = $l3 + 36; if ($t107 + 4 > $__hbN) __oob($t107);
$l6 = unpack('V', $__hbM, $t107)[1];
break 9;
} while (false);
$t108 = $l3 + 36; if ($t108 + 4 > $__hbN) __oob($t108);
$t109 = unpack('V', $__hbM, $t108)[1];
if ($t109) { break 8; }
} while (false);
f2967(0, 0, 1095348);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t110 = $l3 + 40; if ($t110 + 4 > $__hbN) __oob($t110);
$t111 = $l3 + 72; $t112 = unpack('V', $__hbM, $t110)[1]; if ($t111 + 4 > $__hbN) __oob($t111);
$__hbM[$t111] = chr($t112 & 255); $__hbM[$t111 + 1] = chr(($t112 >> 8) & 255); $__hbM[$t111 + 2] = chr(($t112 >> 16) & 255); $__hbM[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l3 + 32; if ($t113 + 8 > $__hbN) __oob($t113);
$t114 = $l3 + 64; $t115 = unpack('P', $__hbM, $t113)[1]; if ($t114 + 8 > $__hbN) __oob($t114);
__st64($__hbM, $t114, $t115);
f1587(($l3 + 48) & 0xFFFFFFFF, ($l3 + 64) & 0xFFFFFFFF, $l7);
$t116 = $l3 + 56; if ($t116 + 4 > $__hbN) __oob($t116);
$t117 = $l3 + 72; $t118 = unpack('V', $__hbM, $t116)[1]; if ($t117 + 4 > $__hbN) __oob($t117);
$__hbM[$t117] = chr($t118 & 255); $__hbM[$t117 + 1] = chr(($t118 >> 8) & 255); $__hbM[$t117 + 2] = chr(($t118 >> 16) & 255); $__hbM[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l3 + 48; if ($t119 + 8 > $__hbN) __oob($t119);
$t120 = $l3 + 64; $t121 = unpack('P', $__hbM, $t119)[1]; if ($t120 + 8 > $__hbN) __oob($t120);
__st64($__hbM, $t120, $t121);
$t122 = $l3 + 60; if ($t122 + 4 > $__hbN) __oob($t122);
$l1 = unpack('V', $__hbM, $t122)[1];
$l5 = $l8;
do {
while (true) {
$t123 = ($l5 === 0);
if ($t123) { break 2; }
do {
$t124 = ($l2 === 0);
if ($t124) { break 1; }
$l4 = __divu($l1, $l2);
f133(($l3 + 8) & 0xFFFFFFFF, ($l1 - (__mul32($l4, $l2))) & 0xFFFFFFFF);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l1 = $l4;
continue 2;
} while (false);
break;
}
f2996(1095380);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t125 = $l3 + 72; if ($t125 + 4 > $__hbN) __oob($t125);
$t126 = $l3 + 40; $t127 = unpack('V', $__hbM, $t125)[1]; if ($t126 + 4 > $__hbN) __oob($t126);
$__hbM[$t126] = chr($t127 & 255); $__hbM[$t126 + 1] = chr(($t127 >> 8) & 255); $__hbM[$t126 + 2] = chr(($t127 >> 16) & 255); $__hbM[$t126 + 3] = chr(($t127 >> 24) & 255);
$t128 = $l3 + 64; if ($t128 + 8 > $__hbN) __oob($t128);
$t129 = $l3 + 32; $t130 = unpack('P', $__hbM, $t128)[1]; if ($t129 + 8 > $__hbN) __oob($t129);
__st64($__hbM, $t129, $t130);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l2, 257, 1095172);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2988(1095156);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l2 = __clz32($l2);
$t131 = ($l2 === 31);
if ($t131) { break 1; }
do {
$l5 = $l2 ^ 31;
$t132 = __remu(32, $l5);
if ($t132) { break 1; }
f1542($l0, $l1, $l5);
break 7;
} while (false);
$t133 = f1550($l1);
$t134 = $l3 + 64; $t135 = $t133; if ($t134 + 8 > $__hbN) __oob($t134);
__st64($__hbM, $t134, $t135);
$t136 = $l3 + 48; $t137 = $l5; if ($t136 + 8 > $__hbN) __oob($t136);
__st64($__hbM, $t136, $t137);
$t138 = f1589(($l3 + 64) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
$l12 = $t138;
f1531(($l3 + 48) & 0xFFFFFFFF, (__ltu64($l12, 4294967296)) ? (($l12 & 0xFFFFFFFF)) : 4294967295);
f1541($l3, $l1);
$l7 = ((4294967295 << ($l5 & 31)) & 0xFFFFFFFF) ^ 4294967295;
$t139 = $l3; if ($t139 + 4 > $__hbN) __oob($t139);
$l8 = unpack('V', $__hbM, $t139)[1];
$t140 = $l3 + 4; if ($t140 + 4 > $__hbN) __oob($t140);
$l9 = ($l8 + (((unpack('V', $__hbM, $t140)[1]) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l2 = 0;
$l1 = 0;
while (true) {
do {
do {
$t141 = ($l8 === $l9);
if ($t141) { break 1; }
$t142 = $l8; if ($t142 + 4 > $__hbN) __oob($t142);
$l6 = unpack('V', $__hbM, $t142)[1];
$l1 = (($l6 << (($l2 & 255) & 31)) & 0xFFFFFFFF) | $l1;
$l2 = ($l2 + 32) & 0xFFFFFFFF;
while (true) {
$l4 = $l2 & 255;
$t143 = ($l4 < $l5);
if ($t143) { break 3; }
f133(($l3 + 48) & 0xFFFFFFFF, $l1 & $l7);
$l1 = (($l4 > 32)) ? ($l6 >> ((($l5 - $l2) & 0xFFFFFFFF) & 31)) : ($l1 >> ($l5 & 31));
$l2 = ($l2 - $l5) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t144 = (($l2 & 255) === 0);
if ($t144) { break 1; }
f133(($l3 + 48) & 0xFFFFFFFF, $l1);
} while (false);
$t145 = $l3 + 56; if ($t145 + 4 > $__hbN) __oob($t145);
$l2 = ((unpack('V', $__hbM, $t145)[1]) + 4294967295) & 0xFFFFFFFF;
$t146 = $l3 + 52; if ($t146 + 4 > $__hbN) __oob($t146);
$l1 = unpack('V', $__hbM, $t146)[1];
do {
while (true) {
$t147 = ($l2 === 4294967295);
if ($t147) { break 2; }
$l5 = ($l1 + $l2) & 0xFFFFFFFF;
$t148 = ($l5 === 0);
if ($t148) { break 2; }
$t149 = $l5; if ($t149 + 1 > $__hbN) __oob($t149);
$t150 = ord($__hbM[$t149]);
if ($t150) { break 2; }
$t151 = $l3 + 56; $t152 = $l2; if ($t151 + 4 > $__hbN) __oob($t151);
$__hbM[$t151] = chr($t152 & 255); $__hbM[$t151 + 1] = chr(($t152 >> 8) & 255); $__hbM[$t151 + 2] = chr(($t152 >> 16) & 255); $__hbM[$t151 + 3] = chr(($t152 >> 24) & 255);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t153 = $l3 + 56; if ($t153 + 4 > $__hbN) __oob($t153);
$t154 = $l0 + 8; $t155 = unpack('V', $__hbM, $t153)[1]; if ($t154 + 4 > $__hbN) __oob($t154);
$__hbM[$t154] = chr($t155 & 255); $__hbM[$t154 + 1] = chr(($t155 >> 8) & 255); $__hbM[$t154 + 2] = chr(($t155 >> 16) & 255); $__hbM[$t154 + 3] = chr(($t155 >> 24) & 255);
$t156 = $l3 + 48; if ($t156 + 8 > $__hbN) __oob($t156);
$t157 = $l0; $t158 = unpack('P', $__hbM, $t156)[1]; if ($t157 + 8 > $__hbN) __oob($t157);
__st64($__hbM, $t157, $t158);
break 8;
} while (false);
$l8 = ($l8 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2996(1095140);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1530(($l3 + 64) & 0xFFFFFFFF);
$t159 = $l3 + 60; $t160 = $l8; if ($t159 + 4 > $__hbN) __oob($t159);
$__hbM[$t159] = chr($t160 & 255); $__hbM[$t159 + 1] = chr(($t160 >> 8) & 255); $__hbM[$t159 + 2] = chr(($t160 >> 16) & 255); $__hbM[$t159 + 3] = chr(($t160 >> 24) & 255);
$t161 = $l3 + 48; $t162 = 4294967295; if ($t161 + 4 > $__hbN) __oob($t161);
$__hbM[$t161] = chr($t162 & 255); $__hbM[$t161 + 1] = chr(($t162 >> 8) & 255); $__hbM[$t161 + 2] = chr(($t162 >> 16) & 255); $__hbM[$t161 + 3] = chr(($t162 >> 24) & 255);
$t163 = $l3 + 56; $t164 = $l7; if ($t163 + 4 > $__hbN) __oob($t163);
$__hbM[$t163] = chr($t164 & 255); $__hbM[$t163 + 1] = chr(($t164 >> 8) & 255); $__hbM[$t163 + 2] = chr(($t164 >> 16) & 255); $__hbM[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = $l3 + 52; $t166 = (int)(($l7 !== 0)); if ($t165 + 4 > $__hbN) __oob($t165);
$__hbM[$t165] = chr($t166 & 255); $__hbM[$t165 + 1] = chr(($t166 >> 8) & 255); $__hbM[$t165 + 2] = chr(($t166 >> 16) & 255); $__hbM[$t165 + 3] = chr(($t166 >> 24) & 255);
$l9 = (($l5 >> (1 & 31)) + 1) & 0xFFFFFFFF;
f1540(($l3 + 64) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
do {
while (true) {
$t167 = $l3 + 72; if ($t167 + 4 > $__hbN) __oob($t167);
$l4 = unpack('V', $__hbM, $t167)[1];
$t168 = ($l4 === 0);
if ($t168) { break 2; }
$t169 = $l3 + 68; if ($t169 + 4 > $__hbN) __oob($t169);
$l10 = unpack('V', $__hbM, $t169)[1];
$l1 = ($l10 + (($l4 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = ($l1 + 4294967280) & 0xFFFFFFFF;
$t170 = ($l5 === 0);
if ($t170) { break 2; }
do {
do {
$t171 = $l5; if ($t171 + 4 > $__hbN) __oob($t171);
$t172 = ((unpack('V', $__hbM, $t171)[1]) === 4294967295);
if ($t172) { break 1; }
$t173 = (($l1 + 4294967288) & 0xFFFFFFFF); if ($t173 + 4 > $__hbN) __oob($t173);
$l6 = unpack('V', $__hbM, $t173)[1];
break 2;
} while (false);
$t174 = (($l1 + 4294967284) & 0xFFFFFFFF); if ($t174 + 4 > $__hbN) __oob($t174);
$l6 = unpack('V', $__hbM, $t174)[1];
} while (false);
do {
$t175 = ($l6 > $l9);
if ($t175) { break 1; }
f1509(($l3 + 48) & 0xFFFFFFFF, $l5, $l5);
$t176 = (($l1 + 4294967292) & 0xFFFFFFFF); if ($t176 + 4 > $__hbN) __oob($t176);
$t177 = $l3 + 60; $t178 = ((unpack('V', $__hbM, $t176)[1]) << (1 & 31)) & 0xFFFFFFFF; if ($t177 + 4 > $__hbN) __oob($t177);
$__hbM[$t177] = chr($t178 & 255); $__hbM[$t177 + 1] = chr(($t178 >> 8) & 255); $__hbM[$t177 + 2] = chr(($t178 >> 16) & 255); $__hbM[$t177 + 3] = chr(($t178 >> 24) & 255);
f1540(($l3 + 64) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
$t179 = $l3 + 28; if ($t179 + 4 > $__hbN) __oob($t179);
$t180 = $l3 + 56; $t181 = unpack('V', $__hbM, $t179)[1]; if ($t180 + 4 > $__hbN) __oob($t180);
$__hbM[$t180] = chr($t181 & 255); $__hbM[$t180 + 1] = chr(($t181 >> 8) & 255); $__hbM[$t180 + 2] = chr(($t181 >> 16) & 255); $__hbM[$t180 + 3] = chr(($t181 >> 24) & 255);
$t182 = $l3 + 20; if ($t182 + 8 > $__hbN) __oob($t182);
$t183 = $l3 + 48; $t184 = unpack('P', $__hbM, $t182)[1]; if ($t183 + 8 > $__hbN) __oob($t183);
__st64($__hbM, $t183, $t184);
f1588(($l3 + 48) & 0xFFFFFFFF, $l7, $l8, $l10, $l4, ($l4 + 4294967295) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, $l2);
$t185 = $l3 + 16; if ($t185 + 4 > $__hbN) __oob($t185);
$l2 = ((unpack('V', $__hbM, $t185)[1]) + 4294967295) & 0xFFFFFFFF;
$t186 = $l3 + 12; if ($t186 + 4 > $__hbN) __oob($t186);
$l1 = unpack('V', $__hbM, $t186)[1];
while (true) {
do {
do {
$t187 = ($l2 === 4294967295);
if ($t187) { break 1; }
$l5 = ($l1 + $l2) & 0xFFFFFFFF;
$t188 = ($l5 === 0);
if ($t188) { break 1; }
$t189 = $l5; if ($t189 + 1 > $__hbN) __oob($t189);
$t190 = ((ord($__hbM[$t189])) === 0);
if ($t190) { break 2; }
} while (false);
$t191 = $l3 + 16; if ($t191 + 4 > $__hbN) __oob($t191);
$t192 = $l0 + 8; $t193 = unpack('V', $__hbM, $t191)[1]; if ($t192 + 4 > $__hbN) __oob($t192);
$__hbM[$t192] = chr($t193 & 255); $__hbM[$t192 + 1] = chr(($t193 >> 8) & 255); $__hbM[$t192 + 2] = chr(($t193 >> 16) & 255); $__hbM[$t192 + 3] = chr(($t193 >> 24) & 255);
$t194 = $l3 + 8; if ($t194 + 8 > $__hbN) __oob($t194);
$t195 = $l0; $t196 = unpack('P', $__hbM, $t194)[1]; if ($t195 + 8 > $__hbN) __oob($t195);
__st64($__hbM, $t195, $t196);
f1486(($l3 + 64) & 0xFFFFFFFF);
break 7;
} while (false);
$t197 = $l3 + 16; $t198 = $l2; if ($t197 + 4 > $__hbN) __oob($t197);
$__hbM[$t197] = chr($t198 & 255); $__hbM[$t197 + 1] = chr(($t198 >> 8) & 255); $__hbM[$t197 + 2] = chr(($t198 >> 16) & 255); $__hbM[$t197 + 3] = chr(($t198 >> 24) & 255);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2988(1095156);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t199 = $l6; if ($t199 + 4 > $__hbN) __oob($t199);
$l5 = unpack('V', $__hbM, $t199)[1];
do {
while (true) {
$t200 = ($l5 === 0);
if ($t200) { break 2; }
do {
$t201 = ($l2 === 0);
if ($t201) { break 1; }
$l1 = __divu($l5, $l2);
f133(($l3 + 8) & 0xFFFFFFFF, ($l5 - (__mul32($l1, $l2))) & 0xFFFFFFFF);
$l5 = $l1;
continue 2;
} while (false);
break;
}
f2996(1095364);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1473(($l3 + 32) & 0xFFFFFFFF);
$t202 = $l3 + 16; if ($t202 + 4 > $__hbN) __oob($t202);
$t203 = $l0 + 8; $t204 = unpack('V', $__hbM, $t202)[1]; if ($t203 + 4 > $__hbN) __oob($t203);
$__hbM[$t203] = chr($t204 & 255); $__hbM[$t203 + 1] = chr(($t204 >> 8) & 255); $__hbM[$t203 + 2] = chr(($t204 >> 16) & 255); $__hbM[$t203 + 3] = chr(($t204 >> 24) & 255);
$t205 = $l3 + 8; if ($t205 + 8 > $__hbN) __oob($t205);
$t206 = $l0; $t207 = unpack('P', $__hbM, $t205)[1]; if ($t206 + 8 > $__hbN) __oob($t206);
__st64($__hbM, $t206, $t207);
break 3;
} while (false);
$t208 = $l4; if ($t208 + 4 > $__hbN) __oob($t208);
$l2 = unpack('V', $__hbM, $t208)[1];
do {
while (true) {
$t209 = ($l2 === 0);
if ($t209) { break 2; }
$l5 = __divu($l2, 10);
f133(($l3 + 8) & 0xFFFFFFFF, ($l2 - (__mul32($l5, 10))) & 0xFFFFFFFF);
$l2 = $l5;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1473(($l3 + 32) & 0xFFFFFFFF);
$t210 = $l3 + 16; if ($t210 + 4 > $__hbN) __oob($t210);
$t211 = $l0 + 8; $t212 = unpack('V', $__hbM, $t210)[1]; if ($t211 + 4 > $__hbN) __oob($t211);
$__hbM[$t211] = chr($t212 & 255); $__hbM[$t211 + 1] = chr(($t212 >> 8) & 255); $__hbM[$t211 + 2] = chr(($t212 >> 16) & 255); $__hbM[$t211 + 3] = chr(($t212 >> 24) & 255);
$t213 = $l3 + 8; if ($t213 + 8 > $__hbN) __oob($t213);
$t214 = $l0; $t215 = unpack('P', $__hbM, $t213)[1]; if ($t214 + 8 > $__hbN) __oob($t214);
__st64($__hbM, $t214, $t215);
break 2;
} while (false);
$t216 = f1543(1, 1);
$l2 = $t216;
$t217 = $l0 + 8; $t218 = 1; if ($t217 + 4 > $__hbN) __oob($t217);
$__hbM[$t217] = chr($t218 & 255); $__hbM[$t217 + 1] = chr(($t218 >> 8) & 255); $__hbM[$t217 + 2] = chr(($t218 >> 16) & 255); $__hbM[$t217 + 3] = chr(($t218 >> 24) & 255);
$t219 = $l0 + 4; $t220 = $l2; if ($t219 + 4 > $__hbN) __oob($t219);
$__hbM[$t219] = chr($t220 & 255); $__hbM[$t219 + 1] = chr(($t220 >> 8) & 255); $__hbM[$t219 + 2] = chr(($t220 >> 16) & 255); $__hbM[$t219 + 3] = chr(($t220 >> 24) & 255);
$t221 = $l0; $t222 = 1; if ($t221 + 4 > $__hbN) __oob($t221);
$__hbM[$t221] = chr($t222 & 255); $__hbM[$t221 + 1] = chr(($t222 >> 8) & 255); $__hbM[$t221 + 2] = chr(($t222 >> 16) & 255); $__hbM[$t221 + 3] = chr(($t222 >> 24) & 255);
$t223 = $l2; $t224 = 0; if ($t223 + 1 > $__hbN) __oob($t223);
$__hbM[$t223] = chr($t224 & 255);
} while (false);
$__hbG0 = ($l3 + 80) & 0xFFFFFFFF;
}

function f1587($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
f1541(($l3 + 24) & 0xFFFFFFFF, $l1);
$t1 = $l3 + 28; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$t2 = $l3 + 24; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
do {
$t3 = ($l2 < 65536);
if ($t3) { break 1; }
$l6 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$l7 = ($l5 + 4294967292) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
$t4 = ($l6 === 0);
if ($t4) { break 4; }
$l5 = ($l7 + $l6) & 0xFFFFFFFF;
$t5 = $l5; if ($t5 + 4 > $__hbN) __oob($t5);
f1596(($l3 + 16) & 0xFFFFFFFF, $l4, unpack('V', $__hbM, $t5)[1], $l2);
$t6 = $l3 + 20; if ($t6 + 4 > $__hbN) __oob($t6);
$l4 = unpack('V', $__hbM, $t6)[1];
$t7 = $l3 + 16; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l5; $t9 = unpack('V', $__hbM, $t7)[1]; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$l7 = ($l5 + 4294967292) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
$t10 = ($l6 === 0);
if ($t10) { break 3; }
$l5 = ($l7 + $l6) & 0xFFFFFFFF;
$t11 = $l5; if ($t11 + 4 > $__hbN) __oob($t11);
f1597(($l3 + 8) & 0xFFFFFFFF, $l4, unpack('V', $__hbM, $t11)[1], $l2);
$t12 = $l3 + 12; if ($t12 + 4 > $__hbN) __oob($t12);
$l4 = unpack('V', $__hbM, $t12)[1];
$t13 = $l3 + 8; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l5; $t15 = unpack('V', $__hbM, $t13)[1]; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2957(1095556, 51, 1095728);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1529($l1);
$t16 = $l0 + 12; $t17 = $l4; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 8; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l0 + 8; $t20 = unpack('V', $__hbM, $t18)[1]; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l1; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l0; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
}

