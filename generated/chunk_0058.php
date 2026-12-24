<?php
namespace AstroPHP\Internal\Generated;
function f1576($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l3 = ord($__astroPHP_M[$t0]);
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l2 + 24; $t3 = unpack('V', $__astroPHP_M, $t1)[1]; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l1; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$t5 = $l2 + 16; $t6 = unpack('P', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
__st64($__astroPHP_M, $t5, $t6);
f1516(($l2 + 16) & 0xFFFFFFFF, 2);
$t7 = $l2 + 24; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l2 + 8; $t9 = unpack('V', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 16; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$t11 = $l2; $t12 = unpack('P', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
f1561($l0, $l3, $l2);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1577($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l4 = ord($__astroPHP_M[$t0]);
$t1 = ($l4 !== 1);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 8; $t4 = unpack('P', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
__st64($__astroPHP_M, $t3, $t4);
$t5 = $l1; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l0; $t7 = unpack('P', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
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
$t8 = $l1 + 12; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l5 = ord($__astroPHP_M[$t8]);
$t9 = $l5;
if ($t9 === 0) { break 2; } elseif ($t9 === 1) { break 1; } elseif ($t9 === 2) { break 3; } else { break 2; }
} while (false);
$t10 = $l2 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l0 + 8; $t12 = unpack('V', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l2; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l0; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l2 + 13; if ($t16 < 0 || $t16 + 2 > $__astroPHP_N) __oob($t16);
$t17 = $l0 + 13; $t18 = (ord($__astroPHP_M[$t16]) | (ord($__astroPHP_M[$t16 + 1]) << 8)); if ($t17 < 0 || $t17 + 2 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255);
$t19 = $l2 + 15; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$t20 = $l0 + 15; $t21 = ord($__astroPHP_M[$t19]); if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255);
$t22 = $l0 + 12; $t23 = (2 - $l4) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255);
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
$t28 = $l1 + 8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l3 + 24; $t30 = unpack('V', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l1; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$t32 = $l3 + 16; $t33 = unpack('P', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
$t34 = $l2 + 8; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l3 + 40; $t36 = unpack('V', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l2; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$t38 = $l3 + 32; $t39 = unpack('P', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
f1511(($l3 + 4) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
f1561($l0, $l5, ($l3 + 4) & 0xFFFFFFFF);
break 5;
} while (false);
$t40 = $l2 + 8; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = $l3 + 24; $t42 = unpack('V', $__astroPHP_M, $t40)[1]; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
$t44 = $l3 + 16; $t45 = unpack('P', $__astroPHP_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
__st64($__astroPHP_M, $t44, $t45);
$t46 = $l1 + 8; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = $l3 + 40; $t48 = unpack('V', $__astroPHP_M, $t46)[1]; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l1; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$t50 = $l3 + 32; $t51 = unpack('P', $__astroPHP_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
__st64($__astroPHP_M, $t50, $t51);
f1556(($l3 + 4) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
f1561($l0, (2 - $l5) & 0xFFFFFFFF, ($l3 + 4) & 0xFFFFFFFF);
break 4;
} while (false);
$t52 = 0 + 1091000; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
$t53 = $l0 + 8; $t54 = unpack('P', $__astroPHP_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
__st64($__astroPHP_M, $t53, $t54);
$t55 = 0 + 1090992; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
$t56 = $l0; $t57 = unpack('P', $__astroPHP_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
__st64($__astroPHP_M, $t56, $t57);
f1473($l2);
break 2;
} while (false);
$t58 = $l1 + 8; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = $l3 + 24; $t60 = unpack('V', $__astroPHP_M, $t58)[1]; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l1; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
$t62 = $l3 + 16; $t63 = unpack('P', $__astroPHP_M, $t61)[1]; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
__st64($__astroPHP_M, $t62, $t63);
$t64 = $l2 + 8; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = $l3 + 40; $t66 = unpack('V', $__astroPHP_M, $t64)[1]; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l2; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
$t68 = $l3 + 32; $t69 = unpack('P', $__astroPHP_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
__st64($__astroPHP_M, $t68, $t69);
f1556(($l3 + 4) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
f1561($l0, $l5, ($l3 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
f1473($l1);
} while (false);
$__astroPHP_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1578($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l4 = ord($__astroPHP_M[$t0]);
$t1 = ($l4 !== 1);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 8; $t4 = unpack('P', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
__st64($__astroPHP_M, $t3, $t4);
$t5 = $l1; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l0; $t7 = unpack('P', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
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
$t8 = $l1 + 12; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l5 = ord($__astroPHP_M[$t8]);
$t9 = $l5;
if ($t9 === 0) { break 2; } elseif ($t9 === 1) { break 1; } elseif ($t9 === 2) { break 3; } else { break 2; }
} while (false);
f1604($l3, $l2);
$t10 = $l3; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$t11 = $l0; $t12 = unpack('P', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$t13 = $l3 + 12; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = $l3 + 12; $t15 = (2 - (ord($__astroPHP_M[$t13]))) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255);
$t16 = $l3 + 8; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l0 + 8; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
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
$t23 = $l1 + 8; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l3 + 8; $t25 = unpack('V', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l1; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$t27 = $l3; $t28 = unpack('P', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
__st64($__astroPHP_M, $t27, $t28);
f1513($l3, $l2);
$t29 = $l3 + 8; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l3 + 24; $t31 = unpack('V', $__astroPHP_M, $t29)[1]; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l3; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$t33 = $l3 + 16; $t34 = unpack('P', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
__st64($__astroPHP_M, $t33, $t34);
f1561($l0, $l5, ($l3 + 16) & 0xFFFFFFFF);
break 5;
} while (false);
$t35 = $l1 + 8; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = $l3 + 8; $t37 = unpack('V', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l1; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$t39 = $l3; $t40 = unpack('P', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
f1552(($l3 + 16) & 0xFFFFFFFF, $l2, $l3);
f1561($l0, (2 - $l5) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF);
break 4;
} while (false);
$t41 = 0 + 1091000; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$t42 = $l0 + 8; $t43 = unpack('P', $__astroPHP_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
$t44 = 0 + 1090992; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$t45 = $l0; $t46 = unpack('P', $__astroPHP_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
__st64($__astroPHP_M, $t45, $t46);
break 2;
} while (false);
$t47 = $l1 + 8; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = $l3 + 8; $t49 = unpack('V', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l1; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$t51 = $l3; $t52 = unpack('P', $__astroPHP_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
__st64($__astroPHP_M, $t51, $t52);
f1560($l3, $l2);
$t53 = $l3 + 8; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l3 + 24; $t55 = unpack('V', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l3; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
$t57 = $l3 + 16; $t58 = unpack('P', $__astroPHP_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
__st64($__astroPHP_M, $t57, $t58);
f1561($l0, $l5, ($l3 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
f1473($l1);
} while (false);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1579($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = f1490($l1, 1);
$l3 = $t0;
f1514(($l2 + 4) & 0xFFFFFFFF, $l1);
do {
$t1 = ($l3 === 0);
if ($t1) { break 1; }
f1608(($l2 + 4) & 0xFFFFFFFF, 1);
} while (false);
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l2 + 24; $t4 = unpack('V', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l2 + 16; $t7 = unpack('P', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
$t8 = $l1 + 12; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
f1561($l0, ord($__astroPHP_M[$t8]), ($l2 + 16) & 0xFFFFFFFF);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1580($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
do {
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l4 = ord($__astroPHP_M[$t0]);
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
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l5 = ord($__astroPHP_M[$t2]);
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
$t8 = $l2 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l3 + 24; $t10 = unpack('V', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l3 + 16; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
f1513(($l3 + 16) & 0xFFFFFFFF, $l1);
$t14 = $l3 + 24; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l3 + 8; $t16 = unpack('V', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l3 + 16; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l3; $t19 = unpack('P', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
break 4;
} while (false);
$t20 = $l2 + 8; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l3 + 24; $t22 = unpack('V', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l2; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l3 + 16; $t25 = unpack('P', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
f1560(($l3 + 16) & 0xFFFFFFFF, $l1);
$t26 = $l3 + 24; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = $l3 + 8; $t28 = unpack('V', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l3 + 16; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$t30 = $l3; $t31 = unpack('P', $__astroPHP_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
f1561($l0, (2 - $l5) & 0xFFFFFFFF, $l3);
break 6;
} while (false);
$t32 = 0 + 1091000; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$t33 = $l0 + 8; $t34 = unpack('P', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
__st64($__astroPHP_M, $t33, $t34);
$t35 = 0 + 1090992; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$t36 = $l0; $t37 = unpack('P', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
break 4;
} while (false);
$t38 = $l2 + 8; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = $l3 + 24; $t40 = unpack('V', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l2; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$t42 = $l3 + 16; $t43 = unpack('P', $__astroPHP_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
f1552($l3, $l1, ($l3 + 16) & 0xFFFFFFFF);
} while (false);
f1561($l0, $l5, $l3);
break 3;
} while (false);
$t44 = $l2 + 8; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = $l0 + 8; $t46 = unpack('V', $__astroPHP_M, $t44)[1]; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l2; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$t48 = $l0; $t49 = unpack('P', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
__st64($__astroPHP_M, $t48, $t49);
$t50 = $l2 + 13; if ($t50 < 0 || $t50 + 2 > $__astroPHP_N) __oob($t50);
$t51 = $l0 + 13; $t52 = (ord($__astroPHP_M[$t50]) | (ord($__astroPHP_M[$t50 + 1]) << 8)); if ($t51 < 0 || $t51 + 2 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255);
$t53 = $l2 + 15; if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$t54 = $l0 + 15; $t55 = ord($__astroPHP_M[$t53]); if ($t54 < 0 || $t54 + 1 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255);
$t56 = $l0 + 12; $t57 = (2 - $l4) & 0xFFFFFFFF; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255);
break 2;
} while (false);
f1473($l2);
} while (false);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1581($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l4 = ord($__astroPHP_M[$t0]);
$t1 = ($l4 !== 1);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 8; $t4 = unpack('P', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
__st64($__astroPHP_M, $t3, $t4);
$t5 = $l1; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l0; $t7 = unpack('P', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
$t8 = $l1 + 12; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l5 = ord($__astroPHP_M[$t8]);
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
$t12 = $l1 + 8; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l3 + 24; $t14 = unpack('V', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l1; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l3 + 16; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
f1513(($l3 + 16) & 0xFFFFFFFF, $l2);
$t18 = $l3 + 24; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l3 + 8; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l3 + 16; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l3; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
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
$t26 = $l1 + 8; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = $l3 + 24; $t28 = unpack('V', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l1; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$t30 = $l3 + 16; $t31 = unpack('P', $__astroPHP_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
f1552($l3, $l2, ($l3 + 16) & 0xFFFFFFFF);
f1561($l0, $l4, $l3);
break 4;
} while (false);
$t32 = 0 + 1091000; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$t33 = $l0 + 8; $t34 = unpack('P', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
__st64($__astroPHP_M, $t33, $t34);
$t35 = 0 + 1090992; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$t36 = $l0; $t37 = unpack('P', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
break 2;
} while (false);
$t38 = $l1 + 8; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = $l3 + 24; $t40 = unpack('V', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l1; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$t42 = $l3 + 16; $t43 = unpack('P', $__astroPHP_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
f1560(($l3 + 16) & 0xFFFFFFFF, $l2);
$t44 = $l3 + 24; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = $l3 + 8; $t46 = unpack('V', $__astroPHP_M, $t44)[1]; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l3 + 16; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$t48 = $l3; $t49 = unpack('P', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
__st64($__astroPHP_M, $t48, $t49);
f1561($l0, $l5, $l3);
break 2;
} while (false);
f1473($l1);
} while (false);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1582($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
f1534(($l4 + 8) & 0xFFFFFFFF, $l0, $l1, $l3, 1092068);
$t0 = $l4 + 20; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l4 + 16; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l6 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l4 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l4 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
f1506(($l4 + 8) & 0xFFFFFFFF, $l1, ($l1 + (((unpack('V', $__astroPHP_M, $t3)[1]) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l2, $l3);
$l2 = 0;
$t4 = $l4 + 28; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l4 + 24; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l0 = unpack('V', $__astroPHP_M, $t5)[1];
$l1 = ($l3 - $l0) & 0xFFFFFFFF;
$l1 = (($l1 > $l3)) ? 0 : $l1;
$l3 = ($l0 << (2 & 31)) & 0xFFFFFFFF;
$t6 = $l4 + 16; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l7 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l4 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l8 = unpack('V', $__astroPHP_M, $t7)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t8 = ($l1 === 0);
if ($t8) { break 2; }
$l0 = ($l8 + $l3) & 0xFFFFFFFF;
$t9 = (($l7 + $l3) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l9 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l0; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l0;
$l0 = ($l9 + (unpack('V', $__astroPHP_M, $t10)[1])) & 0xFFFFFFFF;
$l2 = ($l0 + ($l2 & 255)) & 0xFFFFFFFF;
$t12 = $t11; $t13 = $l2; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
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
\AstroPHP\Internal\Budget::tick();
do {
$t15 = $l3;
if ($t15) { break 1; }
$l0 = 1;
break 3;
} while (false);
$t16 = $l6; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l1 = ((unpack('V', $__astroPHP_M, $t16)[1]) + 1) & 0xFFFFFFFF;
$t17 = $l6; $t18 = $l1; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$l3 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l6 = ($l6 + 4) & 0xFFFFFFFF;
$t19 = ($l1 === 0);
if ($t19) { continue 1; }
break;
}
} while (false);
$__astroPHP_G0 = ($l4 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1583($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$l6 = ((($l1 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t1 = ($l6 === 0);
if ($t1) { break 1; }
$t2 = $l6; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = unpack('V', $__astroPHP_M, $t2)[1];
if ($t3) { break 1; }
$l6 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
$l7 = ($l1 + 4294967292) & 0xFFFFFFFF;
$l8 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t4 = $l6;
if ($t4) { break 1; }
$l2 = 0;
break 3;
} while (false);
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l9 = ($l7 + $l6) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
$t5 = $l9; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = ((unpack('V', $__astroPHP_M, $t5)[1]) === 0);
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
f2958(0, $l6, $l2, 1091544);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t8 = ($l4 === 0);
if ($t8) { break 1; }
$l6 = ((($l3 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t9 = ($l6 === 0);
if ($t9) { break 1; }
$t10 = $l6; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = unpack('V', $__astroPHP_M, $t10)[1];
if ($t11) { break 1; }
$l6 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$l7 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l8 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t12 = $l6;
if ($t12) { break 1; }
$l4 = 0;
break 3;
} while (false);
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l9 = ($l7 + $l6) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967292) & 0xFFFFFFFF;
$t13 = $l9; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = ((unpack('V', $__astroPHP_M, $t13)[1]) === 0);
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
f2958(0, $l6, $l4, 1091560);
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
$t18 = $l5 + 24; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l5 + 28; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
f1564(unpack('V', $__astroPHP_M, $t18)[1], unpack('V', $__astroPHP_M, $t19)[1], $l1, $l2);
f1562(($l0 + 4) & 0xFFFFFFFF, ($l5 + 20) & 0xFFFFFFFF);
$t20 = $l0; $t21 = 0; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255);
break 3;
} while (false);
$t22 = $l0; $t23 = 1; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255);
$t24 = 0 + 1090848; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = $l0 + 4; $t26 = unpack('P', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$t27 = 0 + 1090856; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l0 + 12; $t29 = unpack('V', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
break 2;
} while (false);
f1518(($l5 + 8) & 0xFFFFFFFF, $l1, $l2);
$t30 = $l5 + 12; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = $l5 + 16; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
f1564(unpack('V', $__astroPHP_M, $t30)[1], unpack('V', $__astroPHP_M, $t31)[1], $l3, $l4);
f1562(($l0 + 4) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF);
$t32 = $l0; $t33 = 2; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
} while (false);
$__astroPHP_G0 = ($l5 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1584($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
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
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1585($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0; $t1 = 17179869188; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
__st64($__astroPHP_M, $t0, $t1);
$t2 = $l1 + 12; $t3 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
f1607(($l1 + 12) & 0xFFFFFFFF);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1586($l0, $l1, $l2) {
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
$l11 = 0.0;
$l12 = 0;
$l3 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = unpack('V', $__astroPHP_M, $t2)[1];
if ($t3) { break 2; }
break 3;
} while (false);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) !== 1);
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
$t11 = $l3 + 20; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ((unpack('V', $__astroPHP_M, $t11)[1]) === 4294967295);
if ($t12) { break 1; }
$t13 = $l3 + 28; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l2 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = ($l2 > 31);
if ($t14) { break 2; }
} while (false);
$t15 = $l3 + 28; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l3 + 40; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l3 + 20; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l3 + 32; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$l4 = ($l3 + 40) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
$t21 = $l3 + 32; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ((unpack('V', $__astroPHP_M, $t21)[1]) === 4294967295);
if ($t22) { break 1; }
$t23 = $l3 + 40; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l2 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = ($l2 > 1);
if ($t24) { break 3; }
$t25 = ($l2 === 0);
if ($t25) { break 2; }
$t26 = $l3 + 36; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l4 = unpack('V', $__astroPHP_M, $t26)[1];
break 11;
} while (false);
$t27 = $l3 + 36; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = unpack('V', $__astroPHP_M, $t27)[1];
if ($t28) { break 10; }
} while (false);
f2967(0, 0, 1091892);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t29 = $l3 + 40; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l3 + 72; $t31 = unpack('V', $__astroPHP_M, $t29)[1]; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l3 + 32; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$t33 = $l3 + 64; $t34 = unpack('P', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
__st64($__astroPHP_M, $t33, $t34);
f1587(($l3 + 48) & 0xFFFFFFFF, ($l3 + 64) & 0xFFFFFFFF, 10000);
$t35 = $l3 + 56; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = $l3 + 72; $t37 = unpack('V', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l3 + 48; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$t39 = $l3 + 64; $t40 = unpack('P', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$t41 = $l3 + 60; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l5 = unpack('V', $__astroPHP_M, $t41)[1];
$l2 = 4;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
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
$t43 = $l3 + 72; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = $l3 + 40; $t45 = unpack('V', $__astroPHP_M, $t43)[1]; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l3 + 64; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
$t47 = $l3 + 32; $t48 = unpack('P', $__astroPHP_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
__st64($__astroPHP_M, $t47, $t48);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1530(($l3 + 64) & 0xFFFFFFFF);
$t49 = $l3 + 56; $t50 = 17179879184; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
__st64($__astroPHP_M, $t49, $t50);
$t51 = $l3 + 48; $t52 = 8589934591; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
__st64($__astroPHP_M, $t51, $t52);
$l6 = (($l2 >> (1 & 31)) + 1) & 0xFFFFFFFF;
f1540(($l3 + 64) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
while (true) {
\AstroPHP\Internal\Budget::tick();
$t53 = $l3 + 72; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l1 = unpack('V', $__astroPHP_M, $t53)[1];
$t54 = ($l1 === 0);
if ($t54) { break 3; }
$t55 = $l3 + 68; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l7 = unpack('V', $__astroPHP_M, $t55)[1];
$l5 = ($l7 + (($l1 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l2 = ($l5 + 4294967280) & 0xFFFFFFFF;
$t56 = ($l2 === 0);
if ($t56) { break 3; }
do {
do {
$t57 = $l2; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = ((unpack('V', $__astroPHP_M, $t57)[1]) === 4294967295);
if ($t58) { break 1; }
$t59 = (($l5 + 4294967288) & 0xFFFFFFFF); if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l4 = unpack('V', $__astroPHP_M, $t59)[1];
break 2;
} while (false);
$t60 = (($l5 + 4294967284) & 0xFFFFFFFF); if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l4 = unpack('V', $__astroPHP_M, $t60)[1];
} while (false);
do {
$t61 = ($l4 > $l6);
if ($t61) { break 1; }
f1509(($l3 + 48) & 0xFFFFFFFF, $l2, $l2);
$t62 = (($l5 + 4294967292) & 0xFFFFFFFF); if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$t63 = $l3 + 60; $t64 = ((unpack('V', $__astroPHP_M, $t62)[1]) << (1 & 31)) & 0xFFFFFFFF; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
f1540(($l3 + 64) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
$t65 = $l3 + 28; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = $l3 + 56; $t67 = unpack('V', $__astroPHP_M, $t65)[1]; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l3 + 20; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
$t69 = $l3 + 48; $t70 = unpack('P', $__astroPHP_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
__st64($__astroPHP_M, $t69, $t70);
f1588(($l3 + 48) & 0xFFFFFFFF, 10000, 4, $l7, $l1, ($l1 + 4294967295) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, 10);
$t71 = $l3 + 16; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l2 = ((unpack('V', $__astroPHP_M, $t71)[1]) + 4294967295) & 0xFFFFFFFF;
$t72 = $l3 + 12; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l1 = unpack('V', $__astroPHP_M, $t72)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t73 = ($l2 === 4294967295);
if ($t73) { break 1; }
$l5 = ($l1 + $l2) & 0xFFFFFFFF;
$t74 = ($l5 === 0);
if ($t74) { break 1; }
$t75 = $l5; if ($t75 < 0 || $t75 + 1 > $__astroPHP_N) __oob($t75);
$t76 = ((ord($__astroPHP_M[$t75])) === 0);
if ($t76) { break 2; }
} while (false);
$t77 = $l3 + 16; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$t78 = $l0 + 8; $t79 = unpack('V', $__astroPHP_M, $t77)[1]; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l3 + 8; if ($t80 < 0 || $t80 + 8 > $__astroPHP_N) __oob($t80);
$t81 = $l0; $t82 = unpack('P', $__astroPHP_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
__st64($__astroPHP_M, $t81, $t82);
f1486(($l3 + 64) & 0xFFFFFFFF);
break 10;
} while (false);
$t83 = $l3 + 16; $t84 = $l2; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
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
$t90 = $l5 + 1094364; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l8 = unpack('V', $__astroPHP_M, $t90)[1];
$t91 = $l5 + 1094360; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l7 = unpack('V', $__astroPHP_M, $t91)[1];
do {
$t92 = $l3 + 20; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$t93 = ((unpack('V', $__astroPHP_M, $t92)[1]) === 4294967295);
if ($t93) { break 1; }
$t94 = $l3 + 28; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l5 = unpack('V', $__astroPHP_M, $t94)[1];
$t95 = ($l5 > 31);
if ($t95) { break 5; }
} while (false);
$t96 = $l3 + 28; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$t97 = $l3 + 40; $t98 = unpack('V', $__astroPHP_M, $t96)[1]; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroPHP_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroPHP_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l3 + 20; if ($t99 < 0 || $t99 + 8 > $__astroPHP_N) __oob($t99);
$t100 = $l3 + 32; $t101 = unpack('P', $__astroPHP_M, $t99)[1]; if ($t100 < 0 || $t100 + 8 > $__astroPHP_N) __oob($t100);
__st64($__astroPHP_M, $t100, $t101);
$l6 = ($l3 + 40) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
$t102 = $l3 + 32; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$t103 = ((unpack('V', $__astroPHP_M, $t102)[1]) === 4294967295);
if ($t103) { break 1; }
$t104 = $l3 + 40; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$l5 = unpack('V', $__astroPHP_M, $t104)[1];
$t105 = ($l5 > 1);
if ($t105) { break 3; }
$t106 = ($l5 === 0);
if ($t106) { break 2; }
$t107 = $l3 + 36; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$l6 = unpack('V', $__astroPHP_M, $t107)[1];
break 9;
} while (false);
$t108 = $l3 + 36; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$t109 = unpack('V', $__astroPHP_M, $t108)[1];
if ($t109) { break 8; }
} while (false);
f2967(0, 0, 1091892);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t110 = $l3 + 40; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$t111 = $l3 + 72; $t112 = unpack('V', $__astroPHP_M, $t110)[1]; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$__astroPHP_M[$t111] = chr($t112 & 255); $__astroPHP_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroPHP_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroPHP_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l3 + 32; if ($t113 < 0 || $t113 + 8 > $__astroPHP_N) __oob($t113);
$t114 = $l3 + 64; $t115 = unpack('P', $__astroPHP_M, $t113)[1]; if ($t114 < 0 || $t114 + 8 > $__astroPHP_N) __oob($t114);
__st64($__astroPHP_M, $t114, $t115);
f1587(($l3 + 48) & 0xFFFFFFFF, ($l3 + 64) & 0xFFFFFFFF, $l7);
$t116 = $l3 + 56; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$t117 = $l3 + 72; $t118 = unpack('V', $__astroPHP_M, $t116)[1]; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255); $__astroPHP_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroPHP_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroPHP_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l3 + 48; if ($t119 < 0 || $t119 + 8 > $__astroPHP_N) __oob($t119);
$t120 = $l3 + 64; $t121 = unpack('P', $__astroPHP_M, $t119)[1]; if ($t120 < 0 || $t120 + 8 > $__astroPHP_N) __oob($t120);
__st64($__astroPHP_M, $t120, $t121);
$t122 = $l3 + 60; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$l1 = unpack('V', $__astroPHP_M, $t122)[1];
$l5 = $l8;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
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
f2996(1091924);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t125 = $l3 + 72; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$t126 = $l3 + 40; $t127 = unpack('V', $__astroPHP_M, $t125)[1]; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255); $__astroPHP_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroPHP_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroPHP_M[$t126 + 3] = chr(($t127 >> 24) & 255);
$t128 = $l3 + 64; if ($t128 < 0 || $t128 + 8 > $__astroPHP_N) __oob($t128);
$t129 = $l3 + 32; $t130 = unpack('P', $__astroPHP_M, $t128)[1]; if ($t129 < 0 || $t129 + 8 > $__astroPHP_N) __oob($t129);
__st64($__astroPHP_M, $t129, $t130);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l2, 257, 1091716);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2988(1091700);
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
$t134 = $l3 + 64; $t135 = $t133; if ($t134 < 0 || $t134 + 8 > $__astroPHP_N) __oob($t134);
__st64($__astroPHP_M, $t134, $t135);
$t136 = $l3 + 48; $t137 = $l5; if ($t136 < 0 || $t136 + 8 > $__astroPHP_N) __oob($t136);
__st64($__astroPHP_M, $t136, $t137);
$t138 = f1589(($l3 + 64) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
$l12 = $t138;
f1531(($l3 + 48) & 0xFFFFFFFF, (__ltu64($l12, 4294967296)) ? (($l12 & 0xFFFFFFFF)) : 4294967295);
f1541($l3, $l1);
$l7 = ((4294967295 << ($l5 & 31)) & 0xFFFFFFFF) ^ 4294967295;
$t139 = $l3; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$l8 = unpack('V', $__astroPHP_M, $t139)[1];
$t140 = $l3 + 4; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$l9 = ($l8 + (((unpack('V', $__astroPHP_M, $t140)[1]) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l2 = 0;
$l1 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t141 = ($l8 === $l9);
if ($t141) { break 1; }
$t142 = $l8; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$l6 = unpack('V', $__astroPHP_M, $t142)[1];
$l1 = (($l6 << (($l2 & 255) & 31)) & 0xFFFFFFFF) | $l1;
$l2 = ($l2 + 32) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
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
$t145 = $l3 + 56; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$l2 = ((unpack('V', $__astroPHP_M, $t145)[1]) + 4294967295) & 0xFFFFFFFF;
$t146 = $l3 + 52; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$l1 = unpack('V', $__astroPHP_M, $t146)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t147 = ($l2 === 4294967295);
if ($t147) { break 2; }
$l5 = ($l1 + $l2) & 0xFFFFFFFF;
$t148 = ($l5 === 0);
if ($t148) { break 2; }
$t149 = $l5; if ($t149 < 0 || $t149 + 1 > $__astroPHP_N) __oob($t149);
$t150 = ord($__astroPHP_M[$t149]);
if ($t150) { break 2; }
$t151 = $l3 + 56; $t152 = $l2; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
$__astroPHP_M[$t151] = chr($t152 & 255); $__astroPHP_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroPHP_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroPHP_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t153 = $l3 + 56; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$t154 = $l0 + 8; $t155 = unpack('V', $__astroPHP_M, $t153)[1]; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$__astroPHP_M[$t154] = chr($t155 & 255); $__astroPHP_M[$t154 + 1] = chr(($t155 >> 8) & 255); $__astroPHP_M[$t154 + 2] = chr(($t155 >> 16) & 255); $__astroPHP_M[$t154 + 3] = chr(($t155 >> 24) & 255);
$t156 = $l3 + 48; if ($t156 < 0 || $t156 + 8 > $__astroPHP_N) __oob($t156);
$t157 = $l0; $t158 = unpack('P', $__astroPHP_M, $t156)[1]; if ($t157 < 0 || $t157 + 8 > $__astroPHP_N) __oob($t157);
__st64($__astroPHP_M, $t157, $t158);
break 8;
} while (false);
$l8 = ($l8 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2996(1091684);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1530(($l3 + 64) & 0xFFFFFFFF);
$t159 = $l3 + 60; $t160 = $l8; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$__astroPHP_M[$t159] = chr($t160 & 255); $__astroPHP_M[$t159 + 1] = chr(($t160 >> 8) & 255); $__astroPHP_M[$t159 + 2] = chr(($t160 >> 16) & 255); $__astroPHP_M[$t159 + 3] = chr(($t160 >> 24) & 255);
$t161 = $l3 + 48; $t162 = 4294967295; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$__astroPHP_M[$t161] = chr($t162 & 255); $__astroPHP_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroPHP_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroPHP_M[$t161 + 3] = chr(($t162 >> 24) & 255);
$t163 = $l3 + 56; $t164 = $l7; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$__astroPHP_M[$t163] = chr($t164 & 255); $__astroPHP_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroPHP_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroPHP_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = $l3 + 52; $t166 = (int)(($l7 !== 0)); if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$__astroPHP_M[$t165] = chr($t166 & 255); $__astroPHP_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroPHP_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroPHP_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$l9 = (($l5 >> (1 & 31)) + 1) & 0xFFFFFFFF;
f1540(($l3 + 64) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t167 = $l3 + 72; if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
$l4 = unpack('V', $__astroPHP_M, $t167)[1];
$t168 = ($l4 === 0);
if ($t168) { break 2; }
$t169 = $l3 + 68; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$l10 = unpack('V', $__astroPHP_M, $t169)[1];
$l1 = ($l10 + (($l4 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = ($l1 + 4294967280) & 0xFFFFFFFF;
$t170 = ($l5 === 0);
if ($t170) { break 2; }
do {
do {
$t171 = $l5; if ($t171 < 0 || $t171 + 4 > $__astroPHP_N) __oob($t171);
$t172 = ((unpack('V', $__astroPHP_M, $t171)[1]) === 4294967295);
if ($t172) { break 1; }
$t173 = (($l1 + 4294967288) & 0xFFFFFFFF); if ($t173 < 0 || $t173 + 4 > $__astroPHP_N) __oob($t173);
$l6 = unpack('V', $__astroPHP_M, $t173)[1];
break 2;
} while (false);
$t174 = (($l1 + 4294967284) & 0xFFFFFFFF); if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$l6 = unpack('V', $__astroPHP_M, $t174)[1];
} while (false);
do {
$t175 = ($l6 > $l9);
if ($t175) { break 1; }
f1509(($l3 + 48) & 0xFFFFFFFF, $l5, $l5);
$t176 = (($l1 + 4294967292) & 0xFFFFFFFF); if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$t177 = $l3 + 60; $t178 = ((unpack('V', $__astroPHP_M, $t176)[1]) << (1 & 31)) & 0xFFFFFFFF; if ($t177 < 0 || $t177 + 4 > $__astroPHP_N) __oob($t177);
$__astroPHP_M[$t177] = chr($t178 & 255); $__astroPHP_M[$t177 + 1] = chr(($t178 >> 8) & 255); $__astroPHP_M[$t177 + 2] = chr(($t178 >> 16) & 255); $__astroPHP_M[$t177 + 3] = chr(($t178 >> 24) & 255);
f1540(($l3 + 64) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
$t179 = $l3 + 28; if ($t179 < 0 || $t179 + 4 > $__astroPHP_N) __oob($t179);
$t180 = $l3 + 56; $t181 = unpack('V', $__astroPHP_M, $t179)[1]; if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$__astroPHP_M[$t180] = chr($t181 & 255); $__astroPHP_M[$t180 + 1] = chr(($t181 >> 8) & 255); $__astroPHP_M[$t180 + 2] = chr(($t181 >> 16) & 255); $__astroPHP_M[$t180 + 3] = chr(($t181 >> 24) & 255);
$t182 = $l3 + 20; if ($t182 < 0 || $t182 + 8 > $__astroPHP_N) __oob($t182);
$t183 = $l3 + 48; $t184 = unpack('P', $__astroPHP_M, $t182)[1]; if ($t183 < 0 || $t183 + 8 > $__astroPHP_N) __oob($t183);
__st64($__astroPHP_M, $t183, $t184);
f1588(($l3 + 48) & 0xFFFFFFFF, $l7, $l8, $l10, $l4, ($l4 + 4294967295) & 0xFFFFFFFF, ($l3 + 8) & 0xFFFFFFFF, $l2);
$t185 = $l3 + 16; if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$l2 = ((unpack('V', $__astroPHP_M, $t185)[1]) + 4294967295) & 0xFFFFFFFF;
$t186 = $l3 + 12; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
$l1 = unpack('V', $__astroPHP_M, $t186)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t187 = ($l2 === 4294967295);
if ($t187) { break 1; }
$l5 = ($l1 + $l2) & 0xFFFFFFFF;
$t188 = ($l5 === 0);
if ($t188) { break 1; }
$t189 = $l5; if ($t189 < 0 || $t189 + 1 > $__astroPHP_N) __oob($t189);
$t190 = ((ord($__astroPHP_M[$t189])) === 0);
if ($t190) { break 2; }
} while (false);
$t191 = $l3 + 16; if ($t191 < 0 || $t191 + 4 > $__astroPHP_N) __oob($t191);
$t192 = $l0 + 8; $t193 = unpack('V', $__astroPHP_M, $t191)[1]; if ($t192 < 0 || $t192 + 4 > $__astroPHP_N) __oob($t192);
$__astroPHP_M[$t192] = chr($t193 & 255); $__astroPHP_M[$t192 + 1] = chr(($t193 >> 8) & 255); $__astroPHP_M[$t192 + 2] = chr(($t193 >> 16) & 255); $__astroPHP_M[$t192 + 3] = chr(($t193 >> 24) & 255);
$t194 = $l3 + 8; if ($t194 < 0 || $t194 + 8 > $__astroPHP_N) __oob($t194);
$t195 = $l0; $t196 = unpack('P', $__astroPHP_M, $t194)[1]; if ($t195 < 0 || $t195 + 8 > $__astroPHP_N) __oob($t195);
__st64($__astroPHP_M, $t195, $t196);
f1486(($l3 + 64) & 0xFFFFFFFF);
break 7;
} while (false);
$t197 = $l3 + 16; $t198 = $l2; if ($t197 < 0 || $t197 + 4 > $__astroPHP_N) __oob($t197);
$__astroPHP_M[$t197] = chr($t198 & 255); $__astroPHP_M[$t197 + 1] = chr(($t198 >> 8) & 255); $__astroPHP_M[$t197 + 2] = chr(($t198 >> 16) & 255); $__astroPHP_M[$t197 + 3] = chr(($t198 >> 24) & 255);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2988(1091700);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t199 = $l6; if ($t199 < 0 || $t199 + 4 > $__astroPHP_N) __oob($t199);
$l5 = unpack('V', $__astroPHP_M, $t199)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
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
f2996(1091908);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1473(($l3 + 32) & 0xFFFFFFFF);
$t202 = $l3 + 16; if ($t202 < 0 || $t202 + 4 > $__astroPHP_N) __oob($t202);
$t203 = $l0 + 8; $t204 = unpack('V', $__astroPHP_M, $t202)[1]; if ($t203 < 0 || $t203 + 4 > $__astroPHP_N) __oob($t203);
$__astroPHP_M[$t203] = chr($t204 & 255); $__astroPHP_M[$t203 + 1] = chr(($t204 >> 8) & 255); $__astroPHP_M[$t203 + 2] = chr(($t204 >> 16) & 255); $__astroPHP_M[$t203 + 3] = chr(($t204 >> 24) & 255);
$t205 = $l3 + 8; if ($t205 < 0 || $t205 + 8 > $__astroPHP_N) __oob($t205);
$t206 = $l0; $t207 = unpack('P', $__astroPHP_M, $t205)[1]; if ($t206 < 0 || $t206 + 8 > $__astroPHP_N) __oob($t206);
__st64($__astroPHP_M, $t206, $t207);
break 3;
} while (false);
$t208 = $l4; if ($t208 < 0 || $t208 + 4 > $__astroPHP_N) __oob($t208);
$l2 = unpack('V', $__astroPHP_M, $t208)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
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
$t210 = $l3 + 16; if ($t210 < 0 || $t210 + 4 > $__astroPHP_N) __oob($t210);
$t211 = $l0 + 8; $t212 = unpack('V', $__astroPHP_M, $t210)[1]; if ($t211 < 0 || $t211 + 4 > $__astroPHP_N) __oob($t211);
$__astroPHP_M[$t211] = chr($t212 & 255); $__astroPHP_M[$t211 + 1] = chr(($t212 >> 8) & 255); $__astroPHP_M[$t211 + 2] = chr(($t212 >> 16) & 255); $__astroPHP_M[$t211 + 3] = chr(($t212 >> 24) & 255);
$t213 = $l3 + 8; if ($t213 < 0 || $t213 + 8 > $__astroPHP_N) __oob($t213);
$t214 = $l0; $t215 = unpack('P', $__astroPHP_M, $t213)[1]; if ($t214 < 0 || $t214 + 8 > $__astroPHP_N) __oob($t214);
__st64($__astroPHP_M, $t214, $t215);
break 2;
} while (false);
$t216 = f1543(1, 1);
$l2 = $t216;
$t217 = $l0 + 8; $t218 = 1; if ($t217 < 0 || $t217 + 4 > $__astroPHP_N) __oob($t217);
$__astroPHP_M[$t217] = chr($t218 & 255); $__astroPHP_M[$t217 + 1] = chr(($t218 >> 8) & 255); $__astroPHP_M[$t217 + 2] = chr(($t218 >> 16) & 255); $__astroPHP_M[$t217 + 3] = chr(($t218 >> 24) & 255);
$t219 = $l0 + 4; $t220 = $l2; if ($t219 < 0 || $t219 + 4 > $__astroPHP_N) __oob($t219);
$__astroPHP_M[$t219] = chr($t220 & 255); $__astroPHP_M[$t219 + 1] = chr(($t220 >> 8) & 255); $__astroPHP_M[$t219 + 2] = chr(($t220 >> 16) & 255); $__astroPHP_M[$t219 + 3] = chr(($t220 >> 24) & 255);
$t221 = $l0; $t222 = 1; if ($t221 < 0 || $t221 + 4 > $__astroPHP_N) __oob($t221);
$__astroPHP_M[$t221] = chr($t222 & 255); $__astroPHP_M[$t221 + 1] = chr(($t222 >> 8) & 255); $__astroPHP_M[$t221 + 2] = chr(($t222 >> 16) & 255); $__astroPHP_M[$t221 + 3] = chr(($t222 >> 24) & 255);
$t223 = $l2; $t224 = 0; if ($t223 < 0 || $t223 + 1 > $__astroPHP_N) __oob($t223);
$__astroPHP_M[$t223] = chr($t224 & 255);
} while (false);
$__astroPHP_G0 = ($l3 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

