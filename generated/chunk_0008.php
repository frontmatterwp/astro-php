<?php
namespace AstroValidation;
function f318($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l2;
$l3 = ($l2 + 16) & 0xFFFFFFFF;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
do {
do {
$t1 = $l1 + 296; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) !== 160);
if ($t2) { break 1; }
f380(($l2 + 48) & 0xFFFFFFFF, $l1);
$t3 = $l2 + 72; if ($t3 + 8 > $__hbN) __oob($t3);
$t4 = $l3 + 24; $t5 = unpack('P', $__hbM, $t3)[1]; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$t6 = $l2 + 64; if ($t6 + 8 > $__hbN) __oob($t6);
$t7 = $l3 + 16; $t8 = unpack('P', $__hbM, $t6)[1]; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
$t9 = $l2 + 56; if ($t9 + 8 > $__hbN) __oob($t9);
$t10 = $l3 + 8; $t11 = unpack('P', $__hbM, $t9)[1]; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
$t12 = $l2 + 48; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l3; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$l3 = 1;
break 2;
} while (false);
f864(($l2 + 48) & 0xFFFFFFFF, $l1);
$t15 = $l2 + 64; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l3 + 16; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l2 + 56; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l3 + 8; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l2 + 48; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l3; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$l3 = 0;
} while (false);
f283($l1, 99);
do {
do {
$t24 = $l1 + 296; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = (((((unpack('P', $__hbM, $t24)[1]) & 0xFFFFFFFF)) & 255) === 160);
if ($t25) { break 1; }
$t26 = $l1 + 288; if ($t26 + 8 > $__hbN) __oob($t26);
$l5 = unpack('P', $__hbM, $t26)[1];
$t27 = f1050(($l5 & 0xFFFFFFFF), ((__shru64($l5, 32)) & 0xFFFFFFFF));
f276($l0, $l1, $t27);
break 2;
} while (false);
f380(($l0 + 44) & 0xFFFFFFFF, $l1);
$t28 = $l0 + 8; $t29 = $l3; if ($t28 + 1 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255);
$t30 = $l0; $t31 = $l4; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l1 + 548; if ($t32 + 4 > $__hbN) __oob($t32);
$t33 = $l0 + 4; $t34 = unpack('V', $__hbM, $t32)[1]; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
__copy($__hbM, ($l0 + 9) & 0xFFFFFFFF, ($l2 + 13) & 0xFFFFFFFF, 35);
$t35 = $l0 + 76; $t36 = 4294967295; if ($t35 + 4 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255); $__hbM[$t35 + 1] = chr(($t36 >> 8) & 255); $__hbM[$t35 + 2] = chr(($t36 >> 16) & 255); $__hbM[$t35 + 3] = chr(($t36 >> 24) & 255);
} while (false);
$__hbG0 = ($l2 + 80) & 0xFFFFFFFF;
}

