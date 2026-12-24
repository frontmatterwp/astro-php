<?php
namespace AstroValidation;
function f1052($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l6;
$t0 = $l6 + 16; $t1 = $l3; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 12; $t3 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$l7 = ($l1 + 16) & 0xFFFFFFFF;
$t4 = f507($l7, ($l6 + 12) & 0xFFFFFFFF);
$l12 = $t4;
$t5 = $l6 + 20; $t6 = ($l6 + 12) & 0xFFFFFFFF; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$l8 = 1;
f457($l1, 1, $l7);
$t7 = $l6 + 28; $t8 = $l1; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l6 + 24; $t10 = ($l6 + 20) & 0xFFFFFFFF; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
f1325($l6, $l1, $l12, ($l6 + 24) & 0xFFFFFFFF, 1067436);
$t11 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$l7 = unpack('V', $__hbM, $t11)[1];
$t12 = $l6 + 4; if ($t12 + 4 > $__hbN) __oob($t12);
$l9 = unpack('V', $__hbM, $t12)[1];
do {
do {
$t13 = $l6; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = ((unpack('V', $__hbM, $t13)[1]) !== 1);
if ($t14) { break 1; }
$l8 = ($l7 + $l9) & 0xFFFFFFFF;
$t15 = $l8; if ($t15 + 1 > $__hbN) __oob($t15);
$l10 = ord($__hbM[$t15]);
$l11 = ((__shru64($l12, 25)) & 0xFFFFFFFF);
$t16 = $l8; $t17 = $l11; if ($t16 + 1 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255);
$t18 = $l1 + 4; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = (((($l7 + ((unpack('V', $__hbM, $t18)[1]) & (($l9 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t20 = $l11; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
$t21 = $l1 + 12; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = $l1 + 12; $t23 = ((unpack('V', $__hbM, $t21)[1]) + 1) & 0xFFFFFFFF; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l1 + 8; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = $l1 + 8; $t26 = ((unpack('V', $__hbM, $t24)[1]) - ($l10 & 1)) & 0xFFFFFFFF; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$l1 = ($l7 - (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t27 = (($l1 + 4294967292) & 0xFFFFFFFF); $t28 = $l5; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = (($l1 + 4294967288) & 0xFFFFFFFF); $t30 = $l4; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = (($l1 + 4294967284) & 0xFFFFFFFF); $t32 = $l3; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = (($l1 + 4294967280) & 0xFFFFFFFF); $t34 = $l2; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
$l8 = 0;
break 2;
} while (false);
$l1 = ($l7 - (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l7 = ($l1 + 4294967288) & 0xFFFFFFFF;
$t35 = $l7; if ($t35 + 8 > $__hbN) __oob($t35);
$l12 = unpack('P', $__hbM, $t35)[1];
$t36 = (($l1 + 4294967292) & 0xFFFFFFFF); $t37 = $l5; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l7; $t39 = $l4; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0 + 4; $t41 = $l12; if ($t40 + 8 > $__hbN) __oob($t40);
__st64($__hbM, $t40, $t41);
} while (false);
$t42 = $l0; $t43 = $l8; if ($t42 + 4 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255); $__hbM[$t42 + 1] = chr(($t43 >> 8) & 255); $__hbM[$t42 + 2] = chr(($t43 >> 16) & 255); $__hbM[$t42 + 3] = chr(($t43 >> 24) & 255);
$__hbG0 = ($l6 + 32) & 0xFFFFFFFF;
}

function f1053($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l6 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l6;
$t0 = $l6 + 16; $t1 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 12; $t3 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l6 + 72; $t5 = 14; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l6 + 68; $t7 = ($l6 + 12) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
f743(($l6 + 20) & 0xFFFFFFFF, 1062478, ($l6 + 68) & 0xFFFFFFFF);
$t8 = f2632(($l6 + 20) & 0xFFFFFFFF);
$l1 = $t8;
$t9 = $l6 + 24; $t10 = 14; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l6 + 20; $t12 = ($l6 + 12) & 0xFFFFFFFF; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
f743(($l6 + 68) & 0xFFFFFFFF, 1062124, ($l6 + 20) & 0xFFFFFFFF);
f2779(($l6 + 20) & 0xFFFFFFFF, ($l6 + 68) & 0xFFFFFFFF, $l2, $l3);
f393(($l6 + 44) & 0xFFFFFFFF, $l4, $l5, 1072140, 29);
$t13 = f440($l1, ($l6 + 20) & 0xFFFFFFFF);
$l1 = $t13;
$__hbG0 = ($l6 + 80) & 0xFFFFFFFF;
return $l1;
}

function f1054($l0) {
f487($l0, $l0, 16, 8);
}

function f1055($l0, $l1) {
$t0 = f447(1072789, 97);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1056($l0, $l1) {
$t0 = f447(1078014, 30);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1057($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l3 + 7; $t1 = $l2; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l1 + 288; if ($t2 + 8 > $__hbN) __oob($t2);
$l4 = unpack('P', $__hbM, $t2)[1];
f283($l1, 109);
$t3 = $l1 + 553; if ($t3 + 1 > $__hbN) __oob($t3);
$l2 = ord($__hbM[$t3]);
$t4 = $l1 + 553; $t5 = 0; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
f293(($l3 + 8) & 0xFFFFFFFF, $l1, 132, 100, ($l4 & 0xFFFFFFFF), ((__shru64($l4, 32)) & 0xFFFFFFFF), ($l3 + 7) & 0xFFFFFFFF);
$t6 = $l1 + 553; $t7 = $l2; if ($t6 + 1 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255);
$t8 = $l3 + 8; if ($t8 + 8 > $__hbN) __oob($t8);
$t9 = $l0; $t10 = unpack('P', $__hbM, $t8)[1]; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$t11 = $l3 + 16; if ($t11 + 8 > $__hbN) __oob($t11);
$t12 = $l0 + 8; $t13 = unpack('P', $__hbM, $t11)[1]; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
f283($l1, 132);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
}

function f1058($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__hbG0 - 128) & 0xFFFFFFFF;
$__hbG0 = $l4;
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
$t0 = $l1 + 296; if ($t0 + 8 > $__hbN) __oob($t0);
$l5 = ((unpack('P', $__hbM, $t0)[1]) & 0xFFFFFFFF);
$l6 = $l5 & 255;
$t1 = ($l6 === 13);
if ($t1) { break 1; }
$t2 = $l1 + 288; if ($t2 + 8 > $__hbN) __oob($t2);
$l9 = unpack('P', $__hbM, $t2)[1];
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
$t10 = $l1 + 552; if ($t10 + 1 > $__hbN) __oob($t10);
$t11 = ((ord($__hbM[$t10])) === 0);
if ($t11) { break 8; }
$l3 = 68;
$t12 = f1059($l1, $l2);
$l6 = $t12;
break 10;
} while (false);
$t13 = $l3 + 8; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l4 + 104; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l3; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l4 + 96; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = f1060($l1, $l2, ($l4 + 96) & 0xFFFFFFFF);
$l6 = $t19;
$l3 = 66;
break 9;
} while (false);
f337($l1);
f1061(($l4 + 24) & 0xFFFFFFFF, $l1, ($l9 & 0xFFFFFFFF), 0);
$t20 = $l4 + 28; if ($t20 + 4 > $__hbN) __oob($t20);
$l3 = unpack('V', $__hbM, $t20)[1];
$t21 = $l4 + 84; $t22 = $l3; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l4 + 24; if ($t23 + 1 > $__hbN) __oob($t23);
$l6 = ord($__hbM[$t23]);
$t24 = $l4 + 80; $t25 = $l6; if ($t24 + 1 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255);
do {
$t26 = (((($l6 + 4294967264) & 0xFFFFFFFF) & 255) < 9);
if ($t26) { break 1; }
f2577(($l4 + 16) & 0xFFFFFFFF, ($l4 + 80) & 0xFFFFFFFF);
$t27 = $l4 + 16; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = $l4 + 20; if ($t28 + 4 > $__hbN) __oob($t28);
$t29 = f1062(unpack('V', $__hbM, $t27)[1], unpack('V', $__hbM, $t28)[1]);
f280(($l4 + 8) & 0xFFFFFFFF, $l1, $t29);
$t30 = $l4 + 12; if ($t30 + 4 > $__hbN) __oob($t30);
$l6 = unpack('V', $__hbM, $t30)[1];
$t31 = $l4 + 8; if ($t31 + 1 > $__hbN) __oob($t31);
$l3 = ord($__hbM[$t31]);
break 9;
} while (false);
$t32 = $l1 + 548; if ($t32 + 4 > $__hbN) __oob($t32);
$l5 = unpack('V', $__hbM, $t32)[1];
$t33 = $l1 + 544; if ($t33 + 4 > $__hbN) __oob($t33);
$l7 = unpack('V', $__hbM, $t33)[1];
$t34 = $l4 + 72; $t35 = $l7; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l4 + 68; $t37 = 0; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l4 + 60; $t39 = 4; if ($t38 + 8 > $__hbN) __oob($t38);
__st64($__hbM, $t38, $t39);
$t40 = $l4 + 124; $t41 = 2; if ($t40 + 1 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255);
$t42 = f414($l7, $l2, $l5, $l6, $l3, ($l4 + 60) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF, 0);
$l6 = $t42;
$t43 = $l1 + 553; if ($t43 + 1 > $__hbN) __oob($t43);
$t44 = (__s32((__s8_32(ord($__hbM[$t43])))) >= __s32(0));
if ($t44) { break 7; }
f739(($l1 + 360) & 0xFFFFFFFF, $l6);
break 7;
} while (false);
$t45 = $l1 + 552; if ($t45 + 1 > $__hbN) __oob($t45);
$t46 = ((ord($__hbM[$t45])) === 0);
if ($t46) { break 5; }
f764(($l4 + 96) & 0xFFFFFFFF, $l1);
do {
$t47 = $l4 + 104; if ($t47 + 1 > $__hbN) __oob($t47);
$t48 = ((ord($__hbM[$t47])) === 62);
if ($t48) { break 1; }
$t49 = $l1 + 288; if ($t49 + 8 > $__hbN) __oob($t49);
$l9 = unpack('P', $__hbM, $t49)[1];
$t50 = $l1 + 296; if ($t50 + 4 > $__hbN) __oob($t50);
$l5 = unpack('V', $__hbM, $t50)[1];
break 6;
} while (false);
$l3 = 69;
$t51 = f1063($l1, $l2);
$l6 = $t51;
break 7;
} while (false);
$t52 = $l1 + 552; if ($t52 + 1 > $__hbN) __oob($t52);
$t53 = ((ord($__hbM[$t52])) === 0);
if ($t53) { break 4; }
f764(($l4 + 96) & 0xFFFFFFFF, $l1);
$t54 = $l4 + 104; if ($t54 + 1 > $__hbN) __oob($t54);
$l6 = ord($__hbM[$t54]);
$t55 = ($l6 === 109);
if ($t55) { break 1; }
$t56 = ($l6 === 143);
if ($t56) { break 2; }
$t57 = $l3 + 8; if ($t57 + 8 > $__hbN) __oob($t57);
$t58 = $l4 + 104; $t59 = unpack('P', $__hbM, $t57)[1]; if ($t58 + 8 > $__hbN) __oob($t58);
__st64($__hbM, $t58, $t59);
$t60 = $l3; if ($t60 + 8 > $__hbN) __oob($t60);
$t61 = $l4 + 96; $t62 = unpack('P', $__hbM, $t60)[1]; if ($t61 + 8 > $__hbN) __oob($t61);
__st64($__hbM, $t61, $t62);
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
$t68 = $l4 + 36; if ($t68 + 4 > $__hbN) __oob($t68);
$l5 = __mul32((unpack('V', $__hbM, $t68)[1]), 20);
$t69 = $l4 + 32; if ($t69 + 4 > $__hbN) __oob($t69);
$l6 = unpack('V', $__hbM, $t69)[1];
while (true) {
$t70 = ($l5 === 0);
if ($t70) { break 2; }
$t71 = $l6; if ($t71 + 4 > $__hbN) __oob($t71);
$t72 = $l6 + 4; if ($t72 + 4 > $__hbN) __oob($t72);
$t73 = f1067(unpack('V', $__hbM, $t71)[1], unpack('V', $__hbM, $t72)[1]);
f306($l8, $t73);
$l5 = ($l5 + 4294967276) & 0xFFFFFFFF;
$l6 = ($l6 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f688($l3, ($l4 + 44) & 0xFFFFFFFF);
f914(($l4 + 60) & 0xFFFFFFFF, $l1, 0, 0);
$t74 = $l3 + 8; if ($t74 + 8 > $__hbN) __oob($t74);
$t75 = $l4 + 104; $t76 = unpack('P', $__hbM, $t74)[1]; if ($t75 + 8 > $__hbN) __oob($t75);
__st64($__hbM, $t75, $t76);
$t77 = $l3; if ($t77 + 8 > $__hbN) __oob($t77);
$t78 = $l4 + 96; $t79 = unpack('P', $__hbM, $t77)[1]; if ($t78 + 8 > $__hbN) __oob($t78);
__st64($__hbM, $t78, $t79);
$t80 = f1003($l1, $l7, ($l4 + 60) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF);
$l6 = $t80;
$t81 = $l1 + 548; if ($t81 + 4 > $__hbN) __oob($t81);
$l3 = unpack('V', $__hbM, $t81)[1];
$t82 = $l1 + 544; if ($t82 + 4 > $__hbN) __oob($t82);
$l5 = unpack('V', $__hbM, $t82)[1];
$t83 = $l4 + 92; $t84 = $l5; if ($t83 + 4 > $__hbN) __oob($t83);
$__hbM[$t83] = chr($t84 & 255); $__hbM[$t83 + 1] = chr(($t84 >> 8) & 255); $__hbM[$t83 + 2] = chr(($t84 >> 16) & 255); $__hbM[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l4 + 88; $t86 = 0; if ($t85 + 4 > $__hbN) __oob($t85);
$__hbM[$t85] = chr($t86 & 255); $__hbM[$t85 + 1] = chr(($t86 >> 8) & 255); $__hbM[$t85 + 2] = chr(($t86 >> 16) & 255); $__hbM[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l4 + 80; $t88 = 4; if ($t87 + 8 > $__hbN) __oob($t87);
__st64($__hbM, $t87, $t88);
$t89 = $l4 + 124; $t90 = 2; if ($t89 + 1 > $__hbN) __oob($t89);
$__hbM[$t89] = chr($t90 & 255);
$t91 = f414($l5, $l2, $l3, 34, $l6, ($l4 + 80) & 0xFFFFFFFF, ($l4 + 96) & 0xFFFFFFFF, 0);
$l6 = $t91;
$t92 = $l1 + 553; if ($t92 + 1 > $__hbN) __oob($t92);
$t93 = (__s32((__s8_32(ord($__hbM[$t92])))) > __s32(4294967295));
if ($t93) { break 2; }
f739(($l1 + 360) & 0xFFFFFFFF, $l6);
break 2;
} while (false);
do {
$t94 = (($l5 & 255) !== 18);
if ($t94) { break 1; }
$t95 = $l4 + 104; $t96 = 14; if ($t95 + 1 > $__hbN) __oob($t95);
$__hbM[$t95] = chr($t96 & 255);
$t97 = $l4 + 96; $t98 = $l9; if ($t97 + 8 > $__hbN) __oob($t97);
__st64($__hbM, $t97, $t98);
$t99 = f1068(($l4 + 96) & 0xFFFFFFFF);
f306(($l1 + 320) & 0xFFFFFFFF, $t99);
f337($l1);
} while (false);
$t100 = $l3 + 8; if ($t100 + 8 > $__hbN) __oob($t100);
$t101 = $l4 + 104; $t102 = unpack('P', $__hbM, $t100)[1]; if ($t101 + 8 > $__hbN) __oob($t101);
__st64($__hbM, $t101, $t102);
$t103 = $l3; if ($t103 + 8 > $__hbN) __oob($t103);
$t104 = $l4 + 96; $t105 = unpack('P', $__hbM, $t103)[1]; if ($t104 + 8 > $__hbN) __oob($t104);
__st64($__hbM, $t104, $t105);
$t106 = f1064($l1, $l2, ($l4 + 96) & 0xFFFFFFFF);
$l6 = $t106;
} while (false);
$l3 = 67;
} while (false);
$t107 = $l0; $t108 = $l3; if ($t107 + 1 > $__hbN) __oob($t107);
$__hbM[$t107] = chr($t108 & 255);
$t109 = $l0 + 4; $t110 = $l6; if ($t109 + 4 > $__hbN) __oob($t109);
$__hbM[$t109] = chr($t110 & 255); $__hbM[$t109 + 1] = chr(($t110 >> 8) & 255); $__hbM[$t109 + 2] = chr(($t110 >> 16) & 255); $__hbM[$t109 + 3] = chr(($t110 >> 24) & 255);
$__hbG0 = ($l4 + 128) & 0xFFFFFFFF;
}

function f1059($l0, $l1) {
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
f283($l0, 103);
f316(($l2 + 8) & 0xFFFFFFFF, $l0);
$t0 = $l2 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2 + 8; if ($t1 + 1 > $__hbN) __oob($t1);
$l4 = ord($__hbM[$t1]);
f807($l0);
do {
$t2 = $l0 + 553; if ($t2 + 1 > $__hbN) __oob($t2);
$t3 = (__s32((__s8_32(ord($__hbM[$t2])))) > __s32(4294967295));
if ($t3) { break 1; }
$t4 = $l0 + 536; $t5 = 1; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
} while (false);
$t6 = $l0 + 548; if ($t6 + 4 > $__hbN) __oob($t6);
$l5 = unpack('V', $__hbM, $t6)[1];
do {
do {
$t7 = $l0 + 544; if ($t7 + 4 > $__hbN) __oob($t7);
$l6 = unpack('V', $__hbM, $t7)[1];
$t8 = $l6 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l7 = unpack('V', $__hbM, $t8)[1];
$t9 = $l7 + 16; if ($t9 + 4 > $__hbN) __oob($t9);
$l0 = unpack('V', $__hbM, $t9)[1];
$t10 = ($l0 < 20);
if ($t10) { break 1; }
$l0 = (($l0 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t11 = $l7; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l0 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
$t13 = $l7 + 16; $t14 = $l0; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
break 2;
} while (false);
$t15 = f2853($l6, 4, 20);
$l0 = $t15;
$t16 = $l0;
if ($t16) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t17 = $l0 + 16; $t18 = 4294967295; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 8; $t20 = $l4; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
$t21 = $l0 + 4; $t22 = $l5; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0; $t24 = $l1; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0 + 12; $t26 = $l3; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
}

function f1060($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l0 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l9 = unpack('P', $__hbM, $t0)[1];
f297($l0, 13);
f1084(($l3 + 8) & 0xFFFFFFFF, $l0, $l2);
$t1 = $l0 + 548; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$t2 = $l3 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
$t3 = $l3 + 8; if ($t3 + 1 > $__hbN) __oob($t3);
$l6 = ord($__hbM[$t3]);
do {
do {
do {
$t4 = $l0 + 544; if ($t4 + 4 > $__hbN) __oob($t4);
$l7 = unpack('V', $__hbM, $t4)[1];
$t5 = $l7 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$l8 = unpack('V', $__hbM, $t5)[1];
$t6 = $l8 + 16; if ($t6 + 4 > $__hbN) __oob($t6);
$l2 = unpack('V', $__hbM, $t6)[1];
$t7 = ($l2 < 20);
if ($t7) { break 1; }
$l2 = (($l2 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t8 = $l8; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = ($l2 < (unpack('V', $__hbM, $t8)[1]));
if ($t9) { break 1; }
$t10 = $l8 + 16; $t11 = $l2; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
break 2;
} while (false);
$t12 = f2853($l7, 4, 20);
$l2 = $t12;
$t13 = ($l2 === 0);
if ($t13) { break 2; }
} while (false);
$t14 = $l2 + 16; $t15 = 4294967295; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l2 + 12; $t17 = $l5; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l2 + 8; $t19 = $l6; if ($t18 + 1 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255);
$t20 = $l2 + 4; $t21 = $l4; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l2; $t23 = $l1; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
do {
$t24 = $l0 + 553; if ($t24 + 1 > $__hbN) __oob($t24);
$t25 = (__s32((__s8_32(ord($__hbM[$t24])))) > __s32(4294967295));
if ($t25) { break 1; }
f740(($l0 + 360) & 0xFFFFFFFF, $l2, ($l9 & 0xFFFFFFFF), ((__shru64($l9, 32)) & 0xFFFFFFFF));
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1061($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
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
$l4 = ($__hbG0 - 192) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l16 = unpack('P', $__hbM, $t0)[1];
do {
do {
$t1 = $l1 + 296; if ($t1 + 8 > $__hbN) __oob($t1);
$l17 = unpack('P', $__hbM, $t1)[1];
$l5 = ($l17 & 0xFFFFFFFF);
$t2 = f353($l5);
$t3 = $t2;
if ($t3) { break 1; }
$l6 = 0;
$l7 = $l5;
break 2;
} while (false);
f891(($l4 + 160) & 0xFFFFFFFF, $l1);
$t4 = $l4 + 172; if ($t4 + 8 > $__hbN) __oob($t4);
$t5 = $l4 + 16; $t6 = unpack('P', $__hbM, $t4)[1]; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
$t7 = $l4 + 180; if ($t7 + 8 > $__hbN) __oob($t7);
$t8 = $l4 + 24; $t9 = unpack('P', $__hbM, $t7)[1]; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$t10 = $l4 + 168; if ($t10 + 4 > $__hbN) __oob($t10);
$l6 = unpack('V', $__hbM, $t10)[1];
$t11 = $l4 + 160; if ($t11 + 8 > $__hbN) __oob($t11);
$l18 = unpack('P', $__hbM, $t11)[1];
$t12 = $l1 + 296; if ($t12 + 1 > $__hbN) __oob($t12);
$l7 = ord($__hbM[$t12]);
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
$t13 = (($l7 & 255) !== 103);
if ($t13) { break 1; }
$t14 = $l6;
if ($t14) { break 2; }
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
do {
$t15 = $l1 + 552; if ($t15 + 1 > $__hbN) __oob($t15);
$t16 = ord($__hbM[$t15]);
if ($t16) { break 1; }
$l8 = 2;
$l9 = 0;
$l10 = $l6;
$t17 = (($l5 & 255) + 4294967249) & 0xFFFFFFFF;
if ($t17 === 0) { break 3; } elseif ($t17 === 1) { break 2; } else { break 23; }
} while (false);
do {
$l5 = $l5 & 255;
$t18 = ($l5 + 4294967249) & 0xFFFFFFFF;
if ($t18 === 0) { break 3; } elseif ($t18 === 1) { break 2; } else { break 1; }
} while (false);
$l9 = 0;
$t19 = ($l5 === 72);
if ($t19) { break 7; }
$l8 = 2;
break 21;
} while (false);
$l5 = $l7 & 255;
$t20 = ($l5 !== 143);
if ($t20) { break 2; }
$l8 = 1;
break 5;
} while (false);
do {
$t21 = f353($l7);
$t22 = $t21;
if ($t22) { break 1; }
$l5 = $l7 & 255;
$t23 = ($l5 === 143);
if ($t23) { break 3; }
$t24 = ($l5 !== 109);
if ($t24) { break 19; }
$l8 = 0;
$t25 = f1069(($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
$l7 = $t25;
break 4;
} while (false);
f891(($l4 + 160) & 0xFFFFFFFF, $l1);
$t26 = (($l7 & 255) === 40);
if ($t26) { break 13; }
f781($l1, 40);
$t27 = $l4 + 172; if ($t27 + 8 > $__hbN) __oob($t27);
$t28 = $l4 + 16; $t29 = unpack('P', $__hbM, $t27)[1]; if ($t28 + 8 > $__hbN) __oob($t28);
__st64($__hbM, $t28, $t29);
$t30 = $l4 + 180; if ($t30 + 8 > $__hbN) __oob($t30);
$t31 = $l4 + 24; $t32 = unpack('P', $__hbM, $t30)[1]; if ($t31 + 8 > $__hbN) __oob($t31);
__st64($__hbM, $t31, $t32);
$l5 = 0;
$t33 = $l1 + 296; if ($t33 + 1 > $__hbN) __oob($t33);
$t34 = ((ord($__hbM[$t33])) !== 160);
if ($t34) { break 7; }
$l8 = 0;
break 27;
} while (false);
do {
$t35 = ($l5 === 109);
if ($t35) { break 1; }
$t36 = f353($l7);
$t37 = ($t36 === 0);
if ($t37) { break 18; }
$l5 = 0;
$l8 = 2;
$l7 = $l7 & 255;
$t38 = ($l7 !== 40);
if ($t38) { break 6; }
$l10 = $l6;
break 21;
} while (false);
$l8 = 1;
$t39 = f1070(($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
$l7 = $t39;
break 2;
} while (false);
$l8 = 0;
$t40 = f1069(($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
$l7 = $t40;
} while (false);
f306(($l1 + 320) & 0xFFFFFFFF, $l7);
} while (false);
$l5 = 0;
break 7;
} while (false);
do {
$t41 = (($l17 & 65536) === 0);
if ($t41) { break 1; }
$t42 = f795(($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
f306(($l1 + 320) & 0xFFFFFFFF, $t42);
$t43 = $l1 + 296; if ($t43 + 1 > $__hbN) __oob($t43);
$l7 = ord($__hbM[$t43]);
} while (false);
$l8 = 2;
$l5 = 1;
$l10 = $l7 & 255;
$t44 = ($l10 === 109);
if ($t44) { break 6; }
$t45 = ($l10 === 143);
if ($t45) { break 6; }
$l8 = 2;
$t46 = f353($l7);
$t47 = ($t46 === 0);
if ($t47) { break 14; }
$l5 = $l7 & 255;
f891(($l4 + 32) & 0xFFFFFFFF, $l1);
$t48 = $l1 + 296; if ($t48 + 8 > $__hbN) __oob($t48);
$l7 = ((unpack('P', $__hbM, $t48)[1]) & 0xFFFFFFFF);
do {
$t49 = ($l5 !== 40);
if ($t49) { break 1; }
$l5 = 0;
$t50 = (($l7 & 255) === 160);
if ($t50) { break 10; }
} while (false);
$t51 = $l4 + 44; if ($t51 + 8 > $__hbN) __oob($t51);
$t52 = $l4 + 16; $t53 = unpack('P', $__hbM, $t51)[1]; if ($t52 + 8 > $__hbN) __oob($t52);
__st64($__hbM, $t52, $t53);
$t54 = $l4 + 52; if ($t54 + 8 > $__hbN) __oob($t54);
$t55 = $l4 + 24; $t56 = unpack('P', $__hbM, $t54)[1]; if ($t55 + 8 > $__hbN) __oob($t55);
__st64($__hbM, $t55, $t56);
$l5 = 1;
$t57 = $l4 + 40; if ($t57 + 4 > $__hbN) __oob($t57);
$l10 = unpack('V', $__hbM, $t57)[1];
$t58 = $l4 + 32; if ($t58 + 8 > $__hbN) __oob($t58);
$l18 = unpack('P', $__hbM, $t58)[1];
do {
$l9 = $l7 & 255;
$t59 = ($l9 !== 40);
if ($t59) { break 1; }
$l6 = $l10;
break 10;
} while (false);
do {
$t60 = ($l9 === 103);
if ($t60) { break 1; }
$l9 = 1;
break 16;
} while (false);
$t61 = ($l10 === 0);
if ($t61) { break 5; }
$t62 = $l4 + 168; $t63 = $l10; if ($t62 + 4 > $__hbN) __oob($t62);
$__hbM[$t62] = chr($t63 & 255); $__hbM[$t62 + 1] = chr(($t63 >> 8) & 255); $__hbM[$t62 + 2] = chr(($t63 >> 16) & 255); $__hbM[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l4 + 160; $t65 = $l18; if ($t64 + 8 > $__hbN) __oob($t64);
__st64($__hbM, $t64, $t65);
$l7 = ($l4 + 44) & 0xFFFFFFFF;
$t66 = $l7; if ($t66 + 8 > $__hbN) __oob($t66);
$t67 = $l4 + 172; $t68 = unpack('P', $__hbM, $t66)[1]; if ($t67 + 8 > $__hbN) __oob($t67);
__st64($__hbM, $t67, $t68);
$t69 = $l7 + 8; if ($t69 + 8 > $__hbN) __oob($t69);
$t70 = $l4 + 180; $t71 = unpack('P', $__hbM, $t69)[1]; if ($t70 + 8 > $__hbN) __oob($t70);
__st64($__hbM, $t70, $t71);
f1071($l4, $l1, 1, ($l4 + 160) & 0xFFFFFFFF, $l2);
$t72 = $l4 + 4; if ($t72 + 4 > $__hbN) __oob($t72);
$l7 = unpack('V', $__hbM, $t72)[1];
break 4;
} while (false);
$l10 = $l6;
$t73 = ($l7 !== 50);
if ($t73) { break 6; }
break 15;
} while (false);
$t74 = $l4 + 168; if ($t74 + 4 > $__hbN) __oob($t74);
$l10 = unpack('V', $__hbM, $t74)[1];
$t75 = $l4 + 160; if ($t75 + 8 > $__hbN) __oob($t75);
$l18 = unpack('P', $__hbM, $t75)[1];
break 9;
} while (false);
$t76 = $l4 + 168; $t77 = $l6; if ($t76 + 4 > $__hbN) __oob($t76);
$__hbM[$t76] = chr($t77 & 255); $__hbM[$t76 + 1] = chr(($t77 >> 8) & 255); $__hbM[$t76 + 2] = chr(($t77 >> 16) & 255); $__hbM[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l4 + 160; $t79 = $l18; if ($t78 + 8 > $__hbN) __oob($t78);
__st64($__hbM, $t78, $t79);
$t80 = $l4 + 16; if ($t80 + 8 > $__hbN) __oob($t80);
$t81 = $l4 + 172; $t82 = unpack('P', $__hbM, $t80)[1]; if ($t81 + 8 > $__hbN) __oob($t81);
__st64($__hbM, $t81, $t82);
$t83 = $l4 + 24; if ($t83 + 8 > $__hbN) __oob($t83);
$t84 = $l4 + 180; $t85 = unpack('P', $__hbM, $t83)[1]; if ($t84 + 8 > $__hbN) __oob($t84);
__st64($__hbM, $t84, $t85);
f1071(($l4 + 8) & 0xFFFFFFFF, $l1, 0, ($l4 + 160) & 0xFFFFFFFF, $l2);
$t86 = $l4 + 12; if ($t86 + 4 > $__hbN) __oob($t86);
$l7 = unpack('V', $__hbM, $t86)[1];
} while (false);
$l1 = 40;
break 23;
} while (false);
f2988(1069364);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t87 = $l1 + 296; if ($t87 + 1 > $__hbN) __oob($t87);
$t88 = ((ord($__hbM[$t87])) !== 160);
if ($t88) { break 11; }
break 17;
} while (false);
$t89 = f1072(($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
f306(($l1 + 320) & 0xFFFFFFFF, $t89);
f891(($l4 + 64) & 0xFFFFFFFF, $l1);
$l7 = ($l4 + 76) & 0xFFFFFFFF;
$t90 = $l7; if ($t90 + 8 > $__hbN) __oob($t90);
$t91 = $l4 + 16; $t92 = unpack('P', $__hbM, $t90)[1]; if ($t91 + 8 > $__hbN) __oob($t91);
__st64($__hbM, $t91, $t92);
$t93 = $l7 + 8; if ($t93 + 8 > $__hbN) __oob($t93);
$t94 = $l4 + 24; $t95 = unpack('P', $__hbM, $t93)[1]; if ($t94 + 8 > $__hbN) __oob($t94);
__st64($__hbM, $t94, $t95);
$t96 = $l1 + 296; if ($t96 + 1 > $__hbN) __oob($t96);
$l7 = ord($__hbM[$t96]);
$l8 = 1;
$l9 = 0;
$t97 = $l4 + 72; if ($t97 + 4 > $__hbN) __oob($t97);
$l10 = unpack('V', $__hbM, $t97)[1];
$t98 = $l4 + 64; if ($t98 + 8 > $__hbN) __oob($t98);
$l18 = unpack('P', $__hbM, $t98)[1];
break 8;
} while (false);
$t99 = $l1 + 296; if ($t99 + 8 > $__hbN) __oob($t99);
$l17 = unpack('P', $__hbM, $t99)[1];
$l7 = ($l17 & 0xFFFFFFFF);
$l5 = $l7 & 255;
$t100 = ($l5 === 40);
if ($t100) { break 2; }
$t101 = ($l5 !== 160);
if ($t101) { break 5; }
$l7 = ($l17 & 0xFFFFFFFF);
$l5 = 0;
} while (false);
$l8 = 2;
$t102 = (($l7 & 255) === 160);
if ($t102) { break 3; }
$l10 = $l6;
break 10;
} while (false);
$t103 = $l4 + 172; if ($t103 + 8 > $__hbN) __oob($t103);
$t104 = $l4 + 16; $t105 = unpack('P', $__hbM, $t103)[1]; if ($t104 + 8 > $__hbN) __oob($t104);
__st64($__hbM, $t104, $t105);
$t106 = $l4 + 180; if ($t106 + 8 > $__hbN) __oob($t106);
$t107 = $l4 + 24; $t108 = unpack('P', $__hbM, $t106)[1]; if ($t107 + 8 > $__hbN) __oob($t107);
__st64($__hbM, $t107, $t108);
$t109 = $l4 + 168; if ($t109 + 4 > $__hbN) __oob($t109);
$l10 = unpack('V', $__hbM, $t109)[1];
$t110 = $l4 + 160; if ($t110 + 8 > $__hbN) __oob($t110);
$l18 = unpack('P', $__hbM, $t110)[1];
$l5 = 0;
} while (false);
$l8 = 0;
break 8;
} while (false);
do {
$t111 = ($l6 === 0);
if ($t111) { break 1; }
$t112 = $l4 + 168; $t113 = $l6; if ($t112 + 4 > $__hbN) __oob($t112);
$__hbM[$t112] = chr($t113 & 255); $__hbM[$t112 + 1] = chr(($t113 >> 8) & 255); $__hbM[$t112 + 2] = chr(($t113 >> 16) & 255); $__hbM[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l4 + 16; if ($t114 + 8 > $__hbN) __oob($t114);
$t115 = $l4 + 172; $t116 = unpack('P', $__hbM, $t114)[1]; if ($t115 + 8 > $__hbN) __oob($t115);
__st64($__hbM, $t115, $t116);
$t117 = $l4 + 24; if ($t117 + 8 > $__hbN) __oob($t117);
$t118 = $l4 + 180; $t119 = unpack('P', $__hbM, $t117)[1]; if ($t118 + 8 > $__hbN) __oob($t118);
__st64($__hbM, $t118, $t119);
$t120 = $l4 + 160; $t121 = $l18; if ($t120 + 8 > $__hbN) __oob($t120);
__st64($__hbM, $t120, $t121);
$t122 = $l1 + 544; if ($t122 + 4 > $__hbN) __oob($t122);
$l11 = unpack('V', $__hbM, $t122)[1];
$t123 = f829($l11, ($l18 & 0xFFFFFFFF), ((__shru64($l18, 32)) & 0xFFFFFFFF), ($l4 + 160) & 0xFFFFFFFF);
$l6 = $t123;
do {
do {
$t124 = $l11 + 8; if ($t124 + 4 > $__hbN) __oob($t124);
$l7 = unpack('V', $__hbM, $t124)[1];
$t125 = $l7 + 16; if ($t125 + 4 > $__hbN) __oob($t125);
$l8 = unpack('V', $__hbM, $t125)[1];
$t126 = ($l8 < 8);
if ($t126) { break 1; }
$l10 = (($l8 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t127 = $l7; if ($t127 + 4 > $__hbN) __oob($t127);
$t128 = ($l10 < (unpack('V', $__hbM, $t127)[1]));
if ($t128) { break 1; }
$t129 = $l7 + 16; $t130 = $l10; if ($t129 + 4 > $__hbN) __oob($t129);
$__hbM[$t129] = chr($t130 & 255); $__hbM[$t129 + 1] = chr(($t130 >> 8) & 255); $__hbM[$t129 + 2] = chr(($t130 >> 16) & 255); $__hbM[$t129 + 3] = chr(($t130 >> 24) & 255);
break 2;
} while (false);
$t131 = f2853($l11, 4, 8);
$l10 = $t131;
$t132 = ($l10 === 0);
if ($t132) { break 15; }
} while (false);
$t133 = $l10 + 4; $t134 = $l6; if ($t133 + 4 > $__hbN) __oob($t133);
$__hbM[$t133] = chr($t134 & 255); $__hbM[$t133 + 1] = chr(($t134 >> 8) & 255); $__hbM[$t133 + 2] = chr(($t134 >> 16) & 255); $__hbM[$t133 + 3] = chr(($t134 >> 24) & 255);
$l12 = 1;
$t135 = $l10; $t136 = 1; if ($t135 + 4 > $__hbN) __oob($t135);
$__hbM[$t135] = chr($t136 & 255); $__hbM[$t135 + 1] = chr(($t136 >> 8) & 255); $__hbM[$t135 + 2] = chr(($t136 >> 16) & 255); $__hbM[$t135 + 3] = chr(($t136 >> 24) & 255);
$l8 = 2;
$l13 = 1;
break 13;
} while (false);
f2953(1067337, 40, 1069380);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = 2;
$l9 = 0;
} while (false);
$l10 = $l6;
} while (false);
$t137 = (($l7 & 255) === 160);
if ($t137) { break 3; }
$l5 = $l9;
} while (false);
$t138 = $l6;
if ($t138) { break 3; }
} while (false);
$t139 = $l4 + 104; $t140 = 0; if ($t139 + 4 > $__hbN) __oob($t139);
$__hbM[$t139] = chr($t140 & 255); $__hbM[$t139 + 1] = chr(($t140 >> 8) & 255); $__hbM[$t139 + 2] = chr(($t140 >> 16) & 255); $__hbM[$t139 + 3] = chr(($t140 >> 24) & 255);
break 3;
} while (false);
$t141 = ($l6 === 0);
if ($t141) { break 3; }
$l5 = $l9;
break 4;
} while (false);
$t142 = $l4 + 104; $t143 = $l10; if ($t142 + 4 > $__hbN) __oob($t142);
$__hbM[$t142] = chr($t143 & 255); $__hbM[$t142 + 1] = chr(($t143 >> 8) & 255); $__hbM[$t142 + 2] = chr(($t143 >> 16) & 255); $__hbM[$t142 + 3] = chr(($t143 >> 24) & 255);
$t144 = $l4 + 96; $t145 = $l18; if ($t144 + 8 > $__hbN) __oob($t144);
__st64($__hbM, $t144, $t145);
$t146 = $l4 + 16; if ($t146 + 8 > $__hbN) __oob($t146);
$t147 = $l4 + 108; $t148 = unpack('P', $__hbM, $t146)[1]; if ($t147 + 8 > $__hbN) __oob($t147);
__st64($__hbM, $t147, $t148);
$t149 = $l4 + 24; if ($t149 + 8 > $__hbN) __oob($t149);
$t150 = $l4 + 116; $t151 = unpack('P', $__hbM, $t149)[1]; if ($t150 + 8 > $__hbN) __oob($t150);
__st64($__hbM, $t150, $t151);
} while (false);
f1073(($l4 + 160) & 0xFFFFFFFF, $l1, ($l4 + 96) & 0xFFFFFFFF, $l5);
$t152 = $l4 + 172; if ($t152 + 4 > $__hbN) __oob($t152);
$l11 = unpack('V', $__hbM, $t152)[1];
$t153 = $l4 + 168; if ($t153 + 4 > $__hbN) __oob($t153);
$l13 = unpack('V', $__hbM, $t153)[1];
$t154 = $l4 + 164; if ($t154 + 4 > $__hbN) __oob($t154);
$l12 = unpack('V', $__hbM, $t154)[1];
$t155 = $l4 + 160; if ($t155 + 4 > $__hbN) __oob($t155);
$l10 = unpack('V', $__hbM, $t155)[1];
break 4;
} while (false);
$l10 = 0;
$l5 = $l9;
break 3;
} while (false);
f781($l1, 40);
} while (false);
$l10 = 0;
} while (false);
f380(($l4 + 128) & 0xFFFFFFFF, $l1);
f1051(($l4 + 160) & 0xFFFFFFFF, $l1);
f807($l1);
$t156 = $l1 + 548; if ($t156 + 4 > $__hbN) __oob($t156);
$l14 = unpack('V', $__hbM, $t156)[1];
$t157 = $l1 + 544; if ($t157 + 4 > $__hbN) __oob($t157);
$l9 = unpack('V', $__hbM, $t157)[1];
$t158 = f1074(($l4 + 160) & 0xFFFFFFFF, $l9);
$l15 = $t158;
do {
do {
$t159 = $l9 + 8; if ($t159 + 4 > $__hbN) __oob($t159);
$l6 = unpack('V', $__hbM, $t159)[1];
$t160 = $l6 + 16; if ($t160 + 4 > $__hbN) __oob($t160);
$l7 = unpack('V', $__hbM, $t160)[1];
$t161 = ($l7 < 68);
if ($t161) { break 1; }
$l7 = (($l7 + 4294967228) & 0xFFFFFFFF) & 4294967292;
$t162 = $l6; if ($t162 + 4 > $__hbN) __oob($t162);
$t163 = ($l7 < (unpack('V', $__hbM, $t162)[1]));
if ($t163) { break 1; }
$t164 = $l6 + 16; $t165 = $l7; if ($t164 + 4 > $__hbN) __oob($t164);
$__hbM[$t164] = chr($t165 & 255); $__hbM[$t164 + 1] = chr(($t165 >> 8) & 255); $__hbM[$t164 + 2] = chr(($t165 >> 16) & 255); $__hbM[$t164 + 3] = chr(($t165 >> 24) & 255);
break 2;
} while (false);
$t166 = f2853($l9, 4, 68);
$l7 = $t166;
$t167 = ($l7 === 0);
if ($t167) { break 2; }
} while (false);
$t168 = $l7 + 20; $t169 = $l11; if ($t168 + 4 > $__hbN) __oob($t168);
$__hbM[$t168] = chr($t169 & 255); $__hbM[$t168 + 1] = chr(($t169 >> 8) & 255); $__hbM[$t168 + 2] = chr(($t169 >> 16) & 255); $__hbM[$t168 + 3] = chr(($t169 >> 24) & 255);
$t170 = $l7 + 16; $t171 = $l13; if ($t170 + 4 > $__hbN) __oob($t170);
$__hbM[$t170] = chr($t171 & 255); $__hbM[$t170 + 1] = chr(($t171 >> 8) & 255); $__hbM[$t170 + 2] = chr(($t171 >> 16) & 255); $__hbM[$t170 + 3] = chr(($t171 >> 24) & 255);
$t172 = $l7 + 12; $t173 = $l12; if ($t172 + 4 > $__hbN) __oob($t172);
$__hbM[$t172] = chr($t173 & 255); $__hbM[$t172 + 1] = chr(($t173 >> 8) & 255); $__hbM[$t172 + 2] = chr(($t173 >> 16) & 255); $__hbM[$t172 + 3] = chr(($t173 >> 24) & 255);
$t174 = $l7 + 8; $t175 = $l10; if ($t174 + 4 > $__hbN) __oob($t174);
$__hbM[$t174] = chr($t175 & 255); $__hbM[$t174 + 1] = chr(($t175 >> 8) & 255); $__hbM[$t174 + 2] = chr(($t175 >> 16) & 255); $__hbM[$t174 + 3] = chr(($t175 >> 24) & 255);
$t176 = $l7 + 4; $t177 = $l14; if ($t176 + 4 > $__hbN) __oob($t176);
$__hbM[$t176] = chr($t177 & 255); $__hbM[$t176 + 1] = chr(($t177 >> 8) & 255); $__hbM[$t176 + 2] = chr(($t177 >> 16) & 255); $__hbM[$t176 + 3] = chr(($t177 >> 24) & 255);
$t178 = $l7; $t179 = $l2; if ($t178 + 4 > $__hbN) __oob($t178);
$__hbM[$t178] = chr($t179 & 255); $__hbM[$t178 + 1] = chr(($t179 >> 8) & 255); $__hbM[$t178 + 2] = chr(($t179 >> 16) & 255); $__hbM[$t178 + 3] = chr(($t179 >> 24) & 255);
$t180 = $l4 + 128; if ($t180 + 8 > $__hbN) __oob($t180);
$t181 = $l7 + 24; $t182 = unpack('P', $__hbM, $t180)[1]; if ($t181 + 8 > $__hbN) __oob($t181);
__st64($__hbM, $t181, $t182);
$t183 = $l4 + 136; if ($t183 + 8 > $__hbN) __oob($t183);
$t184 = $l7 + 32; $t185 = unpack('P', $__hbM, $t183)[1]; if ($t184 + 8 > $__hbN) __oob($t184);
__st64($__hbM, $t184, $t185);
$t186 = $l4 + 144; if ($t186 + 8 > $__hbN) __oob($t186);
$t187 = $l7 + 40; $t188 = unpack('P', $__hbM, $t186)[1]; if ($t187 + 8 > $__hbN) __oob($t187);
__st64($__hbM, $t187, $t188);
$t189 = $l4 + 152; if ($t189 + 8 > $__hbN) __oob($t189);
$t190 = $l7 + 48; $t191 = unpack('P', $__hbM, $t189)[1]; if ($t190 + 8 > $__hbN) __oob($t190);
__st64($__hbM, $t190, $t191);
$t192 = $l7 + 65; $t193 = $l5; if ($t192 + 1 > $__hbN) __oob($t192);
$__hbM[$t192] = chr($t193 & 255);
$t194 = $l7 + 64; $t195 = $l8; if ($t194 + 1 > $__hbN) __oob($t194);
$__hbM[$t194] = chr($t195 & 255);
$t196 = $l7 + 60; $t197 = 4294967295; if ($t196 + 4 > $__hbN) __oob($t196);
$__hbM[$t196] = chr($t197 & 255); $__hbM[$t196 + 1] = chr(($t197 >> 8) & 255); $__hbM[$t196 + 2] = chr(($t197 >> 16) & 255); $__hbM[$t196 + 3] = chr(($t197 >> 24) & 255);
$t198 = $l7 + 56; $t199 = $l15; if ($t198 + 4 > $__hbN) __oob($t198);
$__hbM[$t198] = chr($t199 & 255); $__hbM[$t198 + 1] = chr(($t199 >> 8) & 255); $__hbM[$t198 + 2] = chr(($t199 >> 16) & 255); $__hbM[$t198 + 3] = chr(($t199 >> 24) & 255);
$t200 = ($l3 === 0);
if ($t200) { break 2; }
f736(($l1 + 360) & 0xFFFFFFFF, $l7);
break 2;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = 64;
} while (false);
$t201 = $l0 + 4; $t202 = $l7; if ($t201 + 4 > $__hbN) __oob($t201);
$__hbM[$t201] = chr($t202 & 255); $__hbM[$t201 + 1] = chr(($t202 >> 8) & 255); $__hbM[$t201 + 2] = chr(($t202 >> 16) & 255); $__hbM[$t201 + 3] = chr(($t202 >> 24) & 255);
$t203 = $l0; $t204 = $l1; if ($t203 + 1 > $__hbN) __oob($t203);
$__hbM[$t203] = chr($t204 & 255);
$__hbG0 = ($l4 + 192) & 0xFFFFFFFF;
}

function f1062($l0, $l1) {
$t0 = f447(1073735, 18);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1063($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
f283($l0, 50);
f283($l0, 62);
f864(($l2 + 8) & 0xFFFFFFFF, $l0);
f807($l0);
do {
$t0 = $l0 + 553; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = (__s32((__s8_32(ord($__hbM[$t0])))) > __s32(4294967295));
if ($t1) { break 1; }
$t2 = $l0 + 536; $t3 = 1; if ($t2 + 1 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255);
} while (false);
$t4 = $l0 + 548; if ($t4 + 4 > $__hbN) __oob($t4);
$l3 = unpack('V', $__hbM, $t4)[1];
do {
do {
$t5 = $l0 + 544; if ($t5 + 4 > $__hbN) __oob($t5);
$l4 = unpack('V', $__hbM, $t5)[1];
$t6 = $l4 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$l5 = unpack('V', $__hbM, $t6)[1];
$t7 = $l5 + 16; if ($t7 + 4 > $__hbN) __oob($t7);
$l0 = unpack('V', $__hbM, $t7)[1];
$t8 = ($l0 < 36);
if ($t8) { break 1; }
$l0 = (($l0 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t9 = $l5; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = ($l0 < (unpack('V', $__hbM, $t9)[1]));
if ($t10) { break 1; }
$t11 = $l5 + 16; $t12 = $l0; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
break 2;
} while (false);
$t13 = f2853($l4, 4, 36);
$l0 = $t13;
$t14 = $l0;
if ($t14) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t15 = $l0 + 4; $t16 = $l3; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; $t18 = $l1; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l2 + 8; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l0 + 8; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = $l2 + 16; if ($t22 + 8 > $__hbN) __oob($t22);
$t23 = $l0 + 16; $t24 = unpack('P', $__hbM, $t22)[1]; if ($t23 + 8 > $__hbN) __oob($t23);
__st64($__hbM, $t23, $t24);
$t25 = $l2 + 24; if ($t25 + 8 > $__hbN) __oob($t25);
$t26 = $l0 + 24; $t27 = unpack('P', $__hbM, $t25)[1]; if ($t26 + 8 > $__hbN) __oob($t26);
__st64($__hbM, $t26, $t27);
$t28 = $l0 + 32; $t29 = 4294967295; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l0;
}

function f1064($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__hbG0 - 96) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l0 + 553; if ($t0 + 1 > $__hbN) __oob($t0);
$l4 = ord($__hbM[$t0]);
$t1 = $l0 + 288; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
do {
do {
$t2 = $l0 + 552; if ($t2 + 1 > $__hbN) __oob($t2);
$t3 = ord($__hbM[$t2]);
if ($t3) { break 1; }
$t4 = $l3 + 36; $t5 = 0; if ($t4 + 2 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255);
$t6 = $l3 + 20; $t7 = 0; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$l6 = $l4;
break 2;
} while (false);
f1082(($l3 + 20) & 0xFFFFFFFF, $l0);
$t8 = $l3 + 36; if ($t8 + 2 > $__hbN) __oob($t8);
$t9 = $l0 + 553; if ($t9 + 1 > $__hbN) __oob($t9);
$l6 = ((((ord($__hbM[$t8]) | (ord($__hbM[$t8 + 1]) << 8))) & 1) ? 64 : 0) | (ord($__hbM[$t9]));
} while (false);
$t10 = $l0 + 553; $t11 = $l6; if ($t10 + 1 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255);
f1083(($l3 + 8) & 0xFFFFFFFF, $l0, $l5, ($l3 + 20) & 0xFFFFFFFF, $l2);
$t12 = $l3 + 12; if ($t12 + 4 > $__hbN) __oob($t12);
$l5 = unpack('V', $__hbM, $t12)[1];
$t13 = $l3 + 44; $t14 = $l5; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3 + 8; if ($t15 + 1 > $__hbN) __oob($t15);
$l2 = ord($__hbM[$t15]);
$t16 = $l3 + 40; $t17 = $l2; if ($t16 + 1 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255);
$t18 = f2561(($l3 + 40) & 0xFFFFFFFF);
$l6 = $t18;
$t19 = $l0 + 553; $t20 = $l4; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
$t21 = $l0 + 548; if ($t21 + 4 > $__hbN) __oob($t21);
$l4 = unpack('V', $__hbM, $t21)[1];
$t22 = $l0 + 544; if ($t22 + 4 > $__hbN) __oob($t22);
$l7 = unpack('V', $__hbM, $t22)[1];
$t23 = $l3 + 60; $t24 = $l7; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l3 + 56; $t26 = 0; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l3 + 48; $t28 = 4; if ($t27 + 8 > $__hbN) __oob($t27);
__st64($__hbM, $t27, $t28);
$t29 = $l3 + 92; $t30 = 2; if ($t29 + 1 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255);
$t31 = f414($l7, $l1, $l4, $l2, $l5, ($l3 + 48) & 0xFFFFFFFF, ($l3 + 64) & 0xFFFFFFFF, $l6 | ((int)((((($l2 + 4294967261) & 0xFFFFFFFF) & 255) < 2))));
$l2 = $t31;
do {
$t32 = $l0 + 553; if ($t32 + 1 > $__hbN) __oob($t32);
$t33 = (__s32((__s8_32(ord($__hbM[$t32])))) > __s32(4294967295));
if ($t33) { break 1; }
f739(($l0 + 360) & 0xFFFFFFFF, $l2);
} while (false);
$__hbG0 = ($l3 + 96) & 0xFFFFFFFF;
return $l2;
}

function f1065($l0, $l1) {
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
$l2 = ($__hbG0 - 112) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = f1077($l0);
$l3 = $t0;
$t1 = $l2 + 11; $t2 = $l3; if ($t1 + 1 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255);
$t3 = $l0 + 288; if ($t3 + 8 > $__hbN) __oob($t3);
$l14 = unpack('P', $__hbM, $t3)[1];
f283($l0, 109);
$t4 = $l0 + 553; if ($t4 + 1 > $__hbN) __oob($t4);
$l4 = ord($__hbM[$t4]);
$t5 = $l0 + 553; $t6 = 0; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
f298(($l2 + 12) & 0xFFFFFFFF, $l0, 132, 100, ($l14 & 0xFFFFFFFF), ((__shru64($l14, 32)) & 0xFFFFFFFF), ($l2 + 11) & 0xFFFFFFFF);
$t7 = $l0 + 553; $t8 = $l4; if ($t7 + 1 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255);
$t9 = $l2 + 12; if ($t9 + 4 > $__hbN) __oob($t9);
$l5 = unpack('V', $__hbM, $t9)[1];
$t10 = $l2 + 16; if ($t10 + 4 > $__hbN) __oob($t10);
$l6 = unpack('V', $__hbM, $t10)[1];
$t11 = $l2 + 20; if ($t11 + 8 > $__hbN) __oob($t11);
$l14 = unpack('P', $__hbM, $t11)[1];
f283($l0, 132);
do {
do {
$t12 = f334($l0, 40);
$t13 = ($t12 === 0);
if ($t13) { break 1; }
$t14 = $l0 + 296; if ($t14 + 1 > $__hbN) __oob($t14);
$t15 = f905(ord($__hbM[$t14]));
$t16 = ($t15 === 0);
if ($t16) { break 1; }
f380(($l2 + 80) & 0xFFFFFFFF, $l0);
$t17 = $l2 + 108; if ($t17 + 1 > $__hbN) __oob($t17);
$l7 = ord($__hbM[$t17]);
f1051(($l2 + 36) & 0xFFFFFFFF, $l0);
break 2;
} while (false);
$l7 = 2;
$t18 = $l2 + 64; $t19 = 2; if ($t18 + 1 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255);
} while (false);
do {
$t20 = (($l7 & 255) !== 2);
if ($t20) { break 1; }
$l8 = __mul32($l6, 88);
$l9 = ($l0 + 320) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
$t21 = ($l8 === $l4);
if ($t21) { break 2; }
do {
do {
do {
do {
$l10 = ($l5 + $l4) & 0xFFFFFFFF;
$l11 = ($l10 + 8) & 0xFFFFFFFF;
$t22 = $l11; if ($t22 + 1 > $__hbN) __oob($t22);
$t23 = ord($__hbM[$t22]);
if ($t23 === 0) { break 1; } elseif ($t23 === 1) { break 4; } elseif ($t23 === 2) { break 2; } else { break 1; }
} while (false);
do {
do {
$t24 = (($l10 + 20) & 0xFFFFFFFF); if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = (($l10 + 24) & 0xFFFFFFFF); if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = f1078(unpack('V', $__hbM, $t24)[1], unpack('V', $__hbM, $t25)[1]);
$l12 = $t26 & 255;
$t27 = f892($l12);
$t28 = $t27;
if ($t28) { break 1; }
$l12 = ($l12 + 4294967216) & 0xFFFFFFFF;
$t29 = ($l12 > 7);
if ($t29) { break 2; }
$t30 = ($l12 === 2);
if ($t30) { break 2; }
} while (false);
f1079(($l2 + 68) & 0xFFFFFFFF, $l11);
$t31 = $l2 + 76; if ($t31 + 4 > $__hbN) __oob($t31);
$l12 = unpack('V', $__hbM, $t31)[1];
$t32 = $l2 + 72; if ($t32 + 4 > $__hbN) __oob($t32);
$l13 = unpack('V', $__hbM, $t32)[1];
f1079(($l2 + 12) & 0xFFFFFFFF, ($l10 + 44) & 0xFFFFFFFF);
$t33 = $l2 + 16; if ($t33 + 4 > $__hbN) __oob($t33);
$t34 = $l2 + 20; if ($t34 + 4 > $__hbN) __oob($t34);
$t35 = (($l10 + 12) & 0xFFFFFFFF); if ($t35 + 4 > $__hbN) __oob($t35);
$t36 = (($l10 + 16) & 0xFFFFFFFF); if ($t36 + 4 > $__hbN) __oob($t36);
$t37 = f1080($l13, $l12, unpack('V', $__hbM, $t33)[1], unpack('V', $__hbM, $t34)[1], unpack('V', $__hbM, $t35)[1], unpack('V', $__hbM, $t36)[1]);
f306($l9, $t37);
f26(($l2 + 12) & 0xFFFFFFFF);
f26(($l2 + 68) & 0xFFFFFFFF);
} while (false);
$t38 = $l11; $t39 = 1; if ($t38 + 1 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255);
$t40 = (($l10 + 32) & 0xFFFFFFFF); $t41 = 4294967295; if ($t40 + 8 > $__hbN) __oob($t40);
__st64($__hbM, $t40, $t41);
break 2;
} while (false);
f1079(($l2 + 68) & 0xFFFFFFFF, $l11);
$t42 = $l2 + 76; if ($t42 + 4 > $__hbN) __oob($t42);
$l11 = unpack('V', $__hbM, $t42)[1];
$t43 = $l2 + 72; if ($t43 + 4 > $__hbN) __oob($t43);
$l12 = unpack('V', $__hbM, $t43)[1];
f1079(($l2 + 12) & 0xFFFFFFFF, ($l10 + 44) & 0xFFFFFFFF);
$t44 = $l2 + 16; if ($t44 + 4 > $__hbN) __oob($t44);
$t45 = $l2 + 20; if ($t45 + 4 > $__hbN) __oob($t45);
$t46 = (($l10 + 12) & 0xFFFFFFFF); if ($t46 + 4 > $__hbN) __oob($t46);
$t47 = (($l10 + 16) & 0xFFFFFFFF); if ($t47 + 4 > $__hbN) __oob($t47);
$t48 = f1081($l12, $l11, unpack('V', $__hbM, $t44)[1], unpack('V', $__hbM, $t45)[1], unpack('V', $__hbM, $t46)[1], unpack('V', $__hbM, $t47)[1]);
f306($l9, $t48);
f26(($l2 + 12) & 0xFFFFFFFF);
f26(($l2 + 68) & 0xFFFFFFFF);
} while (false);
$l4 = ($l4 + 88) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
f2953(1067337, 40, 1069396);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f807($l0);
$t49 = $l0 + 548; if ($t49 + 4 > $__hbN) __oob($t49);
$l8 = unpack('V', $__hbM, $t49)[1];
$t50 = $l0 + 544; if ($t50 + 4 > $__hbN) __oob($t50);
$l11 = unpack('V', $__hbM, $t50)[1];
$t51 = f1074(($l2 + 36) & 0xFFFFFFFF, $l11);
$l9 = $t51;
do {
do {
do {
$t52 = $l11 + 8; if ($t52 + 4 > $__hbN) __oob($t52);
$l10 = unpack('V', $__hbM, $t52)[1];
$t53 = $l10 + 16; if ($t53 + 4 > $__hbN) __oob($t53);
$l4 = unpack('V', $__hbM, $t53)[1];
$t54 = ($l4 < 76);
if ($t54) { break 1; }
$l4 = (($l4 + 4294967220) & 0xFFFFFFFF) & 4294967292;
$t55 = $l10; if ($t55 + 4 > $__hbN) __oob($t55);
$t56 = ($l4 < (unpack('V', $__hbM, $t55)[1]));
if ($t56) { break 1; }
$t57 = $l10 + 16; $t58 = $l4; if ($t57 + 4 > $__hbN) __oob($t57);
$__hbM[$t57] = chr($t58 & 255); $__hbM[$t57 + 1] = chr(($t58 >> 8) & 255); $__hbM[$t57 + 2] = chr(($t58 >> 16) & 255); $__hbM[$t57 + 3] = chr(($t58 >> 24) & 255);
break 2;
} while (false);
$t59 = f2853($l11, 4, 76);
$l4 = $t59;
$t60 = ($l4 === 0);
if ($t60) { break 2; }
} while (false);
$t61 = $l4 + 24; $t62 = $l14; if ($t61 + 8 > $__hbN) __oob($t61);
__st64($__hbM, $t61, $t62);
$t63 = $l4 + 20; $t64 = $l6; if ($t63 + 4 > $__hbN) __oob($t63);
$__hbM[$t63] = chr($t64 & 255); $__hbM[$t63 + 1] = chr(($t64 >> 8) & 255); $__hbM[$t63 + 2] = chr(($t64 >> 16) & 255); $__hbM[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l4 + 16; $t66 = $l5; if ($t65 + 4 > $__hbN) __oob($t65);
$__hbM[$t65] = chr($t66 & 255); $__hbM[$t65 + 1] = chr(($t66 >> 8) & 255); $__hbM[$t65 + 2] = chr(($t66 >> 16) & 255); $__hbM[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l4 + 12; $t68 = 0; if ($t67 + 4 > $__hbN) __oob($t67);
$__hbM[$t67] = chr($t68 & 255); $__hbM[$t67 + 1] = chr(($t68 >> 8) & 255); $__hbM[$t67 + 2] = chr(($t68 >> 16) & 255); $__hbM[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l4 + 8; $t70 = 31; if ($t69 + 1 > $__hbN) __oob($t69);
$__hbM[$t69] = chr($t70 & 255);
$t71 = $l4 + 4; $t72 = $l8; if ($t71 + 4 > $__hbN) __oob($t71);
$__hbM[$t71] = chr($t72 & 255); $__hbM[$t71 + 1] = chr(($t72 >> 8) & 255); $__hbM[$t71 + 2] = chr(($t72 >> 16) & 255); $__hbM[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l4; $t74 = $l1; if ($t73 + 4 > $__hbN) __oob($t73);
$__hbM[$t73] = chr($t74 & 255); $__hbM[$t73 + 1] = chr(($t74 >> 8) & 255); $__hbM[$t73 + 2] = chr(($t74 >> 16) & 255); $__hbM[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l2 + 80; if ($t75 + 8 > $__hbN) __oob($t75);
$t76 = $l4 + 32; $t77 = unpack('P', $__hbM, $t75)[1]; if ($t76 + 8 > $__hbN) __oob($t76);
__st64($__hbM, $t76, $t77);
$t78 = $l2 + 88; if ($t78 + 8 > $__hbN) __oob($t78);
$t79 = $l4 + 40; $t80 = unpack('P', $__hbM, $t78)[1]; if ($t79 + 8 > $__hbN) __oob($t79);
__st64($__hbM, $t79, $t80);
$t81 = $l2 + 96; if ($t81 + 8 > $__hbN) __oob($t81);
$t82 = $l4 + 48; $t83 = unpack('P', $__hbM, $t81)[1]; if ($t82 + 8 > $__hbN) __oob($t82);
__st64($__hbM, $t82, $t83);
$t84 = $l2 + 104; if ($t84 + 4 > $__hbN) __oob($t84);
$t85 = $l4 + 56; $t86 = unpack('V', $__hbM, $t84)[1]; if ($t85 + 4 > $__hbN) __oob($t85);
$__hbM[$t85] = chr($t86 & 255); $__hbM[$t85 + 1] = chr(($t86 >> 8) & 255); $__hbM[$t85 + 2] = chr(($t86 >> 16) & 255); $__hbM[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l4 + 60; $t88 = $l7; if ($t87 + 1 > $__hbN) __oob($t87);
$__hbM[$t87] = chr($t88 & 255);
$l10 = ($l2 + 109) & 0xFFFFFFFF;
$t89 = $l10; if ($t89 + 2 > $__hbN) __oob($t89);
$t90 = $l4 + 61; $t91 = (ord($__hbM[$t89]) | (ord($__hbM[$t89 + 1]) << 8)); if ($t90 + 2 > $__hbN) __oob($t90);
$__hbM[$t90] = chr($t91 & 255); $__hbM[$t90 + 1] = chr(($t91 >> 8) & 255);
$t92 = $l10 + 2; if ($t92 + 1 > $__hbN) __oob($t92);
$t93 = $l4 + 63; $t94 = ord($__hbM[$t92]); if ($t93 + 1 > $__hbN) __oob($t93);
$__hbM[$t93] = chr($t94 & 255);
$t95 = $l4 + 72; $t96 = $l3; if ($t95 + 1 > $__hbN) __oob($t95);
$__hbM[$t95] = chr($t96 & 255);
$t97 = $l4 + 68; $t98 = 4294967295; if ($t97 + 4 > $__hbN) __oob($t97);
$__hbM[$t97] = chr($t98 & 255); $__hbM[$t97 + 1] = chr(($t98 >> 8) & 255); $__hbM[$t97 + 2] = chr(($t98 >> 16) & 255); $__hbM[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l4 + 64; $t100 = $l9; if ($t99 + 4 > $__hbN) __oob($t99);
$__hbM[$t99] = chr($t100 & 255); $__hbM[$t99 + 1] = chr(($t100 >> 8) & 255); $__hbM[$t99 + 2] = chr(($t100 >> 16) & 255); $__hbM[$t99 + 3] = chr(($t100 >> 24) & 255);
do {
$t101 = $l0 + 553; if ($t101 + 1 > $__hbN) __oob($t101);
$t102 = (__s32((__s8_32(ord($__hbM[$t101])))) >= __s32(0));
if ($t102) { break 1; }
f739(($l0 + 360) & 0xFFFFFFFF, $l4);
} while (false);
$__hbG0 = ($l2 + 112) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1066($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__hbG0 - 112) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = f1077($l0);
$l3 = $t0;
f337($l0);
do {
do {
$t1 = f334($l0, 50);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = $l2 + 12; $t4 = 255; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
break 2;
} while (false);
f1075(($l2 + 12) & 0xFFFFFFFF, $l0);
} while (false);
f283($l0, 40);
f380(($l2 + 48) & 0xFFFFFFFF, $l0);
f1051(($l2 + 80) & 0xFFFFFFFF, $l0);
f807($l0);
$t5 = $l0 + 548; if ($t5 + 4 > $__hbN) __oob($t5);
$l4 = unpack('V', $__hbM, $t5)[1];
$t6 = $l0 + 544; if ($t6 + 4 > $__hbN) __oob($t6);
$l5 = unpack('V', $__hbM, $t6)[1];
$t7 = f1074(($l2 + 80) & 0xFFFFFFFF, $l5);
$l6 = $t7;
do {
do {
do {
$t8 = $l5 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l7 = unpack('V', $__hbM, $t8)[1];
$t9 = $l7 + 16; if ($t9 + 4 > $__hbN) __oob($t9);
$l8 = unpack('V', $__hbM, $t9)[1];
$t10 = ($l8 < 88);
if ($t10) { break 1; }
$l8 = (($l8 + 4294967208) & 0xFFFFFFFF) & 4294967292;
$t11 = $l7; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l8 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
$t13 = $l7 + 16; $t14 = $l8; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
break 2;
} while (false);
$t15 = f2853($l5, 4, 88);
$l8 = $t15;
$t16 = ($l8 === 0);
if ($t16) { break 2; }
} while (false);
$t17 = $l8 + 4; $t18 = $l4; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l8; $t20 = $l1; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
__copy($__hbM, ($l8 + 8) & 0xFFFFFFFF, ($l2 + 12) & 0xFFFFFFFF, 36);
$t21 = $l8 + 84; $t22 = $l3; if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
$t23 = $l8 + 80; $t24 = 4294967295; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l8 + 76; $t26 = $l6; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l2 + 72; if ($t27 + 8 > $__hbN) __oob($t27);
$t28 = $l8 + 68; $t29 = unpack('P', $__hbM, $t27)[1]; if ($t28 + 8 > $__hbN) __oob($t28);
__st64($__hbM, $t28, $t29);
$t30 = $l2 + 64; if ($t30 + 8 > $__hbN) __oob($t30);
$t31 = $l8 + 60; $t32 = unpack('P', $__hbM, $t30)[1]; if ($t31 + 8 > $__hbN) __oob($t31);
__st64($__hbM, $t31, $t32);
$t33 = $l2 + 56; if ($t33 + 8 > $__hbN) __oob($t33);
$t34 = $l8 + 52; $t35 = unpack('P', $__hbM, $t33)[1]; if ($t34 + 8 > $__hbN) __oob($t34);
__st64($__hbM, $t34, $t35);
$t36 = $l2 + 48; if ($t36 + 8 > $__hbN) __oob($t36);
$t37 = $l8 + 44; $t38 = unpack('P', $__hbM, $t36)[1]; if ($t37 + 8 > $__hbN) __oob($t37);
__st64($__hbM, $t37, $t38);
do {
$t39 = $l0 + 553; if ($t39 + 1 > $__hbN) __oob($t39);
$t40 = (__s32((__s8_32(ord($__hbM[$t39])))) > __s32(4294967295));
if ($t40) { break 1; }
f738(($l0 + 360) & 0xFFFFFFFF, $l8);
} while (false);
$__hbG0 = ($l2 + 112) & 0xFFFFFFFF;
$s0 = $l8;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1067($l0, $l1) {
$t0 = f447(1079152, 97);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1068($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l1 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l1 + 28; $t1 = 21; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l1 + 24; $t3 = ($l0 + 8) & 0xFFFFFFFF; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
f743(($l1 + 12) & 0xFFFFFFFF, 1063526, ($l1 + 24) & 0xFFFFFFFF);
$t4 = f510(1076307, ($l1 + 12) & 0xFFFFFFFF);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = f2628($t4, unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1]);
$t8 = f2633($t7, 1076311, 30);
$l0 = $t8;
$__hbG0 = ($l1 + 32) & 0xFFFFFFFF;
return $l0;
}

function f1069($l0, $l1) {
$t0 = f447(1082088, 65);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1070($l0, $l1) {
$t0 = f509(1080340, 5, 1080345, 51);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

