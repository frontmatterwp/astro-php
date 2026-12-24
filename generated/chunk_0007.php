<?php
namespace AstroValidation;
function f293($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__hbM, $__hbN;
global $__hbG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l7 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l7;
$t0 = $l7 + 28; $t1 = $l6; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$l6 = 0;
$t2 = $l7 + 40; $t3 = 0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l7 + 32; $t5 = 4; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$t6 = $l1 + 544; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l7 + 44; $t8 = unpack('V', $__hbM, $t6)[1]; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
do {
do {
do {
$t9 = $l1 + 296; if ($t9 + 1 > $__hbN) __oob($t9);
$l8 = ord($__hbM[$t9]);
$t10 = (($l2 & 255) === $l8);
if ($t10) { break 1; }
$t11 = ($l8 < 2);
if ($t11) { break 1; }
$t12 = $l1 + 312; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = unpack('V', $__hbM, $t12)[1];
if ($t13) { break 1; }
while (true) {
$t14 = f294(($l7 + 28) & 0xFFFFFFFF, $l1);
f286(($l7 + 32) & 0xFFFFFFFF, 0, $t14);
do {
do {
$l8 = $l2 & 255;
$t15 = $l1 + 296; if ($t15 + 8 > $__hbN) __oob($t15);
$l9 = ((unpack('P', $__hbM, $t15)[1]) & 0xFFFFFFFF);
$l6 = $l9 & 255;
$t16 = ($l8 === $l6);
if ($t16) { break 1; }
$t17 = ($l6 < 2);
if ($t17) { break 1; }
$t18 = $l1 + 312; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = ((unpack('V', $__hbM, $t18)[1]) === 0);
if ($t19) { break 2; }
} while (false);
$t20 = $l7 + 40; if ($t20 + 8 > $__hbN) __oob($t20);
$t21 = $l0 + 8; $t22 = unpack('P', $__hbM, $t20)[1]; if ($t21 + 8 > $__hbN) __oob($t21);
__st64($__hbM, $t21, $t22);
$t23 = $l7 + 32; if ($t23 + 8 > $__hbN) __oob($t23);
$t24 = $l0; $t25 = unpack('P', $__hbM, $t23)[1]; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
break 4;
} while (false);
do {
$t26 = (($l3 & 255) === $l6);
if ($t26) { break 1; }
f295(($l7 + 16) & 0xFFFFFFFF, $l2);
f295(($l7 + 8) & 0xFFFFFFFF, $l3);
f295($l7, $l9);
$t27 = $l7 + 16; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = $l7 + 20; if ($t28 + 4 > $__hbN) __oob($t28);
$t29 = $l7 + 8; if ($t29 + 4 > $__hbN) __oob($t29);
$t30 = $l7 + 12; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = $l7; if ($t31 + 4 > $__hbN) __oob($t31);
$t32 = $l7 + 4; if ($t32 + 4 > $__hbN) __oob($t32);
$t33 = $l1 + 288; if ($t33 + 8 > $__hbN) __oob($t33);
$l10 = unpack('P', $__hbM, $t33)[1];
$t34 = f296(unpack('V', $__hbM, $t27)[1], unpack('V', $__hbM, $t28)[1], unpack('V', $__hbM, $t29)[1], unpack('V', $__hbM, $t30)[1], unpack('V', $__hbM, $t31)[1], unpack('V', $__hbM, $t32)[1], ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF), $l4, $l5);
f267($l1, $t34);
$t35 = $l7 + 40; if ($t35 + 8 > $__hbN) __oob($t35);
$t36 = $l0 + 8; $t37 = unpack('P', $__hbM, $t35)[1]; if ($t36 + 8 > $__hbN) __oob($t36);
__st64($__hbM, $t36, $t37);
$t38 = $l7 + 32; if ($t38 + 8 > $__hbN) __oob($t38);
$t39 = $l0; $t40 = unpack('P', $__hbM, $t38)[1]; if ($t39 + 8 > $__hbN) __oob($t39);
__st64($__hbM, $t39, $t40);
break 4;
} while (false);
f297($l1, $l3);
$t41 = $l1 + 296; if ($t41 + 1 > $__hbN) __oob($t41);
$t42 = ($l8 !== (ord($__hbM[$t41])));
if ($t42) { continue 1; }
break;
}
$t43 = $l7 + 32; if ($t43 + 8 > $__hbN) __oob($t43);
$t44 = $l0; $t45 = unpack('P', $__hbM, $t43)[1]; if ($t44 + 8 > $__hbN) __oob($t44);
__st64($__hbM, $t44, $t45);
$t46 = $l7 + 40; if ($t46 + 8 > $__hbN) __oob($t46);
$t47 = $l0 + 8; $t48 = unpack('P', $__hbM, $t46)[1]; if ($t47 + 8 > $__hbN) __oob($t47);
__st64($__hbM, $t47, $t48);
$t49 = $l0 + 16; $t50 = 1; if ($t49 + 4 > $__hbN) __oob($t49);
$__hbM[$t49] = chr($t50 & 255); $__hbM[$t49 + 1] = chr(($t50 >> 8) & 255); $__hbM[$t49 + 2] = chr(($t50 >> 16) & 255); $__hbM[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l1 + 548; if ($t51 + 4 > $__hbN) __oob($t51);
$l6 = ((unpack('V', $__hbM, $t51)[1]) + 4294967295) & 0xFFFFFFFF;
$l1 = 20;
break 3;
} while (false);
$t52 = $l7 + 40; if ($t52 + 8 > $__hbN) __oob($t52);
$t53 = $l0 + 8; $t54 = unpack('P', $__hbM, $t52)[1]; if ($t53 + 8 > $__hbN) __oob($t53);
__st64($__hbM, $t53, $t54);
$t55 = $l7 + 32; if ($t55 + 8 > $__hbN) __oob($t55);
$t56 = $l0; $t57 = unpack('P', $__hbM, $t55)[1]; if ($t56 + 8 > $__hbN) __oob($t56);
__st64($__hbM, $t56, $t57);
$l1 = 16;
break 2;
} while (false);
$l6 = 0;
$l1 = 16;
} while (false);
$t58 = (($l0 + $l1) & 0xFFFFFFFF); $t59 = $l6; if ($t58 + 4 > $__hbN) __oob($t58);
$__hbM[$t58] = chr($t59 & 255); $__hbM[$t58 + 1] = chr(($t59 >> 8) & 255); $__hbM[$t58 + 2] = chr(($t59 >> 16) & 255); $__hbM[$t58 + 3] = chr(($t59 >> 24) & 255);
$__hbG0 = ($l7 + 48) & 0xFFFFFFFF;
}

function f294($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = (unpack('V', $__hbM, $t0)[1]); if ($t1 + 1 > $__hbN) __oob($t1);
f698(($l2 + 8) & 0xFFFFFFFF, $l1, ord($__hbM[$t1]));
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l0 = unpack('V', $__hbM, $t2)[1];
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
}

function f295($l0, $l1) {
global $__hbM, $__hbN;
$l1 = ($l1 ^ 128) & 255;
$t0 = $l1 + 1090864; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = $l0 + 4; $t2 = ord($__hbM[$t0]); if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = (($l1 << (2 & 31)) & 0xFFFFFFFF) + 1091120; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l0; $t5 = unpack('V', $__hbM, $t3)[1]; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
}

function f296($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__hbM, $__hbN;
global $__hbG0;
$l10 = 0;
$l10 = ($__hbG0 - 96) & 0xFFFFFFFF;
$__hbG0 = $l10;
$t0 = $l10 + 16; $t1 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l10 + 12; $t3 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l10 + 24; $t5 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l10 + 20; $t7 = $l2; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l10 + 32; $t9 = $l5; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l10 + 28; $t11 = $l4; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l10 + 56; $t13 = 14; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l10 + 48; $t15 = 14; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l10 + 40; $t17 = 14; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l10 + 52; $t19 = ($l10 + 28) & 0xFFFFFFFF; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l10 + 44; $t21 = ($l10 + 12) & 0xFFFFFFFF; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l10 + 36; $t23 = ($l10 + 20) & 0xFFFFFFFF; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
f743(($l10 + 84) & 0xFFFFFFFF, 1062797, ($l10 + 36) & 0xFFFFFFFF);
$t24 = f2632(($l10 + 84) & 0xFFFFFFFF);
$l1 = $t24;
$t25 = $l10 + 48; $t26 = 14; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l10 + 40; $t28 = 14; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l10 + 44; $t30 = ($l10 + 12) & 0xFFFFFFFF; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l10 + 36; $t32 = ($l10 + 20) & 0xFFFFFFFF; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
f743(($l10 + 84) & 0xFFFFFFFF, 1062440, ($l10 + 36) & 0xFFFFFFFF);
f2780(($l10 + 36) & 0xFFFFFFFF, ($l10 + 84) & 0xFFFFFFFF, $l6, $l7);
f393(($l10 + 60) & 0xFFFFFFFF, $l8, $l9, 1072169, 11);
$t33 = f440($l1, ($l10 + 36) & 0xFFFFFFFF);
$l1 = $t33;
$__hbG0 = ($l10 + 96) & 0xFFFFFFFF;
return $l1;
}