function f319($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
do {
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l2 !== (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$t3 = f715($l0, $l2, 1);
$t4 = (($t3 & 255) !== 2);
if ($t4) { break 2; }
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l2 = unpack('V', $__hbM, $t5)[1];
} while (false);
$t6 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
__copy($__hbM, ((unpack('V', $__hbM, $t6)[1]) + (__mul32($l2, 80))) & 0xFFFFFFFF, $l1, 80);
$t7 = $l0 + 4; $t8 = ($l2 + 1) & 0xFFFFFFFF; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
}

function f320($l0, $l1, $l2, $l3, $l4, $l5) {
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
f321(($l6 + 24) & 0xFFFFFFFF, $l1);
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

function f321($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
do {
$t0 = $l1 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$l2 = ord($__hbM[$t0]);
$t1 = ($l2 !== 102);
if ($t1) { break 1; }
$t2 = f840($l1);
$l1 = $t2;
break 2;
} while (false);
$t3 = f1096($l1);
$l1 = $t3;
} while (false);
$t4 = $l0 + 4; $t5 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = (int)(($l2 === 102)); if ($t6 + 1 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255);
}

function f322($l0, $l1, $l2, $l3, $l4, $l5) {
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
f323(($l6 + 24) & 0xFFFFFFFF, $l1);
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

function f323($l0, $l1) {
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
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
do {
do {
$t0 = f1156($l1);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = $l1 + 288; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
f1157(($l2 + 40) & 0xFFFFFFFF, $l1);
$t3 = $l2 + 44; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
$t4 = $l2 + 40; if ($t4 + 1 > $__hbN) __oob($t4);
$l5 = ord($__hbM[$t4]);
$t5 = $l1 + 553; if ($t5 + 1 > $__hbN) __oob($t5);
$t6 = (((ord($__hbM[$t5])) & 32) === 0);
if ($t6) { break 2; }
break 3;
} while (false);
f1158(($l2 + 8) & 0xFFFFFFFF, $l1);
$t7 = $l2 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$l1 = unpack('V', $__hbM, $t7)[1];
$t8 = $l2 + 8; if ($t8 + 1 > $__hbN) __oob($t8);
$l5 = ord($__hbM[$t8]);
break 3;
} while (false);
$t9 = $l1 + 297; if ($t9 + 1 > $__hbN) __oob($t9);
$t10 = (ord($__hbM[$t9])) & 1;
if ($t10) { break 1; }
$t11 = f334($l1, 19);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$t13 = $l1 + 553; if ($t13 + 1 > $__hbN) __oob($t13);
$l6 = ord($__hbM[$t13]);
$t14 = $l1 + 553; $t15 = $l6 | 32; if ($t14 + 1 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255);
f323(($l2 + 32) & 0xFFFFFFFF, $l1);
$t16 = $l2 + 36; if ($t16 + 4 > $__hbN) __oob($t16);
$l7 = unpack('V', $__hbM, $t16)[1];
$t17 = $l2 + 32; if ($t17 + 1 > $__hbN) __oob($t17);
$l8 = ord($__hbM[$t17]);
$t18 = $l1 + 553; $t19 = $l6; if ($t18 + 1 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255);
$t20 = $l1 + 288; if ($t20 + 8 > $__hbN) __oob($t20);
$l15 = unpack('P', $__hbM, $t20)[1];
f283($l1, 126);
$t21 = $l1 + 553; if ($t21 + 1 > $__hbN) __oob($t21);
$l6 = ord($__hbM[$t21]);
$t22 = $l1 + 553; $t23 = $l6 & 223; if ($t22 + 1 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255);
f323(($l2 + 24) & 0xFFFFFFFF, $l1);
$t24 = $l2 + 28; if ($t24 + 4 > $__hbN) __oob($t24);
$l9 = unpack('V', $__hbM, $t24)[1];
$t25 = $l2 + 24; if ($t25 + 1 > $__hbN) __oob($t25);
$l10 = ord($__hbM[$t25]);
$t26 = $l1 + 553; $t27 = $l6; if ($t26 + 1 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255);
f801($l1, ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
$t28 = $l1 + 553; if ($t28 + 1 > $__hbN) __oob($t28);
$l6 = ord($__hbM[$t28]);
$t29 = $l1 + 553; $t30 = $l6 & 223; if ($t29 + 1 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255);
f323(($l2 + 16) & 0xFFFFFFFF, $l1);
$t31 = $l2 + 20; if ($t31 + 4 > $__hbN) __oob($t31);
$l11 = unpack('V', $__hbM, $t31)[1];
$t32 = $l2 + 16; if ($t32 + 1 > $__hbN) __oob($t32);
$l12 = ord($__hbM[$t32]);
$t33 = $l1 + 553; $t34 = $l6; if ($t33 + 1 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255);
$t35 = $l1 + 548; if ($t35 + 4 > $__hbN) __oob($t35);
$l13 = unpack('V', $__hbM, $t35)[1];
do {
do {
do {
$t36 = $l1 + 544; if ($t36 + 4 > $__hbN) __oob($t36);
$l14 = unpack('V', $__hbM, $t36)[1];
$t37 = $l14 + 8; if ($t37 + 4 > $__hbN) __oob($t37);
$l6 = unpack('V', $__hbM, $t37)[1];
$t38 = $l6 + 16; if ($t38 + 4 > $__hbN) __oob($t38);
$l1 = unpack('V', $__hbM, $t38)[1];
$t39 = ($l1 < 48);
if ($t39) { break 1; }
$l1 = (($l1 + 4294967248) & 0xFFFFFFFF) & 4294967292;
$t40 = $l6; if ($t40 + 4 > $__hbN) __oob($t40);
$t41 = ($l1 < (unpack('V', $__hbM, $t40)[1]));
if ($t41) { break 1; }
$t42 = $l6 + 16; $t43 = $l1; if ($t42 + 4 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255); $__hbM[$t42 + 1] = chr(($t43 >> 8) & 255); $__hbM[$t42 + 2] = chr(($t43 >> 16) & 255); $__hbM[$t42 + 3] = chr(($t43 >> 24) & 255);
break 2;
} while (false);
$t44 = f2853($l14, 4, 48);
$l1 = $t44;
$t45 = ($l1 === 0);
if ($t45) { break 2; }
} while (false);
$t46 = $l1 + 40; $t47 = 4294967295; if ($t46 + 8 > $__hbN) __oob($t46);
__st64($__hbM, $t46, $t47);
$t48 = $l1 + 36; $t49 = $l11; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l1 + 32; $t51 = $l12; if ($t50 + 1 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255);
$t52 = $l1 + 28; $t53 = $l9; if ($t52 + 4 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255); $__hbM[$t52 + 1] = chr(($t53 >> 8) & 255); $__hbM[$t52 + 2] = chr(($t53 >> 16) & 255); $__hbM[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l1 + 24; $t55 = $l10; if ($t54 + 1 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255);
$t56 = $l1 + 20; $t57 = $l7; if ($t56 + 4 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255); $__hbM[$t56 + 1] = chr(($t57 >> 8) & 255); $__hbM[$t56 + 2] = chr(($t57 >> 16) & 255); $__hbM[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l1 + 16; $t59 = $l8; if ($t58 + 1 > $__hbN) __oob($t58);
$__hbM[$t58] = chr($t59 & 255);
$t60 = $l1 + 12; $t61 = $l4; if ($t60 + 4 > $__hbN) __oob($t60);
$__hbM[$t60] = chr($t61 & 255); $__hbM[$t60 + 1] = chr(($t61 >> 8) & 255); $__hbM[$t60 + 2] = chr(($t61 >> 16) & 255); $__hbM[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l1 + 8; $t63 = $l5; if ($t62 + 1 > $__hbN) __oob($t62);
$__hbM[$t62] = chr($t63 & 255);
$t64 = $l1 + 4; $t65 = $l13; if ($t64 + 4 > $__hbN) __oob($t64);
$__hbM[$t64] = chr($t65 & 255); $__hbM[$t64 + 1] = chr(($t65 >> 8) & 255); $__hbM[$t64 + 2] = chr(($t65 >> 16) & 255); $__hbM[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l1; $t67 = $l3; if ($t66 + 4 > $__hbN) __oob($t66);
$__hbM[$t66] = chr($t67 & 255); $__hbM[$t66 + 1] = chr(($t67 >> 8) & 255); $__hbM[$t66 + 2] = chr(($t67 >> 16) & 255); $__hbM[$t66 + 3] = chr(($t67 >> 24) & 255);
$l5 = 15;
break 3;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = $l4;
} while (false);
$t68 = $l0; $t69 = $l5; if ($t68 + 1 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255);
$t70 = $l0 + 4; $t71 = $l1; if ($t70 + 4 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255); $__hbM[$t70 + 1] = chr(($t71 >> 8) & 255); $__hbM[$t70 + 2] = chr(($t71 >> 16) & 255); $__hbM[$t70 + 3] = chr(($t71 >> 24) & 255);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f324($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__hbG0 - 112) & 0xFFFFFFFF;
$__hbG0 = $l6;
$l7 = 0;
$t0 = $l6 + 44; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 36; $t3 = 4; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l1 + 544; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l6 + 48; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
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
$t12 = $l6 + 44; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l6 + 36; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l0; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$l1 = 16;
break 2;
} while (false);
f325(($l6 + 52) & 0xFFFFFFFF, $l1);
f326(($l6 + 36) & 0xFFFFFFFF, ($l6 + 52) & 0xFFFFFFFF);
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
$t23 = $l6 + 44; if ($t23 + 8 > $__hbN) __oob($t23);
$t24 = $l0 + 8; $t25 = unpack('P', $__hbM, $t23)[1]; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
$t26 = $l6 + 36; if ($t26 + 8 > $__hbN) __oob($t26);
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
$t38 = $l6 + 44; if ($t38 + 8 > $__hbN) __oob($t38);
$t39 = $l0 + 8; $t40 = unpack('P', $__hbM, $t38)[1]; if ($t39 + 8 > $__hbN) __oob($t39);
__st64($__hbM, $t39, $t40);
$t41 = $l6 + 36; if ($t41 + 8 > $__hbN) __oob($t41);
$t42 = $l0; $t43 = unpack('P', $__hbM, $t41)[1]; if ($t42 + 8 > $__hbN) __oob($t42);
__st64($__hbM, $t42, $t43);
break 3;
} while (false);
f297($l1, $l3);
do {
$t44 = $l1 + 296; if ($t44 + 1 > $__hbN) __oob($t44);
$t45 = ($l8 === (ord($__hbM[$t44])));
if ($t45) { break 1; }
f325(($l6 + 52) & 0xFFFFFFFF, $l1);
f326(($l6 + 36) & 0xFFFFFFFF, ($l6 + 52) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
$t46 = $l6 + 36; if ($t46 + 8 > $__hbN) __oob($t46);
$t47 = $l0; $t48 = unpack('P', $__hbM, $t46)[1]; if ($t47 + 8 > $__hbN) __oob($t47);
__st64($__hbM, $t47, $t48);
$t49 = $l6 + 44; if ($t49 + 8 > $__hbN) __oob($t49);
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
$__hbG0 = ($l6 + 112) & 0xFFFFFFFF;
}

function f325($l0, $l1) {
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
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l9 = unpack('P', $__hbM, $t0)[1];
f914(($l2 + 28) & 0xFFFFFFFF, $l1, 1, 0);
do {
$t1 = $l2 + 44; if ($t1 + 2 > $__hbN) __oob($t1);
$t2 = ((((ord($__hbM[$t1]) | (ord($__hbM[$t1 + 1]) << 8))) & 57855) === 0);
if ($t2) { break 1; }
f663($l1, ($l2 + 28) & 0xFFFFFFFF, 3584, 0);
} while (false);
f891(($l0 + 8) & 0xFFFFFFFF, $l1);
f1202(($l2 + 16) & 0xFFFFFFFF, $l1);
$t3 = $l2 + 16; if ($t3 + 1 > $__hbN) __oob($t3);
$l3 = ord($__hbM[$t3]);
$t4 = $l2 + 20; if ($t4 + 4 > $__hbN) __oob($t4);
$l4 = unpack('V', $__hbM, $t4)[1];
f1195(($l2 + 8) & 0xFFFFFFFF, $l1);
$t5 = $l1 + 548; if ($t5 + 4 > $__hbN) __oob($t5);
$l1 = unpack('V', $__hbM, $t5)[1];
$t6 = $l2 + 8; if ($t6 + 1 > $__hbN) __oob($t6);
$l5 = ord($__hbM[$t6]);
$t7 = $l2 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$l6 = unpack('V', $__hbM, $t7)[1];
$t8 = f1017(($l2 + 28) & 0xFFFFFFFF, 5);
$l7 = $t8;
$t9 = f1017(($l2 + 28) & 0xFFFFFFFF, 11);
$l8 = $t9;
$t10 = f1017(($l2 + 28) & 0xFFFFFFFF, 3);
$t11 = $l0 + 58; $t12 = $t10; if ($t11 + 1 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255);
$t13 = $l0 + 57; $t14 = $l8; if ($t13 + 1 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255);
$t15 = $l0 + 56; $t16 = $l7; if ($t15 + 1 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255);
$t17 = $l0 + 52; $t18 = 4294967295; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 48; $t20 = $l6; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 44; $t22 = $l5; if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
$t23 = $l0 + 40; $t24 = $l4; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0 + 36; $t26 = $l3; if ($t25 + 1 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255);
$t27 = $l0 + 4; $t28 = $l1; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0; $t30 = $l9; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f326($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
do {
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l2 !== (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$t3 = f721($l0, $l2, 1);
$t4 = (($t3 & 255) !== 2);
if ($t4) { break 2; }
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l2 = unpack('V', $__hbM, $t5)[1];
} while (false);
$t6 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
__copy($__hbM, ((unpack('V', $__hbM, $t6)[1]) + (__mul32($l2, 60))) & 0xFFFFFFFF, $l1, 60);
$t7 = $l0 + 4; $t8 = ($l2 + 1) & 0xFFFFFFFF; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
}

function f327($l0, $l1, $l2, $l3, $l4, $l5) {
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
$t0 = $l6 + 32; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 24; $t3 = 4; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l1 + 544; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l6 + 36; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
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
$t12 = $l6 + 32; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l6 + 24; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l0; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$l1 = 16;
break 2;
} while (false);
f328(($l6 + 40) & 0xFFFFFFFF, $l1);
f329(($l6 + 24) & 0xFFFFFFFF, ($l6 + 40) & 0xFFFFFFFF);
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
$t23 = $l6 + 32; if ($t23 + 8 > $__hbN) __oob($t23);
$t24 = $l0 + 8; $t25 = unpack('P', $__hbM, $t23)[1]; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
$t26 = $l6 + 24; if ($t26 + 8 > $__hbN) __oob($t26);
$t27 = $l0; $t28 = unpack('P', $__hbM, $t26)[1]; if ($t27 + 8 > $__hbN) __oob($t27);
__st64($__hbM, $t27, $t28);
break 3;
} while (false);
do {
$t29 = (($l3 & 255) === $l7);
if ($t29) { break 1; }
f295(($l6 + 16) & 0xFFFFFFFF, $l2);
f295(($l6 + 8) & 0xFFFFFFFF, $l3);
f295($l6, $l9);
$t30 = $l6 + 16; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = $l6 + 20; if ($t31 + 4 > $__hbN) __oob($t31);
$t32 = $l6 + 8; if ($t32 + 4 > $__hbN) __oob($t32);
$t33 = $l6 + 12; if ($t33 + 4 > $__hbN) __oob($t33);
$t34 = $l6; if ($t34 + 4 > $__hbN) __oob($t34);
$t35 = $l6 + 4; if ($t35 + 4 > $__hbN) __oob($t35);
$t36 = $l1 + 288; if ($t36 + 8 > $__hbN) __oob($t36);
$l10 = unpack('P', $__hbM, $t36)[1];
$t37 = f296(unpack('V', $__hbM, $t30)[1], unpack('V', $__hbM, $t31)[1], unpack('V', $__hbM, $t32)[1], unpack('V', $__hbM, $t33)[1], unpack('V', $__hbM, $t34)[1], unpack('V', $__hbM, $t35)[1], ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF), $l4, $l5);
f267($l1, $t37);
$t38 = $l6 + 32; if ($t38 + 8 > $__hbN) __oob($t38);
$t39 = $l0 + 8; $t40 = unpack('P', $__hbM, $t38)[1]; if ($t39 + 8 > $__hbN) __oob($t39);
__st64($__hbM, $t39, $t40);
$t41 = $l6 + 24; if ($t41 + 8 > $__hbN) __oob($t41);
$t42 = $l0; $t43 = unpack('P', $__hbM, $t41)[1]; if ($t42 + 8 > $__hbN) __oob($t42);
__st64($__hbM, $t42, $t43);
break 3;
} while (false);
f297($l1, $l3);
do {
$t44 = $l1 + 296; if ($t44 + 1 > $__hbN) __oob($t44);
$t45 = ($l8 === (ord($__hbM[$t44])));
if ($t45) { break 1; }
f328(($l6 + 40) & 0xFFFFFFFF, $l1);
f329(($l6 + 24) & 0xFFFFFFFF, ($l6 + 40) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
$t46 = $l6 + 24; if ($t46 + 8 > $__hbN) __oob($t46);
$t47 = $l0; $t48 = unpack('P', $__hbM, $t46)[1]; if ($t47 + 8 > $__hbN) __oob($t47);
__st64($__hbM, $t47, $t48);
$t49 = $l6 + 32; if ($t49 + 8 > $__hbN) __oob($t49);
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

function f328($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
f864(($l2 + 8) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 20; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$t2 = $l2 + 16; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
do {
$t3 = $l1 + 296; if ($t3 + 8 > $__hbN) __oob($t3);
$t4 = (((((unpack('P', $__hbM, $t3)[1]) & 0xFFFFFFFF)) & 255) !== 126);
if ($t4) { break 1; }
$t5 = $l1 + 288; if ($t5 + 8 > $__hbN) __oob($t5);
$l7 = unpack('P', $__hbM, $t5)[1];
$t6 = f1207(($l7 & 0xFFFFFFFF), ((__shru64($l7, 32)) & 0xFFFFFFFF));
f306(($l1 + 320) & 0xFFFFFFFF, $t6);
f337($l1);
} while (false);
do {
do {
$t7 = f963($l1);
$l6 = $t7;
$t8 = ($l6 === 0);
if ($t8) { break 1; }
$t9 = $l0 + 20; $t10 = 4294967295; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 16; $t12 = $l6; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 12; $t14 = $l4; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 8; $t16 = $l5; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; $t18 = $l3; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l1 + 548; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = $l0 + 4; $t21 = unpack('V', $__hbM, $t19)[1]; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
break 2;
} while (false);
f259($l0, $l1);
} while (false);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f329($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
do {
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l2 !== (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$t3 = f638($l0, $l2, 1);
$t4 = (($t3 & 255) !== 2);
if ($t4) { break 2; }
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l2 = unpack('V', $__hbM, $t5)[1];
} while (false);
$t6 = $l0 + 4; $t7 = ($l2 + 1) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; if ($t8 + 4 > $__hbN) __oob($t8);
$l0 = ((unpack('V', $__hbM, $t8)[1]) + (__mul32($l2, 24))) & 0xFFFFFFFF;
$t9 = $l1; if ($t9 + 8 > $__hbN) __oob($t9);
$t10 = $l0; $t11 = unpack('P', $__hbM, $t9)[1]; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
$t12 = $l1 + 8; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l1 + 16; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l0 + 16; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
}

function f330($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l6;
$l7 = 0;
$t0 = $l6 + 44; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 36; $t3 = 4; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l1 + 544; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l6 + 48; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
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
$t12 = $l6 + 44; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l6 + 36; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l0; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$l1 = 16;
break 2;
} while (false);
f331(($l6 + 52) & 0xFFFFFFFF, $l1);
f332(($l6 + 36) & 0xFFFFFFFF, ($l6 + 52) & 0xFFFFFFFF);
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
$t23 = $l6 + 44; if ($t23 + 8 > $__hbN) __oob($t23);
$t24 = $l0 + 8; $t25 = unpack('P', $__hbM, $t23)[1]; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
$t26 = $l6 + 36; if ($t26 + 8 > $__hbN) __oob($t26);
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
$t38 = $l6 + 44; if ($t38 + 8 > $__hbN) __oob($t38);
$t39 = $l0 + 8; $t40 = unpack('P', $__hbM, $t38)[1]; if ($t39 + 8 > $__hbN) __oob($t39);
__st64($__hbM, $t39, $t40);
$t41 = $l6 + 36; if ($t41 + 8 > $__hbN) __oob($t41);
$t42 = $l0; $t43 = unpack('P', $__hbM, $t41)[1]; if ($t42 + 8 > $__hbN) __oob($t42);
__st64($__hbM, $t42, $t43);
break 3;
} while (false);
f297($l1, $l3);
do {
$t44 = $l1 + 296; if ($t44 + 1 > $__hbN) __oob($t44);
$t45 = ($l8 === (ord($__hbM[$t44])));
if ($t45) { break 1; }
f331(($l6 + 52) & 0xFFFFFFFF, $l1);
f332(($l6 + 36) & 0xFFFFFFFF, ($l6 + 52) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
$t46 = $l6 + 36; if ($t46 + 8 > $__hbN) __oob($t46);
$t47 = $l0; $t48 = unpack('P', $__hbM, $t46)[1]; if ($t47 + 8 > $__hbN) __oob($t47);
__st64($__hbM, $t47, $t48);
$t49 = $l6 + 44; if ($t49 + 8 > $__hbN) __oob($t49);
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
$__hbG0 = ($l6 + 80) & 0xFFFFFFFF;
}

function f331($l0, $l1) {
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
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l7 = unpack('P', $__hbM, $t0)[1];
f1227(($l2 + 8) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = $l2 + 8; if ($t2 + 1 > $__hbN) __oob($t2);
$l4 = ord($__hbM[$t2]);
do {
do {
$t3 = f334($l1, 103);
$t4 = $t3;
if ($t4) { break 1; }
$l5 = 255;
$l6 = 0;
break 2;
} while (false);
f316($l2, $l1);
$t5 = $l2 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l6 = unpack('V', $__hbM, $t5)[1];
$t6 = $l2; if ($t6 + 1 > $__hbN) __oob($t6);
$l5 = ord($__hbM[$t6]);
} while (false);
$t7 = $l0 + 24; $t8 = 4294967295; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 20; $t10 = $l6; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 16; $t12 = $l5; if ($t11 + 1 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255);
$t13 = $l0 + 8; $t14 = $l4; if ($t13 + 1 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255);
$t15 = $l0; $t16 = $l7; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0 + 12; $t18 = $l3; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l1 + 548; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = $l0 + 4; $t21 = unpack('V', $__hbM, $t19)[1]; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f332($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
do {
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l2 !== (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$t3 = f720($l0, $l2, 1);
$t4 = (($t3 & 255) !== 2);
if ($t4) { break 2; }
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l2 = unpack('V', $__hbM, $t5)[1];
} while (false);
$t6 = $l0 + 4; $t7 = ($l2 + 1) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; if ($t8 + 4 > $__hbN) __oob($t8);
$l0 = ((unpack('V', $__hbM, $t8)[1]) + (__mul32($l2, 28))) & 0xFFFFFFFF;
$t9 = $l1; if ($t9 + 8 > $__hbN) __oob($t9);
$t10 = $l0; $t11 = unpack('P', $__hbM, $t9)[1]; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
$t12 = $l1 + 8; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l1 + 16; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l0 + 16; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l1 + 24; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l0 + 24; $t20 = unpack('V', $__hbM, $t18)[1]; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
}

function f333($l0, $l1, $l2, $l3) {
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
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l10 = unpack('P', $__hbM, $t0)[1];
f283($l1, $l2);
$l2 = 0;
$t1 = $l4 + 24; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l4 + 16; $t4 = 4; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
$t5 = $l1 + 544; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l4 + 28; $t7 = unpack('V', $__hbM, $t5)[1]; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$l5 = 4;
$l6 = $l3 & 255;
do {
do {
while (true) {
$t8 = $l1 + 296; if ($t8 + 1 > $__hbN) __oob($t8);
$l7 = ord($__hbM[$t8]);
$t9 = ($l6 === $l7);
if ($t9) { break 2; }
$t10 = ($l7 < 2);
if ($t10) { break 2; }
$t11 = $l1 + 312; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = unpack('V', $__hbM, $t11)[1];
if ($t12) { break 2; }
do {
$t13 = f334($l1, 134);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
while (true) {
$t15 = f334($l1, 134);
$t16 = $t15;
if ($t16) { continue 1; }
break;
}
$t17 = $l1 + 296; if ($t17 + 1 > $__hbN) __oob($t17);
$t18 = ((ord($__hbM[$t17])) === 132);
if ($t18) { break 3; }
} while (false);
f335(($l4 + 8) & 0xFFFFFFFF, $l1);
$t19 = $l4 + 8; if ($t19 + 1 > $__hbN) __oob($t19);
$l7 = ord($__hbM[$t19]);
$t20 = ($l7 === 255);
if ($t20) { break 2; }
$t21 = $l4 + 12; if ($t21 + 4 > $__hbN) __oob($t21);
$l8 = unpack('V', $__hbM, $t21)[1];
do {
$t22 = $l4 + 24; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = ($l2 !== (unpack('V', $__hbM, $t22)[1]));
if ($t23) { break 1; }
$t24 = f292(($l4 + 16) & 0xFFFFFFFF, $l2, 1);
$t25 = (($t24 & 255) !== 2);
if ($t25) { break 4; }
$t26 = $l4 + 16; if ($t26 + 4 > $__hbN) __oob($t26);
$l5 = unpack('V', $__hbM, $t26)[1];
$t27 = $l4 + 20; if ($t27 + 4 > $__hbN) __oob($t27);
$l2 = unpack('V', $__hbM, $t27)[1];
} while (false);
$l9 = ($l5 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t28 = $l9 + 4; $t29 = $l8; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l9; $t31 = $l7; if ($t30 + 1 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t32 = $l4 + 20; $t33 = $l2; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f284($l1, $l3, ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF));
$t34 = $l4 + 24; if ($t34 + 8 > $__hbN) __oob($t34);
$t35 = $l0 + 8; $t36 = unpack('P', $__hbM, $t34)[1]; if ($t35 + 8 > $__hbN) __oob($t35);
__st64($__hbM, $t35, $t36);
$t37 = $l4 + 16; if ($t37 + 8 > $__hbN) __oob($t37);
$t38 = $l0; $t39 = unpack('P', $__hbM, $t37)[1]; if ($t38 + 8 > $__hbN) __oob($t38);
__st64($__hbM, $t38, $t39);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
}

function f334($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
$l2 = $l1 & 255;
$t0 = $l0 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$l3 = ord($__hbM[$t0]);
$t1 = ($l2 !== $l3);
if ($t1) { break 1; }
f297($l0, $l1);
} while (false);
return (int)(($l2 === $l3));
}

function f335($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f998(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = $l2 + 8; if ($t1 + 1 > $__hbN) __oob($t1);
$l4 = ord($__hbM[$t1]);
$t2 = ($l4 !== 1);
if ($t2) { break 1; }
$t3 = $l3 + 32; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = (unpack('V', $__hbM, $t3)[1]) + 52; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = unpack('V', $__hbM, $t4)[1];
if ($t5) { break 1; }
$l5 = ($l3 + 8) & 0xFFFFFFFF;
$t6 = f2538($l5);
$t7 = $t6;
if ($t7) { break 1; }
f2604($l2, $l5);
$l6 = ($l1 + 320) & 0xFFFFFFFF;
$t8 = $l2 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l5 = __mul32((unpack('V', $__hbM, $t8)[1]), 20);
$t9 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$l1 = unpack('V', $__hbM, $t9)[1];
while (true) {
$t10 = ($l5 === 0);
if ($t10) { break 2; }
$t11 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = $l1 + 4; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = f999(unpack('V', $__hbM, $t11)[1], unpack('V', $__hbM, $t12)[1]);
f306($l6, $t13);
$l5 = ($l5 + 4294967276) & 0xFFFFFFFF;
$l1 = ($l1 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t14 = $l0; $t15 = $l4; if ($t14 + 1 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255);
$t16 = $l0 + 4; $t17 = $l3; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f336($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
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
$l5 = ($__hbG0 - 96) & 0xFFFFFFFF;
$__hbG0 = $l5;
$l6 = 0;
$t0 = $l5 + 36; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 28; $t3 = 4; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l1 + 544; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l5 + 40; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$l7 = 4;
$l8 = 1;
do {
do {
do {
while (true) {
$l9 = 255;
while (true) {
$l10 = $l2 & 255;
$t7 = $l1 + 296; if ($t7 + 8 > $__hbN) __oob($t7);
$l11 = ((unpack('P', $__hbM, $t7)[1]) & 0xFFFFFFFF);
$l12 = $l11 & 255;
$t8 = ($l10 === $l12);
if ($t8) { break 4; }
$t9 = ($l12 < 2);
if ($t9) { break 4; }
$t10 = $l1 + 312; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = unpack('V', $__hbM, $t10)[1];
if ($t11) { break 4; }
do {
do {
$t12 = $l8 & 1;
if ($t12) { break 1; }
$t13 = $l1 + 288; if ($t13 + 8 > $__hbN) __oob($t13);
$l15 = unpack('P', $__hbM, $t13)[1];
$t14 = ($l12 !== 100);
if ($t14) { break 2; }
f337($l1);
$t15 = $l1 + 296; if ($t15 + 1 > $__hbN) __oob($t15);
$l11 = ord($__hbM[$t15]);
$t16 = ($l10 !== $l11);
if ($t16) { break 1; }
$l12 = 255;
$t17 = (($l9 & 255) === 255);
if ($t17) { break 7; }
$t18 = $l1 + 553; if ($t18 + 1 > $__hbN) __oob($t18);
$t19 = (ord($__hbM[$t18])) & 64;
if ($t19) { break 6; }
$t20 = f338(($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
f306(($l1 + 320) & 0xFFFFFFFF, $t20);
break 6;
} while (false);
do {
$t21 = (($l9 & 255) === 255);
if ($t21) { break 1; }
$t22 = f339($l14, $l13);
f267($l1, $t22);
break 6;
} while (false);
do {
$t23 = (($l11 & 255) === 102);
if ($t23) { break 1; }
f340(($l5 + 64) & 0xFFFFFFFF, $l1);
do {
$t24 = $l5 + 36; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = ($l6 !== (unpack('V', $__hbM, $t24)[1]));
if ($t25) { break 1; }
$t26 = f341(($l5 + 28) & 0xFFFFFFFF, $l6, 1);
$t27 = (($t26 & 255) !== 2);
if ($t27) { break 6; }
$t28 = $l5 + 28; if ($t28 + 4 > $__hbN) __oob($t28);
$l7 = unpack('V', $__hbM, $t28)[1];
$t29 = $l5 + 32; if ($t29 + 4 > $__hbN) __oob($t29);
$l6 = unpack('V', $__hbM, $t29)[1];
} while (false);
$l12 = ($l7 + (($l6 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t30 = $l5 + 88; if ($t30 + 8 > $__hbN) __oob($t30);
$t31 = $l12 + 24; $t32 = unpack('P', $__hbM, $t30)[1]; if ($t31 + 8 > $__hbN) __oob($t31);
__st64($__hbM, $t31, $t32);
$t33 = $l5 + 80; if ($t33 + 8 > $__hbN) __oob($t33);
$t34 = $l12 + 16; $t35 = unpack('P', $__hbM, $t33)[1]; if ($t34 + 8 > $__hbN) __oob($t34);
__st64($__hbM, $t34, $t35);
$t36 = $l5 + 72; if ($t36 + 8 > $__hbN) __oob($t36);
$t37 = $l12 + 8; $t38 = unpack('P', $__hbM, $t36)[1]; if ($t37 + 8 > $__hbN) __oob($t37);
__st64($__hbM, $t37, $t38);
$t39 = $l5 + 64; if ($t39 + 8 > $__hbN) __oob($t39);
$t40 = $l12; $t41 = unpack('P', $__hbM, $t39)[1]; if ($t40 + 8 > $__hbN) __oob($t40);
__st64($__hbM, $t40, $t41);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t42 = $l5 + 32; $t43 = $l6; if ($t42 + 4 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255); $__hbM[$t42 + 1] = chr(($t43 >> 8) & 255); $__hbM[$t42 + 2] = chr(($t43 >> 16) & 255); $__hbM[$t42 + 3] = chr(($t43 >> 24) & 255);
$l8 = 0;
continue 4;
} while (false);
f342(($l5 + 44) & 0xFFFFFFFF, $l1);
$l8 = 0;
$t44 = $l5 + 52; if ($t44 + 1 > $__hbN) __oob($t44);
$l9 = ord($__hbM[$t44]);
$t45 = $l5 + 48; if ($t45 + 4 > $__hbN) __oob($t45);
$l13 = unpack('V', $__hbM, $t45)[1];
$t46 = $l5 + 44; if ($t46 + 4 > $__hbN) __oob($t46);
$l14 = unpack('V', $__hbM, $t46)[1];
continue 2;
} while (false);
break;
}
break;
}
f295(($l5 + 16) & 0xFFFFFFFF, $l2);
f295(($l5 + 8) & 0xFFFFFFFF, $l11);
$t47 = $l5 + 16; if ($t47 + 4 > $__hbN) __oob($t47);
$t48 = $l5 + 20; if ($t48 + 4 > $__hbN) __oob($t48);
$t49 = $l5 + 8; if ($t49 + 4 > $__hbN) __oob($t49);
$t50 = $l5 + 12; if ($t50 + 4 > $__hbN) __oob($t50);
$t51 = f296(unpack('V', $__hbM, $t47)[1], unpack('V', $__hbM, $t48)[1], 1070196, 1, unpack('V', $__hbM, $t49)[1], unpack('V', $__hbM, $t50)[1], ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF), $l3, $l4);
f267($l1, $t51);
break 2;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = $l9;
} while (false);
$t52 = $l5 + 36; if ($t52 + 8 > $__hbN) __oob($t52);
$t53 = $l0 + 8; $t54 = unpack('P', $__hbM, $t52)[1]; if ($t53 + 8 > $__hbN) __oob($t53);
__st64($__hbM, $t53, $t54);
$t55 = $l5 + 28; if ($t55 + 8 > $__hbN) __oob($t55);
$t56 = $l0; $t57 = unpack('P', $__hbM, $t55)[1]; if ($t56 + 8 > $__hbN) __oob($t56);
__st64($__hbM, $t56, $t57);
$t58 = $l5 + 53; if ($t58 + 8 > $__hbN) __oob($t58);
$t59 = $l0 + 25; $t60 = unpack('P', $__hbM, $t58)[1]; if ($t59 + 8 > $__hbN) __oob($t59);
__st64($__hbM, $t59, $t60);
$t61 = $l5 + 60; if ($t61 + 4 > $__hbN) __oob($t61);
$t62 = $l0 + 32; $t63 = unpack('V', $__hbM, $t61)[1]; if ($t62 + 4 > $__hbN) __oob($t62);
$__hbM[$t62] = chr($t63 & 255); $__hbM[$t62 + 1] = chr(($t63 >> 8) & 255); $__hbM[$t62 + 2] = chr(($t63 >> 16) & 255); $__hbM[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l0 + 24; $t65 = $l12; if ($t64 + 1 > $__hbN) __oob($t64);
$__hbM[$t64] = chr($t65 & 255);
$t66 = $l0 + 20; $t67 = $l13; if ($t66 + 4 > $__hbN) __oob($t66);
$__hbM[$t66] = chr($t67 & 255); $__hbM[$t66 + 1] = chr(($t67 >> 8) & 255); $__hbM[$t66 + 2] = chr(($t67 >> 16) & 255); $__hbM[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l0 + 16; $t69 = $l14; if ($t68 + 4 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255); $__hbM[$t68 + 1] = chr(($t69 >> 8) & 255); $__hbM[$t68 + 2] = chr(($t69 >> 16) & 255); $__hbM[$t68 + 3] = chr(($t69 >> 24) & 255);
$__hbG0 = ($l5 + 96) & 0xFFFFFFFF;
}

function f337($l0) {
global $__hbM, $__hbN;
$t0 = $l0 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
f297($l0, ord($__hbM[$t0]));
}

function f338($l0, $l1) {
$t0 = f939(1078119, 35, $l0, $l1);
return $t0;
}

function f339($l0, $l1) {
$t0 = f447(1077231, 54);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f340($l0, $l1) {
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
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 296; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$t2 = f353($l4);
$l5 = $t2;
f1027(($l2 + 16) & 0xFFFFFFFF, $l1);
$t3 = $l2 + 24; if ($t3 + 1 > $__hbN) __oob($t3);
$l6 = ord($__hbM[$t3]);
$t4 = $l2 + 20; if ($t4 + 4 > $__hbN) __oob($t4);
$l7 = unpack('V', $__hbM, $t4)[1];
$t5 = $l2 + 16; if ($t5 + 1 > $__hbN) __oob($t5);
$l8 = ord($__hbM[$t5]);
do {
do {
do {
$t6 = ($l5 === 0);
if ($t6) { break 1; }
$t7 = $l1 + 296; if ($t7 + 1 > $__hbN) __oob($t7);
$t8 = ((ord($__hbM[$t7])) === 99);
if ($t8) { break 1; }
do {
$t9 = (($l8 & 255) !== 64);
if ($t9) { break 1; }
$t10 = $l1 + 553; if ($t10 + 1 > $__hbN) __oob($t10);
$t11 = $l7; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = $l7 + 4; if ($t12 + 4 > $__hbN) __oob($t12);
f837($l1, $l4, ord($__hbM[$t10]), unpack('V', $__hbM, $t11)[1], unpack('V', $__hbM, $t12)[1]);
$t13 = $l7 + 4; if ($t13 + 4 > $__hbN) __oob($t13);
$l5 = unpack('V', $__hbM, $t13)[1];
$t14 = $l7; if ($t14 + 4 > $__hbN) __oob($t14);
$l4 = unpack('V', $__hbM, $t14)[1];
$t15 = $l1 + 544; if ($t15 + 4 > $__hbN) __oob($t15);
$l9 = unpack('V', $__hbM, $t15)[1];
$t16 = $l7 + 16; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = $l2 + 24; $t18 = unpack('V', $__hbM, $t16)[1]; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l7 + 8; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l2 + 16; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = f410($l9, $l4, $l5, ($l2 + 16) & 0xFFFFFFFF);
$l4 = $t22;
$l5 = 1;
$t23 = $l1 + 553; if ($t23 + 1 > $__hbN) __oob($t23);
$l10 = ord($__hbM[$t23]);
$t24 = $l1 + 553; $t25 = $l10 | 1; if ($t24 + 1 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255);
f1099(($l2 + 8) & 0xFFFFFFFF, $l1, $l3, 0, $l4);
$t26 = $l2 + 12; if ($t26 + 4 > $__hbN) __oob($t26);
$l4 = unpack('V', $__hbM, $t26)[1];
$t27 = $l2 + 8; if ($t27 + 1 > $__hbN) __oob($t27);
$l9 = ord($__hbM[$t27]);
$t28 = $l1 + 553; $t29 = $l10; if ($t28 + 1 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255);
break 3;
} while (false);
f254($l0, $l1);
break 3;
} while (false);
f283($l1, 99);
f1103($l2, $l1);
$l5 = 0;
$t30 = $l2 + 4; if ($t30 + 4 > $__hbN) __oob($t30);
$l4 = unpack('V', $__hbM, $t30)[1];
$t31 = $l2; if ($t31 + 1 > $__hbN) __oob($t31);
$l9 = ord($__hbM[$t31]);
} while (false);
$t32 = $l0 + 29; $t33 = $l6; if ($t32 + 1 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255);
$t34 = $l0 + 28; $t35 = $l5; if ($t34 + 1 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255);
$t36 = $l0 + 24; $t37 = 4294967295; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0 + 16; $t39 = $l9; if ($t38 + 1 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255);
$t40 = $l0 + 12; $t41 = $l7; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l0 + 8; $t43 = $l8; if ($t42 + 1 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255);
$t44 = $l0; $t45 = $l3; if ($t44 + 4 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255); $__hbM[$t44 + 1] = chr(($t45 >> 8) & 255); $__hbM[$t44 + 2] = chr(($t45 >> 16) & 255); $__hbM[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l0 + 20; $t47 = $l4; if ($t46 + 4 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255); $__hbM[$t46 + 1] = chr(($t47 >> 8) & 255); $__hbM[$t46 + 2] = chr(($t47 >> 16) & 255); $__hbM[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l1 + 548; if ($t48 + 4 > $__hbN) __oob($t48);
$t49 = $l0 + 4; $t50 = unpack('V', $__hbM, $t48)[1]; if ($t49 + 4 > $__hbN) __oob($t49);
$__hbM[$t49] = chr($t50 & 255); $__hbM[$t49 + 1] = chr(($t50 >> 8) & 255); $__hbM[$t49 + 2] = chr(($t50 >> 16) & 255); $__hbM[$t49 + 3] = chr(($t50 >> 24) & 255);
} while (false);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f341($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = 1;
do {
do {
$l1 = ($l2 + $l1) & 0xFFFFFFFF;
$t0 = ($l1 < $l2);
if ($t0) { break 1; }
$l3 = 1;
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$l2 = ($l4 << (1 & 31)) & 0xFFFFFFFF;
$l2 = (($l2 > $l1)) ? $l2 : $l1;
$t2 = ($l2 > 67108863);
if ($t2) { break 1; }
$l3 = ($l2 << (5 & 31)) & 0xFFFFFFFF;
do {
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = f2664(unpack('V', $__hbM, $t4)[1], unpack('V', $__hbM, $t5)[1], 4, ($l4 << (5 & 31)) & 0xFFFFFFFF, 4, $l3);
$l1 = $t6;
break 2;
} while (false);
do {
$t7 = $l0 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$l5 = unpack('V', $__hbM, $t7)[1];
$t8 = $l5 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l4 = unpack('V', $__hbM, $t8)[1];
$t9 = $l4 + 16; if ($t9 + 4 > $__hbN) __oob($t9);
$l1 = unpack('V', $__hbM, $t9)[1];
$t10 = ($l3 > $l1);
if ($t10) { break 1; }
$l1 = (($l1 - $l3) & 0xFFFFFFFF) & 4294967292;
$t11 = $l4; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l1 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
$t13 = $l4 + 16; $t14 = $l1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
break 2;
} while (false);
$t15 = f2853($l5, 4, $l3);
$l1 = $t15;
$t16 = ($l1 === 0);
if ($t16) { break 3; }
} while (false);
$t17 = $l0 + 8; $t18 = $l2; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l1; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$l3 = 2;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