function f297($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
$t0 = (((($l1 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t0) { break 1; }
$t1 = $l0 + 298; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = (((ord($__hbM[$t1])) & 1) === 0);
if ($t2) { break 1; }
$t3 = $l0 + 288; if ($t3 + 8 > $__hbN) __oob($t3);
$l3 = unpack('P', $__hbM, $t3)[1];
f794($l0, ($l3 & 0xFFFFFFFF), ((__shru64($l3, 32)) & 0xFFFFFFFF));
} while (false);
$t4 = $l0 + 292; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0 + 548; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
f761($l2, $l0);
$t7 = $l2; if ($t7 + 8 > $__hbN) __oob($t7);
$l3 = unpack('P', $__hbM, $t7)[1];
$t8 = $l2 + 8; if ($t8 + 8 > $__hbN) __oob($t8);
$t9 = $l0 + 296; $t10 = unpack('P', $__hbM, $t8)[1]; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$t11 = $l0 + 288; $t12 = $l3; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f298($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__hbM, $__hbN;
global $__hbG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l7 = ($__hbG0 - 144) & 0xFFFFFFFF;
$__hbG0 = $l7;
$t0 = $l7 + 36; $t1 = $l6; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$l6 = 0;
$t2 = $l7 + 48; $t3 = 0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l7 + 40; $t5 = 4; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$t6 = $l1 + 544; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l7 + 52; $t8 = unpack('V', $__hbM, $t6)[1]; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
do {
do {
do {
$t9 = $l1 + 296; if ($t9 + 1 > $__hbN) __oob($t9);
$l8 = ord($__hbM[$t9]);
$t10 = (($l2 & 255) === $l8);
if ($t10) { break 1; }
$t11 = ($l8 < 2);
if ($t11) { break 1; }
$t12 = $l1 + 312; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = ((unpack('V', $__hbM, $t12)[1]) === 0);
if ($t13) { break 2; }
} while (false);
$t14 = $l7 + 48; if ($t14 + 8 > $__hbN) __oob($t14);
$t15 = $l0 + 8; $t16 = unpack('P', $__hbM, $t14)[1]; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
$t17 = $l7 + 40; if ($t17 + 8 > $__hbN) __oob($t17);
$t18 = $l0; $t19 = unpack('P', $__hbM, $t17)[1]; if ($t18 + 8 > $__hbN) __oob($t18);
__st64($__hbM, $t18, $t19);
$l1 = 16;
break 2;
} while (false);
f299(($l7 + 56) & 0xFFFFFFFF, ($l7 + 36) & 0xFFFFFFFF, $l1);
f300(($l7 + 40) & 0xFFFFFFFF, ($l7 + 56) & 0xFFFFFFFF);
do {
while (true) {
do {
do {
$l8 = $l2 & 255;
$t20 = $l1 + 296; if ($t20 + 8 > $__hbN) __oob($t20);
$l9 = ((unpack('P', $__hbM, $t20)[1]) & 0xFFFFFFFF);
$l6 = $l9 & 255;
$t21 = ($l8 === $l6);
if ($t21) { break 1; }
$t22 = ($l6 < 2);
if ($t22) { break 1; }
$t23 = $l1 + 312; if ($t23 + 4 > $__hbN) __oob($t23);
$t24 = ((unpack('V', $__hbM, $t23)[1]) === 0);
if ($t24) { break 2; }
} while (false);
$t25 = $l7 + 48; if ($t25 + 8 > $__hbN) __oob($t25);
$t26 = $l0 + 8; $t27 = unpack('P', $__hbM, $t25)[1]; if ($t26 + 8 > $__hbN) __oob($t26);
__st64($__hbM, $t26, $t27);
$t28 = $l7 + 40; if ($t28 + 8 > $__hbN) __oob($t28);
$t29 = $l0; $t30 = unpack('P', $__hbM, $t28)[1]; if ($t29 + 8 > $__hbN) __oob($t29);
__st64($__hbM, $t29, $t30);
break 3;
} while (false);
do {
$t31 = (($l3 & 255) === $l6);
if ($t31) { break 1; }
f295(($l7 + 24) & 0xFFFFFFFF, $l2);
f295(($l7 + 16) & 0xFFFFFFFF, $l3);
f295(($l7 + 8) & 0xFFFFFFFF, $l9);
$t32 = $l7 + 24; if ($t32 + 4 > $__hbN) __oob($t32);
$t33 = $l7 + 28; if ($t33 + 4 > $__hbN) __oob($t33);
$t34 = $l7 + 16; if ($t34 + 4 > $__hbN) __oob($t34);
$t35 = $l7 + 20; if ($t35 + 4 > $__hbN) __oob($t35);
$t36 = $l7 + 8; if ($t36 + 4 > $__hbN) __oob($t36);
$t37 = $l7 + 12; if ($t37 + 4 > $__hbN) __oob($t37);
$t38 = $l1 + 288; if ($t38 + 8 > $__hbN) __oob($t38);
$l10 = unpack('P', $__hbM, $t38)[1];
$t39 = f296(unpack('V', $__hbM, $t32)[1], unpack('V', $__hbM, $t33)[1], unpack('V', $__hbM, $t34)[1], unpack('V', $__hbM, $t35)[1], unpack('V', $__hbM, $t36)[1], unpack('V', $__hbM, $t37)[1], ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF), $l4, $l5);
f267($l1, $t39);
$t40 = $l7 + 48; if ($t40 + 8 > $__hbN) __oob($t40);
$t41 = $l0 + 8; $t42 = unpack('P', $__hbM, $t40)[1]; if ($t41 + 8 > $__hbN) __oob($t41);
__st64($__hbM, $t41, $t42);
$t43 = $l7 + 40; if ($t43 + 8 > $__hbN) __oob($t43);
$t44 = $l0; $t45 = unpack('P', $__hbM, $t43)[1]; if ($t44 + 8 > $__hbN) __oob($t44);
__st64($__hbM, $t44, $t45);
break 3;
} while (false);
f297($l1, $l3);
do {
$t46 = $l1 + 296; if ($t46 + 1 > $__hbN) __oob($t46);
$t47 = ($l8 === (ord($__hbM[$t46])));
if ($t47) { break 1; }
f299(($l7 + 56) & 0xFFFFFFFF, ($l7 + 36) & 0xFFFFFFFF, $l1);
f300(($l7 + 40) & 0xFFFFFFFF, ($l7 + 56) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
$t48 = $l7 + 40; if ($t48 + 8 > $__hbN) __oob($t48);
$t49 = $l0; $t50 = unpack('P', $__hbM, $t48)[1]; if ($t49 + 8 > $__hbN) __oob($t49);
__st64($__hbM, $t49, $t50);
$t51 = $l7 + 48; if ($t51 + 8 > $__hbN) __oob($t51);
$t52 = $l0 + 8; $t53 = unpack('P', $__hbM, $t51)[1]; if ($t52 + 8 > $__hbN) __oob($t52);
__st64($__hbM, $t52, $t53);
$t54 = $l0 + 16; $t55 = 1; if ($t54 + 4 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255); $__hbM[$t54 + 1] = chr(($t55 >> 8) & 255); $__hbM[$t54 + 2] = chr(($t55 >> 16) & 255); $__hbM[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l1 + 548; if ($t56 + 4 > $__hbN) __oob($t56);
$l6 = ((unpack('V', $__hbM, $t56)[1]) + 4294967295) & 0xFFFFFFFF;
$l1 = 20;
break 2;
} while (false);
$l6 = 0;
$l1 = 16;
} while (false);
$t57 = (($l0 + $l1) & 0xFFFFFFFF); $t58 = $l6; if ($t57 + 4 > $__hbN) __oob($t57);
$__hbM[$t57] = chr($t58 & 255); $__hbM[$t57 + 1] = chr(($t58 >> 8) & 255); $__hbM[$t57 + 2] = chr(($t58 >> 16) & 255); $__hbM[$t57 + 3] = chr(($t58 >> 24) & 255);
$__hbG0 = ($l7 + 144) & 0xFFFFFFFF;
}

function f299($l0, $l1, $l2) {
global $__hbM, $__hbN;
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = (unpack('V', $__hbM, $t0)[1]); if ($t1 + 1 > $__hbN) __oob($t1);
f699($l0, $l2, ord($__hbM[$t1]));
}

function f300($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
do {
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l2 !== (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$t3 = f714($l0, $l2, 1);
$t4 = (($t3 & 255) !== 2);
if ($t4) { break 2; }
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l2 = unpack('V', $__hbM, $t5)[1];
} while (false);
$t6 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
__copy($__hbM, ((unpack('V', $__hbM, $t6)[1]) + (__mul32($l2, 88))) & 0xFFFFFFFF, $l1, 88);
$t7 = $l0 + 4; $t8 = ($l2 + 1) & 0xFFFFFFFF; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
}

function f301($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__hbM, $__hbN;
global $__hbG0;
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
$l8 = ($__hbG0 - 96) & 0xFFFFFFFF;
$__hbG0 = $l8;
$l9 = 0;
$t0 = $l8 + 80; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l8 + 72; $t3 = 4; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l1 + 544; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l8 + 84; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
do {
$t7 = $l1 + 296; if ($t7 + 1 > $__hbN) __oob($t7);
$l10 = ord($__hbM[$t7]);
$t8 = (($l2 & 255) === $l10);
if ($t8) { break 1; }
$t9 = ($l10 < 2);
if ($t9) { break 1; }
$t10 = $l1 + 312; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = unpack('V', $__hbM, $t10)[1];
if ($t11) { break 1; }
$l11 = ($l1 + 320) & 0xFFFFFFFF;
$l9 = 0;
$l12 = 4;
do {
while (true) {
f302(($l8 + 64) & 0xFFFFFFFF, $l1);
$t12 = $l8 + 68; if ($t12 + 4 > $__hbN) __oob($t12);
$l13 = unpack('V', $__hbM, $t12)[1];
$t13 = $l8 + 92; $t14 = $l13; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l8 + 64; if ($t15 + 1 > $__hbN) __oob($t15);
$l10 = ord($__hbM[$t15]);
$t16 = $l8 + 88; $t17 = $l10; if ($t16 + 1 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255);
do {
do {
do {
do {
do {
do {
$t18 = ($l10 + 4294967232) & 0xFFFFFFFF;
if ($t18 === 0) { break 3; } elseif ($t18 === 1) { break 1; } else { break 2; }
} while (false);
do {
$t19 = $l13 + 8; if ($t19 + 1 > $__hbN) __oob($t19);
$l14 = ord($__hbM[$t19]);
$t20 = ($l14 === 14);
if ($t20) { break 1; }
$t21 = ($l14 !== 32);
if ($t21) { break 6; }
$t22 = $l13 + 12; if ($t22 + 4 > $__hbN) __oob($t22);
$l14 = unpack('V', $__hbM, $t22)[1];
$t23 = $l14 + 8; if ($t23 + 1 > $__hbN) __oob($t23);
$t24 = ord($__hbM[$t23]);
if ($t24) { break 6; }
$t25 = $l14 + 12; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = f303(((unpack('V', $__hbM, $t25)[1]) + 8) & 0xFFFFFFFF, 1068324);
$t27 = ($t26 === 0);
if ($t27) { break 6; }
} while (false);
$l14 = $l6;
$t28 = $l6; if ($t28 + 4 > $__hbN) __oob($t28);
$t29 = ((unpack('V', $__hbM, $t28)[1]) === 0);
if ($t29) { break 4; }
$t30 = $l6 + 8; if ($t30 + 4 > $__hbN) __oob($t30);
$l14 = unpack('V', $__hbM, $t30)[1];
$t31 = $l6 + 4; if ($t31 + 4 > $__hbN) __oob($t31);
$l15 = unpack('V', $__hbM, $t31)[1];
f2577(($l8 + 56) & 0xFFFFFFFF, ($l8 + 88) & 0xFFFFFFFF);
$t32 = $l8 + 56; if ($t32 + 4 > $__hbN) __oob($t32);
$t33 = $l8 + 60; if ($t33 + 4 > $__hbN) __oob($t33);
$t34 = f304($l15, $l14, unpack('V', $__hbM, $t32)[1], unpack('V', $__hbM, $t33)[1]);
$l15 = $t34;
$l14 = $l6;
break 3;
} while (false);
do {
$l14 = (int)(($l10 === 24));
$t35 = ($l14 === 0);
if ($t35) { break 1; }
$t36 = $l13 + 44; if ($t36 + 1 > $__hbN) __oob($t36);
$t37 = ord($__hbM[$t36]);
if ($t37) { break 2; }
} while (false);
do {
$t38 = $l7; if ($t38 + 4 > $__hbN) __oob($t38);
$t39 = ((unpack('V', $__hbM, $t38)[1]) !== 1);
if ($t39) { break 1; }
$t40 = $l7 + 8; if ($t40 + 4 > $__hbN) __oob($t40);
$l15 = unpack('V', $__hbM, $t40)[1];
$t41 = $l7 + 4; if ($t41 + 4 > $__hbN) __oob($t41);
$l16 = unpack('V', $__hbM, $t41)[1];
f2577(($l8 + 48) & 0xFFFFFFFF, ($l8 + 88) & 0xFFFFFFFF);
$t42 = $l8 + 48; if ($t42 + 4 > $__hbN) __oob($t42);
$t43 = $l8 + 52; if ($t43 + 4 > $__hbN) __oob($t43);
$t44 = f305(unpack('V', $__hbM, $t42)[1], unpack('V', $__hbM, $t43)[1], $l16, $l15);
f306($l11, $t44);
} while (false);
$t45 = ($l14 === 0);
if ($t45) { break 4; }
$t46 = $l13 + 44; if ($t46 + 1 > $__hbN) __oob($t46);
$t47 = ((ord($__hbM[$t46])) !== 1);
if ($t47) { break 4; }
} while (false);
$l14 = $l7;
$t48 = $l6; if ($t48 + 4 > $__hbN) __oob($t48);
$t49 = ((unpack('V', $__hbM, $t48)[1]) === 0);
if ($t49) { break 2; }
$t50 = $l6 + 8; if ($t50 + 4 > $__hbN) __oob($t50);
$l14 = unpack('V', $__hbM, $t50)[1];
$t51 = $l6 + 4; if ($t51 + 4 > $__hbN) __oob($t51);
$l15 = unpack('V', $__hbM, $t51)[1];
f2577(($l8 + 40) & 0xFFFFFFFF, ($l8 + 88) & 0xFFFFFFFF);
$t52 = $l8 + 40; if ($t52 + 4 > $__hbN) __oob($t52);
$t53 = $l8 + 44; if ($t53 + 4 > $__hbN) __oob($t53);
$t54 = f307(unpack('V', $__hbM, $t52)[1], unpack('V', $__hbM, $t53)[1], $l15, $l14);
$l15 = $t54;
$l14 = $l7;
} while (false);
f306($l11, $l15);
} while (false);
f2577(($l8 + 32) & 0xFFFFFFFF, ($l8 + 88) & 0xFFFFFFFF);
$t55 = $l8 + 32; if ($t55 + 8 > $__hbN) __oob($t55);
$t56 = $l14 + 4; $t57 = unpack('P', $__hbM, $t55)[1]; if ($t56 + 8 > $__hbN) __oob($t56);
__st64($__hbM, $t56, $t57);
$t58 = $l14; $t59 = 1; if ($t58 + 4 > $__hbN) __oob($t58);
$__hbM[$t58] = chr($t59 & 255); $__hbM[$t58 + 1] = chr(($t59 >> 8) & 255); $__hbM[$t58 + 2] = chr(($t59 >> 16) & 255); $__hbM[$t58 + 3] = chr(($t59 >> 24) & 255);
} while (false);
do {
$t60 = $l8 + 80; if ($t60 + 4 > $__hbN) __oob($t60);
$t61 = ($l9 !== (unpack('V', $__hbM, $t60)[1]));
if ($t61) { break 1; }
$t62 = f292(($l8 + 72) & 0xFFFFFFFF, $l9, 1);
$t63 = (($t62 & 255) !== 2);
if ($t63) { break 3; }
$t64 = $l8 + 72; if ($t64 + 4 > $__hbN) __oob($t64);
$l12 = unpack('V', $__hbM, $t64)[1];
$t65 = $l8 + 76; if ($t65 + 4 > $__hbN) __oob($t65);
$l9 = unpack('V', $__hbM, $t65)[1];
} while (false);
$l14 = ($l12 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t66 = $l14 + 4; $t67 = $l13; if ($t66 + 4 > $__hbN) __oob($t66);
$__hbM[$t66] = chr($t67 & 255); $__hbM[$t66 + 1] = chr(($t67 >> 8) & 255); $__hbM[$t66 + 2] = chr(($t67 >> 16) & 255); $__hbM[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l14; $t69 = $l10; if ($t68 + 1 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$t70 = $l8 + 76; $t71 = $l9; if ($t70 + 4 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255); $__hbM[$t70 + 1] = chr(($t71 >> 8) & 255); $__hbM[$t70 + 2] = chr(($t71 >> 16) & 255); $__hbM[$t70 + 3] = chr(($t71 >> 24) & 255);
do {
do {
$l13 = $l2 & 255;
$t72 = $l1 + 296; if ($t72 + 8 > $__hbN) __oob($t72);
$l14 = ((unpack('P', $__hbM, $t72)[1]) & 0xFFFFFFFF);
$l10 = $l14 & 255;
$t73 = ($l13 === $l10);
if ($t73) { break 1; }
$t74 = ($l10 < 2);
if ($t74) { break 1; }
$t75 = $l1 + 312; if ($t75 + 4 > $__hbN) __oob($t75);
$t76 = ((unpack('V', $__hbM, $t75)[1]) === 0);
if ($t76) { break 2; }
} while (false);
$t77 = $l8 + 80; if ($t77 + 8 > $__hbN) __oob($t77);
$t78 = $l0 + 8; $t79 = unpack('P', $__hbM, $t77)[1]; if ($t78 + 8 > $__hbN) __oob($t78);
__st64($__hbM, $t78, $t79);
$t80 = $l8 + 72; if ($t80 + 8 > $__hbN) __oob($t80);
$t81 = $l0; $t82 = unpack('P', $__hbM, $t80)[1]; if ($t81 + 8 > $__hbN) __oob($t81);
__st64($__hbM, $t81, $t82);
break 5;
} while (false);
do {
$t83 = (($l3 & 255) === $l10);
if ($t83) { break 1; }
f295(($l8 + 24) & 0xFFFFFFFF, $l2);
f295(($l8 + 16) & 0xFFFFFFFF, $l3);
f295(($l8 + 8) & 0xFFFFFFFF, $l14);
$t84 = $l8 + 24; if ($t84 + 4 > $__hbN) __oob($t84);
$t85 = $l8 + 28; if ($t85 + 4 > $__hbN) __oob($t85);
$t86 = $l8 + 16; if ($t86 + 4 > $__hbN) __oob($t86);
$t87 = $l8 + 20; if ($t87 + 4 > $__hbN) __oob($t87);
$t88 = $l8 + 8; if ($t88 + 4 > $__hbN) __oob($t88);
$t89 = $l8 + 12; if ($t89 + 4 > $__hbN) __oob($t89);
$t90 = $l1 + 288; if ($t90 + 8 > $__hbN) __oob($t90);
$l17 = unpack('P', $__hbM, $t90)[1];
$t91 = f296(unpack('V', $__hbM, $t84)[1], unpack('V', $__hbM, $t85)[1], unpack('V', $__hbM, $t86)[1], unpack('V', $__hbM, $t87)[1], unpack('V', $__hbM, $t88)[1], unpack('V', $__hbM, $t89)[1], ($l17 & 0xFFFFFFFF), ((__shru64($l17, 32)) & 0xFFFFFFFF), $l4, $l5);
f267($l1, $t91);
$t92 = $l8 + 80; if ($t92 + 8 > $__hbN) __oob($t92);
$t93 = $l0 + 8; $t94 = unpack('P', $__hbM, $t92)[1]; if ($t93 + 8 > $__hbN) __oob($t93);
__st64($__hbM, $t93, $t94);
$t95 = $l8 + 72; if ($t95 + 8 > $__hbN) __oob($t95);
$t96 = $l0; $t97 = unpack('P', $__hbM, $t95)[1]; if ($t96 + 8 > $__hbN) __oob($t96);
__st64($__hbM, $t96, $t97);
break 5;
} while (false);
f297($l1, $l3);
$t98 = $l1 + 296; if ($t98 + 1 > $__hbN) __oob($t98);
$t99 = ($l13 !== (ord($__hbM[$t98])));
if ($t99) { continue 1; }
break;
}
$t100 = $l8 + 72; if ($t100 + 8 > $__hbN) __oob($t100);
$t101 = $l0; $t102 = unpack('P', $__hbM, $t100)[1]; if ($t101 + 8 > $__hbN) __oob($t101);
__st64($__hbM, $t101, $t102);
$t103 = $l8 + 80; if ($t103 + 8 > $__hbN) __oob($t103);
$t104 = $l0 + 8; $t105 = unpack('P', $__hbM, $t103)[1]; if ($t104 + 8 > $__hbN) __oob($t104);
__st64($__hbM, $t104, $t105);
$t106 = $l0 + 16; $t107 = 1; if ($t106 + 4 > $__hbN) __oob($t106);
$__hbM[$t106] = chr($t107 & 255); $__hbM[$t106 + 1] = chr(($t107 >> 8) & 255); $__hbM[$t106 + 2] = chr(($t107 >> 16) & 255); $__hbM[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l1 + 548; if ($t108 + 4 > $__hbN) __oob($t108);
$l9 = ((unpack('V', $__hbM, $t108)[1]) + 4294967295) & 0xFFFFFFFF;
$l1 = 20;
break 4;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t109 = $l8 + 80; if ($t109 + 8 > $__hbN) __oob($t109);
$t110 = $l0 + 8; $t111 = unpack('P', $__hbM, $t109)[1]; if ($t110 + 8 > $__hbN) __oob($t110);
__st64($__hbM, $t110, $t111);
$t112 = $l8 + 72; if ($t112 + 8 > $__hbN) __oob($t112);
$t113 = $l0; $t114 = unpack('P', $__hbM, $t112)[1]; if ($t113 + 8 > $__hbN) __oob($t113);
__st64($__hbM, $t113, $t114);
$l1 = 16;
break 2;
} while (false);
$l9 = 0;
$l1 = 16;
} while (false);
$t115 = (($l0 + $l1) & 0xFFFFFFFF); $t116 = $l9; if ($t115 + 4 > $__hbN) __oob($t115);
$__hbM[$t115] = chr($t116 & 255); $__hbM[$t115 + 1] = chr(($t116 >> 8) & 255); $__hbM[$t115 + 2] = chr(($t116 >> 16) & 255); $__hbM[$t115 + 3] = chr(($t116 >> 24) & 255);
$__hbG0 = ($l8 + 96) & 0xFFFFFFFF;
}

function f302($l0, $l1) {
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
$l15 = 0;
$l2 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = f334($l1, 102);
$l4 = $t1;
do {
do {
do {
do {
do {
do {
do {
$t2 = $l1 + 296; if ($t2 + 1 > $__hbN) __oob($t2);
$t3 = (((((ord($__hbM[$t2])) + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t3) { break 1; }
$t4 = f363($l1);
$t5 = $t4;
if ($t5) { break 2; }
} while (false);
f323(($l2 + 48) & 0xFFFFFFFF, $l1);
$t6 = $l2 + 52; if ($t6 + 4 > $__hbN) __oob($t6);
$l5 = unpack('V', $__hbM, $t6)[1];
$t7 = $l2 + 48; if ($t7 + 1 > $__hbN) __oob($t7);
$l6 = ord($__hbM[$t7]);
$t8 = $l4;
if ($t8) { break 2; }
f1174(($l2 + 40) & 0xFFFFFFFF, $l1, $l6, $l5);
$t9 = $l2 + 44; if ($t9 + 4 > $__hbN) __oob($t9);
$l5 = unpack('V', $__hbM, $t9)[1];
$t10 = $l2 + 40; if ($t10 + 1 > $__hbN) __oob($t10);
$l1 = ord($__hbM[$t10]);
break 6;
} while (false);
$t11 = $l1 + 288; if ($t11 + 4 > $__hbN) __oob($t11);
$l7 = unpack('V', $__hbM, $t11)[1];
f864(($l2 + 56) & 0xFFFFFFFF, $l1);
$t12 = f334($l1, 126);
$l8 = $t12;
f283($l1, 99);
$t13 = $l1 + 288; if ($t13 + 4 > $__hbN) __oob($t13);
$l9 = unpack('V', $__hbM, $t13)[1];
$t14 = f334($l1, 102);
$l10 = $t14;
f323(($l2 + 24) & 0xFFFFFFFF, $l1);
$t15 = $l2 + 24; if ($t15 + 1 > $__hbN) __oob($t15);
$l11 = ord($__hbM[$t15]);
$t16 = $l2 + 28; if ($t16 + 4 > $__hbN) __oob($t16);
f1174(($l2 + 16) & 0xFFFFFFFF, $l1, $l11, unpack('V', $__hbM, $t16)[1]);
$t17 = $l1 + 548; if ($t17 + 4 > $__hbN) __oob($t17);
$l12 = unpack('V', $__hbM, $t17)[1];
$t18 = $l2 + 20; if ($t18 + 4 > $__hbN) __oob($t18);
$l13 = unpack('V', $__hbM, $t18)[1];
$t19 = $l2 + 16; if ($t19 + 1 > $__hbN) __oob($t19);
$l14 = ord($__hbM[$t19]);
do {
do {
$t20 = $l1 + 544; if ($t20 + 4 > $__hbN) __oob($t20);
$l15 = unpack('V', $__hbM, $t20)[1];
$t21 = $l15 + 8; if ($t21 + 4 > $__hbN) __oob($t21);
$l6 = unpack('V', $__hbM, $t21)[1];
$t22 = $l6 + 16; if ($t22 + 4 > $__hbN) __oob($t22);
$l5 = unpack('V', $__hbM, $t22)[1];
$t23 = ($l5 < 48);
if ($t23) { break 1; }
$l5 = (($l5 + 4294967248) & 0xFFFFFFFF) & 4294967292;
$t24 = $l6; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = ($l5 < (unpack('V', $__hbM, $t24)[1]));
if ($t25) { break 1; }
$t26 = $l6 + 16; $t27 = $l5; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
break 2;
} while (false);
$t28 = f2853($l15, 4, 48);
$l5 = $t28;
$t29 = ($l5 === 0);
if ($t29) { break 4; }
} while (false);
$t30 = $l5 + 4; $t31 = $l12; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l5; $t33 = $l7; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2 + 56; if ($t34 + 8 > $__hbN) __oob($t34);
$t35 = $l5 + 8; $t36 = unpack('P', $__hbM, $t34)[1]; if ($t35 + 8 > $__hbN) __oob($t35);
__st64($__hbM, $t35, $t36);
$t37 = $l2 + 64; if ($t37 + 8 > $__hbN) __oob($t37);
$t38 = $l5 + 16; $t39 = unpack('P', $__hbM, $t37)[1]; if ($t38 + 8 > $__hbN) __oob($t38);
__st64($__hbM, $t38, $t39);
$t40 = $l2 + 72; if ($t40 + 8 > $__hbN) __oob($t40);
$t41 = $l5 + 24; $t42 = unpack('P', $__hbM, $t40)[1]; if ($t41 + 8 > $__hbN) __oob($t41);
__st64($__hbM, $t41, $t42);
$t43 = $l5 + 44; $t44 = $l8; if ($t43 + 1 > $__hbN) __oob($t43);
$__hbM[$t43] = chr($t44 & 255);
$t45 = $l5 + 40; $t46 = 4294967295; if ($t45 + 4 > $__hbN) __oob($t45);
$__hbM[$t45] = chr($t46 & 255); $__hbM[$t45 + 1] = chr(($t46 >> 8) & 255); $__hbM[$t45 + 2] = chr(($t46 >> 16) & 255); $__hbM[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l5 + 36; $t48 = $l13; if ($t47 + 4 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255); $__hbM[$t47 + 1] = chr(($t48 >> 8) & 255); $__hbM[$t47 + 2] = chr(($t48 >> 16) & 255); $__hbM[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l5 + 32; $t50 = $l14; if ($t49 + 1 > $__hbN) __oob($t49);
$__hbM[$t49] = chr($t50 & 255);
$t51 = $l10;
if ($t51) { break 2; }
break 4;
} while (false);
$t52 = $l1 + 544; if ($t52 + 4 > $__hbN) __oob($t52);
$t53 = $l1 + 548; if ($t53 + 4 > $__hbN) __oob($t53);
f824(($l2 + 32) & 0xFFFFFFFF, unpack('V', $__hbM, $t52)[1], $l3, unpack('V', $__hbM, $t53)[1], $l6, $l5);
$l1 = 65;
$t54 = $l2 + 36; if ($t54 + 4 > $__hbN) __oob($t54);
$l5 = unpack('V', $__hbM, $t54)[1];
break 4;
} while (false);
$t55 = $l1 + 548; if ($t55 + 4 > $__hbN) __oob($t55);
$t56 = f1175($l9, unpack('V', $__hbM, $t55)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t56);
break 2;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t57 = (($l11 & 255) !== 35);
if ($t57) { break 1; }
$t58 = $l1 + 548; if ($t58 + 4 > $__hbN) __oob($t58);
$t59 = f1176($l9, unpack('V', $__hbM, $t58)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t59);
} while (false);
do {
$t60 = $l4;
if ($t60) { break 1; }
$l1 = 24;
break 2;
} while (false);
$t61 = $l1 + 548; if ($t61 + 4 > $__hbN) __oob($t61);
$l4 = unpack('V', $__hbM, $t61)[1];
do {
$t62 = ($l8 === 0);
if ($t62) { break 1; }
$t63 = f1177($l3, $l4);
f306(($l1 + 320) & 0xFFFFFFFF, $t63);
} while (false);
$t64 = $l1 + 544; if ($t64 + 4 > $__hbN) __oob($t64);
f824(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t64)[1], $l3, $l4, 24, $l5);
$l1 = 65;
$t65 = $l2 + 12; if ($t65 + 4 > $__hbN) __oob($t65);
$l5 = unpack('V', $__hbM, $t65)[1];
} while (false);
$t66 = $l0; $t67 = $l1; if ($t66 + 1 > $__hbN) __oob($t66);
$__hbM[$t66] = chr($t67 & 255);
$t68 = $l0 + 4; $t69 = $l5; if ($t68 + 4 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255); $__hbM[$t68 + 1] = chr(($t69 >> 8) & 255); $__hbM[$t68 + 2] = chr(($t69 >> 16) & 255); $__hbM[$t68 + 3] = chr(($t69 >> 24) & 255);
$__hbG0 = ($l2 + 80) & 0xFFFFFFFF;
}

function f303($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l0; if ($t0 + 8 > $__hbN) __oob($t0);
$t1 = $l2 + 8; $t2 = unpack('P', $__hbM, $t0)[1]; if ($t1 + 8 > $__hbN) __oob($t1);
__st64($__hbM, $t1, $t2);
$t3 = f693(($l2 + 8) & 0xFFFFFFFF, $l1);
$l0 = $t3;
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
}

function f304($l0, $l1, $l2, $l3) {
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = f509(1082698, 4, 1082702, 50);
$l5 = $t0;
f393($l4, $l2, $l3, 1082752, 24);
f393(($l4 + 24) & 0xFFFFFFFF, $l0, $l1, 1082776, 15);
$t1 = f440($l5, $l4);
$l3 = $t1;
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
return $l3;
}

function f305($l0, $l1, $l2, $l3) {
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = f509(1082594, 4, 1082598, 53);
$l5 = $t0;
f393($l4, $l0, $l1, 1082651, 21);
f393(($l4 + 24) & 0xFFFFFFFF, $l2, $l3, 1082672, 26);
$t1 = f440($l5, $l4);
$l1 = $t1;
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
return $l1;
}

function f306($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l2 !== (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
f1328($l0);
} while (false);
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = (((unpack('V', $__hbM, $t3)[1]) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t5 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 8; $t7 = ($l2 + 1) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
}

function f307($l0, $l1, $l2, $l3) {
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = f509(1082153, 4, 1082157, 49);
$l5 = $t0;
f393($l4, $l0, $l1, 1082206, 21);
f393(($l4 + 24) & 0xFFFFFFFF, $l2, $l3, 1082227, 22);
$t1 = f440($l5, $l4);
$l1 = $t1;
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
return $l1;
}

function f308($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l6;
$l7 = 0;
$t0 = $l6 + 40; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 32; $t3 = 4; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l1 + 544; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l6 + 44; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
do {
$t7 = $l1 + 296; if ($t7 + 1 > $__hbN) __oob($t7);
$l8 = ord($__hbM[$t7]);
$t8 = (($l2 & 255) === $l8);
if ($t8) { break 1; }
$t9 = ($l8 < 2);
if ($t9) { break 1; }
$t10 = $l1 + 312; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = unpack('V', $__hbM, $t10)[1];
if ($t11) { break 1; }
while (true) {
f309(($l6 + 24) & 0xFFFFFFFF, $l1);
$t12 = $l6 + 24; if ($t12 + 1 > $__hbN) __oob($t12);
$t13 = $l6 + 28; if ($t13 + 4 > $__hbN) __oob($t13);
f286(($l6 + 32) & 0xFFFFFFFF, ord($__hbM[$t12]), unpack('V', $__hbM, $t13)[1]);
do {
do {
$l8 = $l2 & 255;
$t14 = $l1 + 296; if ($t14 + 8 > $__hbN) __oob($t14);
$l9 = ((unpack('P', $__hbM, $t14)[1]) & 0xFFFFFFFF);
$l7 = $l9 & 255;
$t15 = ($l8 === $l7);
if ($t15) { break 1; }
$t16 = ($l7 < 2);
if ($t16) { break 1; }
$t17 = $l1 + 312; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = ((unpack('V', $__hbM, $t17)[1]) === 0);
if ($t18) { break 2; }
} while (false);
$t19 = $l6 + 40; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l0 + 8; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = $l6 + 32; if ($t22 + 8 > $__hbN) __oob($t22);
$t23 = $l0; $t24 = unpack('P', $__hbM, $t22)[1]; if ($t23 + 8 > $__hbN) __oob($t23);
__st64($__hbM, $t23, $t24);
break 4;
} while (false);
do {
$t25 = (($l3 & 255) === $l7);
if ($t25) { break 1; }
f295(($l6 + 16) & 0xFFFFFFFF, $l2);
f295(($l6 + 8) & 0xFFFFFFFF, $l3);
f295($l6, $l9);
$t26 = $l6 + 16; if ($t26 + 4 > $__hbN) __oob($t26);
$t27 = $l6 + 20; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = $l6 + 8; if ($t28 + 4 > $__hbN) __oob($t28);
$t29 = $l6 + 12; if ($t29 + 4 > $__hbN) __oob($t29);
$t30 = $l6; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = $l6 + 4; if ($t31 + 4 > $__hbN) __oob($t31);
$t32 = $l1 + 288; if ($t32 + 8 > $__hbN) __oob($t32);
$l10 = unpack('P', $__hbM, $t32)[1];
$t33 = f296(unpack('V', $__hbM, $t26)[1], unpack('V', $__hbM, $t27)[1], unpack('V', $__hbM, $t28)[1], unpack('V', $__hbM, $t29)[1], unpack('V', $__hbM, $t30)[1], unpack('V', $__hbM, $t31)[1], ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF), $l4, $l5);
f267($l1, $t33);
$t34 = $l6 + 40; if ($t34 + 8 > $__hbN) __oob($t34);
$t35 = $l0 + 8; $t36 = unpack('P', $__hbM, $t34)[1]; if ($t35 + 8 > $__hbN) __oob($t35);
__st64($__hbM, $t35, $t36);
$t37 = $l6 + 32; if ($t37 + 8 > $__hbN) __oob($t37);
$t38 = $l0; $t39 = unpack('P', $__hbM, $t37)[1]; if ($t38 + 8 > $__hbN) __oob($t38);
__st64($__hbM, $t38, $t39);
break 4;
} while (false);
f297($l1, $l3);
$t40 = $l1 + 296; if ($t40 + 1 > $__hbN) __oob($t40);
$t41 = ($l8 !== (ord($__hbM[$t40])));
if ($t41) { continue 1; }
break;
}
$t42 = $l6 + 32; if ($t42 + 8 > $__hbN) __oob($t42);
$t43 = $l0; $t44 = unpack('P', $__hbM, $t42)[1]; if ($t43 + 8 > $__hbN) __oob($t43);
__st64($__hbM, $t43, $t44);
$t45 = $l6 + 40; if ($t45 + 8 > $__hbN) __oob($t45);
$t46 = $l0 + 8; $t47 = unpack('P', $__hbM, $t45)[1]; if ($t46 + 8 > $__hbN) __oob($t46);
__st64($__hbM, $t46, $t47);
$t48 = $l0 + 16; $t49 = 1; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l1 + 548; if ($t50 + 4 > $__hbN) __oob($t50);
$l7 = ((unpack('V', $__hbM, $t50)[1]) + 4294967295) & 0xFFFFFFFF;
$l1 = 20;
break 3;
} while (false);
$t51 = $l6 + 40; if ($t51 + 8 > $__hbN) __oob($t51);
$t52 = $l0 + 8; $t53 = unpack('P', $__hbM, $t51)[1]; if ($t52 + 8 > $__hbN) __oob($t52);
__st64($__hbM, $t52, $t53);
$t54 = $l6 + 32; if ($t54 + 8 > $__hbN) __oob($t54);
$t55 = $l0; $t56 = unpack('P', $__hbM, $t54)[1]; if ($t55 + 8 > $__hbN) __oob($t55);
__st64($__hbM, $t55, $t56);
$l1 = 16;
break 2;
} while (false);
$l7 = 0;
$l1 = 16;
} while (false);
$t57 = (($l0 + $l1) & 0xFFFFFFFF); $t58 = $l7; if ($t57 + 4 > $__hbN) __oob($t57);
$__hbM[$t57] = chr($t58 & 255); $__hbM[$t57 + 1] = chr(($t58 >> 8) & 255); $__hbM[$t57 + 2] = chr(($t58 >> 16) & 255); $__hbM[$t57 + 3] = chr(($t58 >> 24) & 255);
$__hbG0 = ($l6 + 48) & 0xFFFFFFFF;
}

function f309($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = $l1 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) === 102);
if ($t1) { break 1; }
f316(($l2 + 8) & 0xFFFFFFFF, $l1);
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l1 = unpack('V', $__hbM, $t2)[1];
$t3 = $l2 + 8; if ($t3 + 1 > $__hbN) __oob($t3);
$l3 = ord($__hbM[$t3]);
break 2;
} while (false);
$l3 = 64;
$t4 = f840($l1);
$l1 = $t4;
} while (false);
$t5 = $l0; $t6 = $l3; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
$t7 = $l0 + 4; $t8 = $l1; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f310($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l6;
$l7 = 0;
$t0 = $l6 + 40; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 32; $t3 = 4; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l1 + 544; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l6 + 44; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
do {
$t7 = $l1 + 296; if ($t7 + 1 > $__hbN) __oob($t7);
$l8 = ord($__hbM[$t7]);
$t8 = (($l2 & 255) === $l8);
if ($t8) { break 1; }
$t9 = ($l8 < 2);
if ($t9) { break 1; }
$t10 = $l1 + 312; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = unpack('V', $__hbM, $t10)[1];
if ($t11) { break 1; }
while (true) {
f311(($l6 + 24) & 0xFFFFFFFF, $l1);
$t12 = $l6 + 24; if ($t12 + 1 > $__hbN) __oob($t12);
$t13 = $l6 + 28; if ($t13 + 4 > $__hbN) __oob($t13);
f286(($l6 + 32) & 0xFFFFFFFF, ord($__hbM[$t12]), unpack('V', $__hbM, $t13)[1]);
do {
do {
$l8 = $l2 & 255;
$t14 = $l1 + 296; if ($t14 + 8 > $__hbN) __oob($t14);
$l9 = ((unpack('P', $__hbM, $t14)[1]) & 0xFFFFFFFF);
$l7 = $l9 & 255;
$t15 = ($l8 === $l7);
if ($t15) { break 1; }
$t16 = ($l7 < 2);
if ($t16) { break 1; }
$t17 = $l1 + 312; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = ((unpack('V', $__hbM, $t17)[1]) === 0);
if ($t18) { break 2; }
} while (false);
$t19 = $l6 + 40; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l0 + 8; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = $l6 + 32; if ($t22 + 8 > $__hbN) __oob($t22);
$t23 = $l0; $t24 = unpack('P', $__hbM, $t22)[1]; if ($t23 + 8 > $__hbN) __oob($t23);
__st64($__hbM, $t23, $t24);
break 4;
} while (false);
do {
$t25 = (($l3 & 255) === $l7);
if ($t25) { break 1; }
f295(($l6 + 16) & 0xFFFFFFFF, $l2);
f295(($l6 + 8) & 0xFFFFFFFF, $l3);
f295($l6, $l9);
$t26 = $l6 + 16; if ($t26 + 4 > $__hbN) __oob($t26);
$t27 = $l6 + 20; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = $l6 + 8; if ($t28 + 4 > $__hbN) __oob($t28);
$t29 = $l6 + 12; if ($t29 + 4 > $__hbN) __oob($t29);
$t30 = $l6; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = $l6 + 4; if ($t31 + 4 > $__hbN) __oob($t31);
$t32 = $l1 + 288; if ($t32 + 8 > $__hbN) __oob($t32);
$l10 = unpack('P', $__hbM, $t32)[1];
$t33 = f296(unpack('V', $__hbM, $t26)[1], unpack('V', $__hbM, $t27)[1], unpack('V', $__hbM, $t28)[1], unpack('V', $__hbM, $t29)[1], unpack('V', $__hbM, $t30)[1], unpack('V', $__hbM, $t31)[1], ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF), $l4, $l5);
f267($l1, $t33);
$t34 = $l6 + 40; if ($t34 + 8 > $__hbN) __oob($t34);
$t35 = $l0 + 8; $t36 = unpack('P', $__hbM, $t34)[1]; if ($t35 + 8 > $__hbN) __oob($t35);
__st64($__hbM, $t35, $t36);
$t37 = $l6 + 32; if ($t37 + 8 > $__hbN) __oob($t37);
$t38 = $l0; $t39 = unpack('P', $__hbM, $t37)[1]; if ($t38 + 8 > $__hbN) __oob($t38);
__st64($__hbM, $t38, $t39);
break 4;
} while (false);
f297($l1, $l3);
$t40 = $l1 + 296; if ($t40 + 1 > $__hbN) __oob($t40);
$t41 = ($l8 !== (ord($__hbM[$t40])));
if ($t41) { continue 1; }
break;
}
$t42 = $l6 + 32; if ($t42 + 8 > $__hbN) __oob($t42);
$t43 = $l0; $t44 = unpack('P', $__hbM, $t42)[1]; if ($t43 + 8 > $__hbN) __oob($t43);
__st64($__hbM, $t43, $t44);
$t45 = $l6 + 40; if ($t45 + 8 > $__hbN) __oob($t45);
$t46 = $l0 + 8; $t47 = unpack('P', $__hbM, $t45)[1]; if ($t46 + 8 > $__hbN) __oob($t46);
__st64($__hbM, $t46, $t47);
$t48 = $l0 + 16; $t49 = 1; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l1 + 548; if ($t50 + 4 > $__hbN) __oob($t50);
$l7 = ((unpack('V', $__hbM, $t50)[1]) + 4294967295) & 0xFFFFFFFF;
$l1 = 20;
break 3;
} while (false);
$t51 = $l6 + 40; if ($t51 + 8 > $__hbN) __oob($t51);
$t52 = $l0 + 8; $t53 = unpack('P', $__hbM, $t51)[1]; if ($t52 + 8 > $__hbN) __oob($t52);
__st64($__hbM, $t52, $t53);
$t54 = $l6 + 32; if ($t54 + 8 > $__hbN) __oob($t54);
$t55 = $l0; $t56 = unpack('P', $__hbM, $t54)[1]; if ($t55 + 8 > $__hbN) __oob($t55);
__st64($__hbM, $t55, $t56);
$l1 = 16;
break 2;
} while (false);
$l7 = 0;
$l1 = 16;
} while (false);
$t57 = (($l0 + $l1) & 0xFFFFFFFF); $t58 = $l7; if ($t57 + 4 > $__hbN) __oob($t57);
$__hbM[$t57] = chr($t58 & 255); $__hbM[$t57 + 1] = chr(($t58 >> 8) & 255); $__hbM[$t57 + 2] = chr(($t58 >> 16) & 255); $__hbM[$t57 + 3] = chr(($t58 >> 24) & 255);
$__hbG0 = ($l6 + 48) & 0xFFFFFFFF;
}

function f311($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = $l1 + 296; if ($t0 + 8 > $__hbN) __oob($t0);
$t1 = (((((unpack('P', $__hbM, $t0)[1]) & 0xFFFFFFFF)) & 255) === 102);
if ($t1) { break 1; }
f316(($l2 + 8) & 0xFFFFFFFF, $l1);
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l1 = unpack('V', $__hbM, $t2)[1];
$t3 = $l2 + 8; if ($t3 + 1 > $__hbN) __oob($t3);
$l3 = ord($__hbM[$t3]);
break 2;
} while (false);
$t4 = $l1 + 288; if ($t4 + 8 > $__hbN) __oob($t4);
$l4 = unpack('P', $__hbM, $t4)[1];
$t5 = f921(($l4 & 0xFFFFFFFF), ((__shru64($l4, 32)) & 0xFFFFFFFF));
f306(($l1 + 320) & 0xFFFFFFFF, $t5);
$l3 = 64;
$t6 = f840($l1);
$l1 = $t6;
} while (false);
$t7 = $l0; $t8 = $l3; if ($t7 + 1 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255);
$t9 = $l0 + 4; $t10 = $l1; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f312($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l6;
$l7 = 0;
$t0 = $l6 + 40; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 32; $t3 = 4; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l1 + 544; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l6 + 44; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
do {
$t7 = $l1 + 296; if ($t7 + 1 > $__hbN) __oob($t7);
$l8 = ord($__hbM[$t7]);
$t8 = (($l2 & 255) === $l8);
if ($t8) { break 1; }
$t9 = ($l8 < 2);
if ($t9) { break 1; }
$t10 = $l1 + 312; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = ((unpack('V', $__hbM, $t10)[1]) === 0);
if ($t11) { break 2; }
} while (false);
$t12 = $l6 + 40; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l6 + 32; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l0; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$l1 = 16;
break 2;
} while (false);
f313(($l6 + 48) & 0xFFFFFFFF, $l1);
f314(($l6 + 32) & 0xFFFFFFFF, ($l6 + 48) & 0xFFFFFFFF);
do {
while (true) {
do {
do {
$l8 = $l2 & 255;
$t18 = $l1 + 296; if ($t18 + 8 > $__hbN) __oob($t18);
$l9 = ((unpack('P', $__hbM, $t18)[1]) & 0xFFFFFFFF);
$l7 = $l9 & 255;
$t19 = ($l8 === $l7);
if ($t19) { break 1; }
$t20 = ($l7 < 2);
if ($t20) { break 1; }
$t21 = $l1 + 312; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = ((unpack('V', $__hbM, $t21)[1]) === 0);
if ($t22) { break 2; }
} while (false);
$t23 = $l6 + 40; if ($t23 + 8 > $__hbN) __oob($t23);
$t24 = $l0 + 8; $t25 = unpack('P', $__hbM, $t23)[1]; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
$t26 = $l6 + 32; if ($t26 + 8 > $__hbN) __oob($t26);
$t27 = $l0; $t28 = unpack('P', $__hbM, $t26)[1]; if ($t27 + 8 > $__hbN) __oob($t27);
__st64($__hbM, $t27, $t28);
break 3;
} while (false);
do {
$t29 = (($l3 & 255) === $l7);
if ($t29) { break 1; }
f295(($l6 + 24) & 0xFFFFFFFF, $l2);
f295(($l6 + 16) & 0xFFFFFFFF, $l3);
f295(($l6 + 8) & 0xFFFFFFFF, $l9);
$t30 = $l6 + 24; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = $l6 + 28; if ($t31 + 4 > $__hbN) __oob($t31);
$t32 = $l6 + 16; if ($t32 + 4 > $__hbN) __oob($t32);
$t33 = $l6 + 20; if ($t33 + 4 > $__hbN) __oob($t33);
$t34 = $l6 + 8; if ($t34 + 4 > $__hbN) __oob($t34);
$t35 = $l6 + 12; if ($t35 + 4 > $__hbN) __oob($t35);
$t36 = $l1 + 288; if ($t36 + 8 > $__hbN) __oob($t36);
$l10 = unpack('P', $__hbM, $t36)[1];
$t37 = f296(unpack('V', $__hbM, $t30)[1], unpack('V', $__hbM, $t31)[1], unpack('V', $__hbM, $t32)[1], unpack('V', $__hbM, $t33)[1], unpack('V', $__hbM, $t34)[1], unpack('V', $__hbM, $t35)[1], ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF), $l4, $l5);
f267($l1, $t37);
$t38 = $l6 + 40; if ($t38 + 8 > $__hbN) __oob($t38);
$t39 = $l0 + 8; $t40 = unpack('P', $__hbM, $t38)[1]; if ($t39 + 8 > $__hbN) __oob($t39);
__st64($__hbM, $t39, $t40);
$t41 = $l6 + 32; if ($t41 + 8 > $__hbN) __oob($t41);
$t42 = $l0; $t43 = unpack('P', $__hbM, $t41)[1]; if ($t42 + 8 > $__hbN) __oob($t42);
__st64($__hbM, $t42, $t43);
break 3;
} while (false);
f297($l1, $l3);
do {
$t44 = $l1 + 296; if ($t44 + 1 > $__hbN) __oob($t44);
$t45 = ($l8 === (ord($__hbM[$t44])));
if ($t45) { break 1; }
f313(($l6 + 48) & 0xFFFFFFFF, $l1);
f314(($l6 + 32) & 0xFFFFFFFF, ($l6 + 48) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
$t46 = $l6 + 32; if ($t46 + 8 > $__hbN) __oob($t46);
$t47 = $l0; $t48 = unpack('P', $__hbM, $t46)[1]; if ($t47 + 8 > $__hbN) __oob($t47);
__st64($__hbM, $t47, $t48);
$t49 = $l6 + 40; if ($t49 + 8 > $__hbN) __oob($t49);
$t50 = $l0 + 8; $t51 = unpack('P', $__hbM, $t49)[1]; if ($t50 + 8 > $__hbN) __oob($t50);
__st64($__hbM, $t50, $t51);
$t52 = $l0 + 16; $t53 = 1; if ($t52 + 4 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255); $__hbM[$t52 + 1] = chr(($t53 >> 8) & 255); $__hbM[$t52 + 2] = chr(($t53 >> 16) & 255); $__hbM[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l1 + 548; if ($t54 + 4 > $__hbN) __oob($t54);
$l7 = ((unpack('V', $__hbM, $t54)[1]) + 4294967295) & 0xFFFFFFFF;
$l1 = 20;
break 2;
} while (false);
$l7 = 0;
$l1 = 16;
} while (false);
$t55 = (($l0 + $l1) & 0xFFFFFFFF); $t56 = $l7; if ($t55 + 4 > $__hbN) __oob($t55);
$__hbM[$t55] = chr($t56 & 255); $__hbM[$t55 + 1] = chr(($t56 >> 8) & 255); $__hbM[$t55 + 2] = chr(($t56 >> 16) & 255); $__hbM[$t55 + 3] = chr(($t56 >> 24) & 255);
$__hbG0 = ($l6 + 64) & 0xFFFFFFFF;
}

function f313($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
do {
do {
$t0 = $l1 + 296; if ($t0 + 8 > $__hbN) __oob($t0);
$t1 = (((((unpack('P', $__hbM, $t0)[1]) & 0xFFFFFFFF)) & 255) + 4294967196) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
f316(($l2 + 8) & 0xFFFFFFFF, $l1);
$t2 = $l2 + 8; if ($t2 + 1 > $__hbN) __oob($t2);
$l1 = ord($__hbM[$t2]);
$t3 = $l2 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l0 + 4; $t5 = unpack('V', $__hbM, $t3)[1]; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
break 3;
} while (false);
$t6 = $l1 + 288; if ($t6 + 8 > $__hbN) __oob($t6);
$l3 = unpack('P', $__hbM, $t6)[1];
$t7 = $l0 + 12; $t8 = 4294967295; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 4; $t10 = $l3; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$l1 = 65;
break 2;
} while (false);
$t11 = f840($l1);
$t12 = $l0 + 4; $t13 = $t11; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$l1 = 64;
} while (false);
$t14 = $l0; $t15 = $l1; if ($t14 + 1 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f314($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
do {
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l2 !== (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$t3 = f642($l0, $l2, 1);
$t4 = (($t3 & 255) !== 2);
if ($t4) { break 2; }
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l2 = unpack('V', $__hbM, $t5)[1];
} while (false);
$t6 = $l0 + 4; $t7 = ($l2 + 1) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; if ($t8 + 4 > $__hbN) __oob($t8);
$l0 = ((unpack('V', $__hbM, $t8)[1]) + (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t9 = $l1; if ($t9 + 8 > $__hbN) __oob($t9);
$t10 = $l0; $t11 = unpack('P', $__hbM, $t9)[1]; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
$t12 = $l1 + 8; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
}

function f315($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l6;
$l7 = 0;
$t0 = $l6 + 40; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 32; $t3 = 4; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l1 + 544; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l6 + 44; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
do {
$t7 = $l1 + 296; if ($t7 + 1 > $__hbN) __oob($t7);
$l8 = ord($__hbM[$t7]);
$t8 = (($l2 & 255) === $l8);
if ($t8) { break 1; }
$t9 = ($l8 < 2);
if ($t9) { break 1; }
$t10 = $l1 + 312; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = unpack('V', $__hbM, $t10)[1];
if ($t11) { break 1; }
while (true) {
f316(($l6 + 24) & 0xFFFFFFFF, $l1);
$t12 = $l6 + 24; if ($t12 + 1 > $__hbN) __oob($t12);
$t13 = $l6 + 28; if ($t13 + 4 > $__hbN) __oob($t13);
f286(($l6 + 32) & 0xFFFFFFFF, ord($__hbM[$t12]), unpack('V', $__hbM, $t13)[1]);
do {
do {
$l8 = $l2 & 255;
$t14 = $l1 + 296; if ($t14 + 8 > $__hbN) __oob($t14);
$l9 = ((unpack('P', $__hbM, $t14)[1]) & 0xFFFFFFFF);
$l7 = $l9 & 255;
$t15 = ($l8 === $l7);
if ($t15) { break 1; }
$t16 = ($l7 < 2);
if ($t16) { break 1; }
$t17 = $l1 + 312; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = ((unpack('V', $__hbM, $t17)[1]) === 0);
if ($t18) { break 2; }
} while (false);
$t19 = $l6 + 40; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l0 + 8; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = $l6 + 32; if ($t22 + 8 > $__hbN) __oob($t22);
$t23 = $l0; $t24 = unpack('P', $__hbM, $t22)[1]; if ($t23 + 8 > $__hbN) __oob($t23);
__st64($__hbM, $t23, $t24);
break 4;
} while (false);
do {
$t25 = (($l3 & 255) === $l7);
if ($t25) { break 1; }
f295(($l6 + 16) & 0xFFFFFFFF, $l2);
f295(($l6 + 8) & 0xFFFFFFFF, $l3);
f295($l6, $l9);
$t26 = $l6 + 16; if ($t26 + 4 > $__hbN) __oob($t26);
$t27 = $l6 + 20; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = $l6 + 8; if ($t28 + 4 > $__hbN) __oob($t28);
$t29 = $l6 + 12; if ($t29 + 4 > $__hbN) __oob($t29);
$t30 = $l6; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = $l6 + 4; if ($t31 + 4 > $__hbN) __oob($t31);
$t32 = $l1 + 288; if ($t32 + 8 > $__hbN) __oob($t32);
$l10 = unpack('P', $__hbM, $t32)[1];
$t33 = f296(unpack('V', $__hbM, $t26)[1], unpack('V', $__hbM, $t27)[1], unpack('V', $__hbM, $t28)[1], unpack('V', $__hbM, $t29)[1], unpack('V', $__hbM, $t30)[1], unpack('V', $__hbM, $t31)[1], ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF), $l4, $l5);
f267($l1, $t33);
$t34 = $l6 + 40; if ($t34 + 8 > $__hbN) __oob($t34);
$t35 = $l0 + 8; $t36 = unpack('P', $__hbM, $t34)[1]; if ($t35 + 8 > $__hbN) __oob($t35);
__st64($__hbM, $t35, $t36);
$t37 = $l6 + 32; if ($t37 + 8 > $__hbN) __oob($t37);
$t38 = $l0; $t39 = unpack('P', $__hbM, $t37)[1]; if ($t38 + 8 > $__hbN) __oob($t38);
__st64($__hbM, $t38, $t39);
break 4;
} while (false);
f297($l1, $l3);
$t40 = $l1 + 296; if ($t40 + 1 > $__hbN) __oob($t40);
$t41 = ($l8 !== (ord($__hbM[$t40])));
if ($t41) { continue 1; }
break;
}
$t42 = $l6 + 32; if ($t42 + 8 > $__hbN) __oob($t42);
$t43 = $l0; $t44 = unpack('P', $__hbM, $t42)[1]; if ($t43 + 8 > $__hbN) __oob($t43);
__st64($__hbM, $t43, $t44);
$t45 = $l6 + 40; if ($t45 + 8 > $__hbN) __oob($t45);
$t46 = $l0 + 8; $t47 = unpack('P', $__hbM, $t45)[1]; if ($t46 + 8 > $__hbN) __oob($t46);
__st64($__hbM, $t46, $t47);
$t48 = $l0 + 16; $t49 = 1; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l1 + 548; if ($t50 + 4 > $__hbN) __oob($t50);
$l7 = ((unpack('V', $__hbM, $t50)[1]) + 4294967295) & 0xFFFFFFFF;
$l1 = 20;
break 3;
} while (false);
$t51 = $l6 + 40; if ($t51 + 8 > $__hbN) __oob($t51);
$t52 = $l0 + 8; $t53 = unpack('P', $__hbM, $t51)[1]; if ($t52 + 8 > $__hbN) __oob($t52);
__st64($__hbM, $t52, $t53);
$t54 = $l6 + 32; if ($t54 + 8 > $__hbN) __oob($t54);
$t55 = $l0; $t56 = unpack('P', $__hbM, $t54)[1]; if ($t55 + 8 > $__hbN) __oob($t55);
__st64($__hbM, $t55, $t56);
$l1 = 16;
break 2;
} while (false);
$l7 = 0;
$l1 = 16;
} while (false);
$t57 = (($l0 + $l1) & 0xFFFFFFFF); $t58 = $l7; if ($t57 + 4 > $__hbN) __oob($t57);
$__hbM[$t57] = chr($t58 & 255); $__hbM[$t57 + 1] = chr(($t58 >> 8) & 255); $__hbM[$t57 + 2] = chr(($t58 >> 16) & 255); $__hbM[$t57 + 3] = chr(($t58 >> 24) & 255);
$__hbG0 = ($l6 + 48) & 0xFFFFFFFF;
}

function f316($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f942(($l2 + 8) & 0xFFFFFFFF, $l1, 1);
$t0 = $l2 + 8; if ($t0 + 1 > $__hbN) __oob($t0);
$l1 = ord($__hbM[$t0]);
$t1 = $l2 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0 + 4; $t3 = unpack('V', $__hbM, $t1)[1]; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0; $t5 = $l1; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f317($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__hbG0 - 128) & 0xFFFFFFFF;
$__hbG0 = $l6;
$l7 = 0;
$t0 = $l6 + 40; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 32; $t3 = 4; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l1 + 544; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l6 + 44; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
do {
$t7 = $l1 + 296; if ($t7 + 1 > $__hbN) __oob($t7);
$l8 = ord($__hbM[$t7]);
$t8 = (($l2 & 255) === $l8);
if ($t8) { break 1; }
$t9 = ($l8 < 2);
if ($t9) { break 1; }
$t10 = $l1 + 312; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = ((unpack('V', $__hbM, $t10)[1]) === 0);
if ($t11) { break 2; }
} while (false);
$t12 = $l6 + 40; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l6 + 32; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l0; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$l1 = 16;
break 2;
} while (false);
f318(($l6 + 48) & 0xFFFFFFFF, $l1);
f319(($l6 + 32) & 0xFFFFFFFF, ($l6 + 48) & 0xFFFFFFFF);
do {
while (true) {
do {
do {
$l8 = $l2 & 255;
$t18 = $l1 + 296; if ($t18 + 8 > $__hbN) __oob($t18);
$l9 = ((unpack('P', $__hbM, $t18)[1]) & 0xFFFFFFFF);
$l7 = $l9 & 255;
$t19 = ($l8 === $l7);
if ($t19) { break 1; }
$t20 = ($l7 < 2);
if ($t20) { break 1; }
$t21 = $l1 + 312; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = ((unpack('V', $__hbM, $t21)[1]) === 0);
if ($t22) { break 2; }
} while (false);
$t23 = $l6 + 40; if ($t23 + 8 > $__hbN) __oob($t23);
$t24 = $l0 + 8; $t25 = unpack('P', $__hbM, $t23)[1]; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
$t26 = $l6 + 32; if ($t26 + 8 > $__hbN) __oob($t26);
$t27 = $l0; $t28 = unpack('P', $__hbM, $t26)[1]; if ($t27 + 8 > $__hbN) __oob($t27);
__st64($__hbM, $t27, $t28);
break 3;
} while (false);
do {
$t29 = (($l3 & 255) === $l7);
if ($t29) { break 1; }
f295(($l6 + 24) & 0xFFFFFFFF, $l2);
f295(($l6 + 16) & 0xFFFFFFFF, $l3);
f295(($l6 + 8) & 0xFFFFFFFF, $l9);
$t30 = $l6 + 24; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = $l6 + 28; if ($t31 + 4 > $__hbN) __oob($t31);
$t32 = $l6 + 16; if ($t32 + 4 > $__hbN) __oob($t32);
$t33 = $l6 + 20; if ($t33 + 4 > $__hbN) __oob($t33);
$t34 = $l6 + 8; if ($t34 + 4 > $__hbN) __oob($t34);
$t35 = $l6 + 12; if ($t35 + 4 > $__hbN) __oob($t35);
$t36 = $l1 + 288; if ($t36 + 8 > $__hbN) __oob($t36);
$l10 = unpack('P', $__hbM, $t36)[1];
$t37 = f296(unpack('V', $__hbM, $t30)[1], unpack('V', $__hbM, $t31)[1], unpack('V', $__hbM, $t32)[1], unpack('V', $__hbM, $t33)[1], unpack('V', $__hbM, $t34)[1], unpack('V', $__hbM, $t35)[1], ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF), $l4, $l5);
f267($l1, $t37);
$t38 = $l6 + 40; if ($t38 + 8 > $__hbN) __oob($t38);
$t39 = $l0 + 8; $t40 = unpack('P', $__hbM, $t38)[1]; if ($t39 + 8 > $__hbN) __oob($t39);
__st64($__hbM, $t39, $t40);
$t41 = $l6 + 32; if ($t41 + 8 > $__hbN) __oob($t41);
$t42 = $l0; $t43 = unpack('P', $__hbM, $t41)[1]; if ($t42 + 8 > $__hbN) __oob($t42);
__st64($__hbM, $t42, $t43);
break 3;
} while (false);
f297($l1, $l3);
do {
$t44 = $l1 + 296; if ($t44 + 1 > $__hbN) __oob($t44);
$t45 = ($l8 === (ord($__hbM[$t44])));
if ($t45) { break 1; }
f318(($l6 + 48) & 0xFFFFFFFF, $l1);
f319(($l6 + 32) & 0xFFFFFFFF, ($l6 + 48) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
$t46 = $l6 + 32; if ($t46 + 8 > $__hbN) __oob($t46);
$t47 = $l0; $t48 = unpack('P', $__hbM, $t46)[1]; if ($t47 + 8 > $__hbN) __oob($t47);
__st64($__hbM, $t47, $t48);
$t49 = $l6 + 40; if ($t49 + 8 > $__hbN) __oob($t49);
$t50 = $l0 + 8; $t51 = unpack('P', $__hbM, $t49)[1]; if ($t50 + 8 > $__hbN) __oob($t50);
__st64($__hbM, $t50, $t51);
$t52 = $l0 + 16; $t53 = 1; if ($t52 + 4 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255); $__hbM[$t52 + 1] = chr(($t53 >> 8) & 255); $__hbM[$t52 + 2] = chr(($t53 >> 16) & 255); $__hbM[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l1 + 548; if ($t54 + 4 > $__hbN) __oob($t54);
$l7 = ((unpack('V', $__hbM, $t54)[1]) + 4294967295) & 0xFFFFFFFF;
$l1 = 20;
break 2;
} while (false);
$l7 = 0;
$l1 = 16;
} while (false);
$t55 = (($l0 + $l1) & 0xFFFFFFFF); $t56 = $l7; if ($t55 + 4 > $__hbN) __oob($t55);
$__hbM[$t55] = chr($t56 & 255); $__hbM[$t55 + 1] = chr(($t56 >> 8) & 255); $__hbM[$t55 + 2] = chr(($t56 >> 16) & 255); $__hbM[$t55 + 3] = chr(($t56 >> 24) & 255);
$__hbG0 = ($l6 + 128) & 0xFFFFFFFF;
}

