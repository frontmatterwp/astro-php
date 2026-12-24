<?php
namespace AstroValidation;
function f342($l0, $l1) {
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
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l8 = unpack('P', $__hbM, $t0)[1];
f337($l1);
$t1 = $l1 + 288; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
f961(($l2 + 8) & 0xFFFFFFFF, $l1);
$t2 = $l1 + 552; if ($t2 + 1 > $__hbN) __oob($t2);
$l4 = ord($__hbM[$t2]);
$t3 = $l2 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$l5 = unpack('V', $__hbM, $t3)[1];
$t4 = $l2 + 8; if ($t4 + 1 > $__hbN) __oob($t4);
$l6 = ord($__hbM[$t4]);
do {
do {
do {
do {
$t5 = $l1 + 296; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = (((((unpack('P', $__hbM, $t5)[1]) & 0xFFFFFFFF)) & 255) !== 126);
if ($t6) { break 1; }
$t7 = $l4 & 1;
if ($t7) { break 2; }
} while (false);
$t8 = (($l4 & 1) === 0);
if ($t8) { break 3; }
break 2;
} while (false);
$t9 = $l1 + 288; if ($t9 + 8 > $__hbN) __oob($t9);
$l9 = unpack('P', $__hbM, $t9)[1];
f337($l1);
$t10 = f1100(($l9 & 0xFFFFFFFF), ((__shru64($l9, 32)) & 0xFFFFFFFF));
f306(($l1 + 320) & 0xFFFFFFFF, $t10);
$t11 = $l1 + 552; if ($t11 + 1 > $__hbN) __oob($t11);
$t12 = ((ord($__hbM[$t11])) === 0);
if ($t12) { break 2; }
} while (false);
$t13 = $l1 + 296; if ($t13 + 1 > $__hbN) __oob($t13);
$t14 = ((ord($__hbM[$t13])) !== 99);
if ($t14) { break 1; }
$t15 = f963($l1);
$l4 = $t15;
$t16 = ($l4 === 0);
if ($t16) { break 1; }
$t17 = $l4; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l4 + 4; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = f1101(unpack('V', $__hbM, $t17)[1], unpack('V', $__hbM, $t18)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t19);
} while (false);
$t20 = $l1 + 553; if ($t20 + 1 > $__hbN) __oob($t20);
$l7 = ord($__hbM[$t20]);
$t21 = $l1 + 553; $t22 = $l7 | 1; if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
f1099($l2, $l1, $l3, $l6, $l5);
$t23 = $l2 + 4; if ($t23 + 4 > $__hbN) __oob($t23);
$l3 = unpack('V', $__hbM, $t23)[1];
$t24 = $l2; if ($t24 + 1 > $__hbN) __oob($t24);
$l4 = ord($__hbM[$t24]);
$t25 = $l1 + 553; $t26 = $l7; if ($t25 + 1 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255);
do {
$t27 = ($l4 !== 3);
if ($t27) { break 1; }
$t28 = $l3; if ($t28 + 4 > $__hbN) __oob($t28);
$t29 = $l3 + 4; if ($t29 + 4 > $__hbN) __oob($t29);
$t30 = f1102(unpack('V', $__hbM, $t28)[1], unpack('V', $__hbM, $t29)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t30);
} while (false);
$t31 = $l0 + 16; $t32 = 4294967295; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l0 + 12; $t34 = $l3; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0 + 8; $t36 = $l4; if ($t35 + 1 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255);
$t37 = $l0; $t38 = $l8; if ($t37 + 4 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255); $__hbM[$t37 + 1] = chr(($t38 >> 8) & 255); $__hbM[$t37 + 2] = chr(($t38 >> 16) & 255); $__hbM[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l1 + 548; if ($t39 + 4 > $__hbN) __oob($t39);
$t40 = $l0 + 4; $t41 = unpack('V', $__hbM, $t39)[1]; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f343($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__hbG0 - 64) & 0xFFFFFFFF;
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
f344($l5, $l1);
$t24 = $l5 + 4; if ($t24 + 4 > $__hbN) __oob($t24);
$l12 = unpack('V', $__hbM, $t24)[1];
$t25 = $l5; if ($t25 + 1 > $__hbN) __oob($t25);
$l11 = ord($__hbM[$t25]);
do {
$t26 = $l5 + 36; if ($t26 + 4 > $__hbN) __oob($t26);
$t27 = ($l6 !== (unpack('V', $__hbM, $t26)[1]));
if ($t27) { break 1; }
$t28 = f292(($l5 + 28) & 0xFFFFFFFF, $l6, 1);
$t29 = (($t28 & 255) !== 2);
if ($t29) { break 6; }
$t30 = $l5 + 28; if ($t30 + 4 > $__hbN) __oob($t30);
$l7 = unpack('V', $__hbM, $t30)[1];
$t31 = $l5 + 32; if ($t31 + 4 > $__hbN) __oob($t31);
$l6 = unpack('V', $__hbM, $t31)[1];
} while (false);
$l9 = ($l7 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t32 = $l9 + 4; $t33 = $l12; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l9; $t35 = $l11; if ($t34 + 1 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t36 = $l5 + 32; $t37 = $l6; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$l8 = 0;
continue 4;
} while (false);
f342(($l5 + 44) & 0xFFFFFFFF, $l1);
$l8 = 0;
$t38 = $l5 + 52; if ($t38 + 1 > $__hbN) __oob($t38);
$l9 = ord($__hbM[$t38]);
$t39 = $l5 + 48; if ($t39 + 4 > $__hbN) __oob($t39);
$l13 = unpack('V', $__hbM, $t39)[1];
$t40 = $l5 + 44; if ($t40 + 4 > $__hbN) __oob($t40);
$l14 = unpack('V', $__hbM, $t40)[1];
continue 2;
} while (false);
break;
}
break;
}
f295(($l5 + 16) & 0xFFFFFFFF, $l2);
f295(($l5 + 8) & 0xFFFFFFFF, $l11);
$t41 = $l5 + 16; if ($t41 + 4 > $__hbN) __oob($t41);
$t42 = $l5 + 20; if ($t42 + 4 > $__hbN) __oob($t42);
$t43 = $l5 + 8; if ($t43 + 4 > $__hbN) __oob($t43);
$t44 = $l5 + 12; if ($t44 + 4 > $__hbN) __oob($t44);
$t45 = f296(unpack('V', $__hbM, $t41)[1], unpack('V', $__hbM, $t42)[1], 1070196, 1, unpack('V', $__hbM, $t43)[1], unpack('V', $__hbM, $t44)[1], ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF), $l3, $l4);
f267($l1, $t45);
break 2;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = $l9;
} while (false);
$t46 = $l5 + 36; if ($t46 + 8 > $__hbN) __oob($t46);
$t47 = $l0 + 8; $t48 = unpack('P', $__hbM, $t46)[1]; if ($t47 + 8 > $__hbN) __oob($t47);
__st64($__hbM, $t47, $t48);
$t49 = $l5 + 28; if ($t49 + 8 > $__hbN) __oob($t49);
$t50 = $l0; $t51 = unpack('P', $__hbM, $t49)[1]; if ($t50 + 8 > $__hbN) __oob($t50);
__st64($__hbM, $t50, $t51);
$t52 = $l5 + 53; if ($t52 + 8 > $__hbN) __oob($t52);
$t53 = $l0 + 25; $t54 = unpack('P', $__hbM, $t52)[1]; if ($t53 + 8 > $__hbN) __oob($t53);
__st64($__hbM, $t53, $t54);
$t55 = $l5 + 60; if ($t55 + 4 > $__hbN) __oob($t55);
$t56 = $l0 + 32; $t57 = unpack('V', $__hbM, $t55)[1]; if ($t56 + 4 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255); $__hbM[$t56 + 1] = chr(($t57 >> 8) & 255); $__hbM[$t56 + 2] = chr(($t57 >> 16) & 255); $__hbM[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l0 + 24; $t59 = $l12; if ($t58 + 1 > $__hbN) __oob($t58);
$__hbM[$t58] = chr($t59 & 255);
$t60 = $l0 + 20; $t61 = $l13; if ($t60 + 4 > $__hbN) __oob($t60);
$__hbM[$t60] = chr($t61 & 255); $__hbM[$t60 + 1] = chr(($t61 >> 8) & 255); $__hbM[$t60 + 2] = chr(($t61 >> 16) & 255); $__hbM[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l0 + 16; $t63 = $l14; if ($t62 + 4 > $__hbN) __oob($t62);
$__hbM[$t62] = chr($t63 & 255); $__hbM[$t62 + 1] = chr(($t63 >> 8) & 255); $__hbM[$t62 + 2] = chr(($t63 >> 16) & 255); $__hbM[$t62 + 3] = chr(($t63 >> 24) & 255);
$__hbG0 = ($l5 + 64) & 0xFFFFFFFF;
}

function f344($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = $l1 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) !== 100);
if ($t1) { break 1; }
$l1 = 255;
$l3 = 0;
break 2;
} while (false);
f1103(($l2 + 8) & 0xFFFFFFFF, $l1);
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$t3 = $l2 + 8; if ($t3 + 1 > $__hbN) __oob($t3);
$l1 = ord($__hbM[$t3]);
} while (false);
$t4 = $l0 + 4; $t5 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = $l1; if ($t6 + 1 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f345($l0) {
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l1;
f346($l1, $l0);
$t0 = f347($l0);
$l2 = $t0;
f348($l0, $l1);
$__hbG0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2 & 255;
}

function f346($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l1 + 296; if ($t0 + 8 > $__hbN) __oob($t0);
$t1 = $l0 + 56; $t2 = unpack('P', $__hbM, $t0)[1]; if ($t1 + 8 > $__hbN) __oob($t1);
__st64($__hbM, $t1, $t2);
$t3 = $l1 + 288; if ($t3 + 8 > $__hbN) __oob($t3);
$t4 = $l0 + 48; $t5 = unpack('P', $__hbM, $t3)[1]; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$t6 = $l1 + 72; if ($t6 + 8 > $__hbN) __oob($t6);
$t7 = $l0 + 8; $t8 = unpack('P', $__hbM, $t6)[1]; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
$t9 = $l1 + 64; if ($t9 + 8 > $__hbN) __oob($t9);
$t10 = $l0; $t11 = unpack('P', $__hbM, $t9)[1]; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
$t12 = $l1 + 312; if ($t12 + 8 > $__hbN) __oob($t12);
$l2 = unpack('P', $__hbM, $t12)[1];
$t13 = $l1 + 312; $t14 = 0; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l1 + 328; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l0 + 76; $t17 = unpack('V', $__hbM, $t15)[1]; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 548; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l0 + 72; $t20 = unpack('V', $__hbM, $t18)[1]; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l1 + 206; if ($t21 + 2 > $__hbN) __oob($t21);
$t22 = $l0 + 36; $t23 = (ord($__hbM[$t21]) | (ord($__hbM[$t21 + 1]) << 8)); if ($t22 + 2 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255);
$t24 = $l1 + 36; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = $l0 + 32; $t26 = unpack('V', $__hbM, $t24)[1]; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l1 + 56; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = $l0 + 28; $t29 = unpack('V', $__hbM, $t27)[1]; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1 + 160; if ($t30 + 4 > $__hbN) __oob($t30);
$l1 = unpack('V', $__hbM, $t30)[1];
$t31 = $l0 + 20; $t32 = $l1; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l0 + 16; $t34 = ($l1) ? 2147483649 : 2147483648; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0 + 64; $t36 = $l2; if ($t35 + 8 > $__hbN) __oob($t35);
__st64($__hbM, $t35, $t36);
}

function f347($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = f334($l0, 39);
$l1 = $t0;
$t1 = $l0 + 296; if ($t1 + 8 > $__hbN) __oob($t1);
$l5 = unpack('P', $__hbM, $t1)[1];
do {
do {
do {
$t2 = $l1;
if ($t2) { break 1; }
$l2 = ($l5 & 0xFFFFFFFF);
break 2;
} while (false);
$l3 = 1;
$t3 = (($l5 & 256) !== 0);
if ($t3) { break 2; }
$l2 = ($l5 & 0xFFFFFFFF);
$t4 = (($l2 & 255) + 4294967189) & 0xFFFFFFFF;
if ($t4 === 0) { break 1; } elseif ($t4 === 1) { break 2; } elseif ($t4 === 2) { break 2; } elseif ($t4 === 3) { break 1; } else { break 2; }
} while (false);
f337($l0);
$t5 = $l0 + 296; if ($t5 + 1 > $__hbN) __oob($t5);
$l1 = ord($__hbM[$t5]);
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
$t6 = (($l2 & 255) + 4294967189) & 0xFFFFFFFF;
if ($t6 === 0) { break 2; } elseif ($t6 === 1) { break 1; } elseif ($t6 === 2) { break 1; } elseif ($t6 === 3) { break 3; } else { break 1; }
} while (false);
f2953(1067337, 40, 1069272);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 1;
$t7 = f353($l1);
$l2 = $t7;
do {
$t8 = (($l1 & 255) === 10);
if ($t8) { break 1; }
$t9 = ($l2 === 0);
if ($t9) { break 17; }
} while (false);
$t10 = $l0 + 542; if ($t10 + 1 > $__hbN) __oob($t10);
$t11 = ord($__hbM[$t10]);
if ($t11) { break 2; }
$s0 = 2;
return $s0;
} while (false);
$l3 = 2;
$l2 = $l1 & 255;
$t12 = ((($l2 + 4294967188) & 0xFFFFFFFF) < 2);
if ($t12) { break 15; }
$t13 = ($l2 === 102);
if ($t13) { break 2; }
$t14 = ($l2 === 133);
if ($t14) { break 3; }
f337($l0);
$t15 = $l0 + 296; if ($t15 + 1 > $__hbN) __oob($t15);
$l3 = ord($__hbM[$t15]);
$t16 = f985($l1);
$l2 = $t16;
$l4 = $l1 & 255;
$t17 = ($l4 === 39);
if ($t17) { break 8; }
$t18 = $l2;
if ($t18) { break 6; }
break 8;
} while (false);
f352($l0, 10);
f337($l0);
do {
$t19 = $l0 + 296; if ($t19 + 1 > $__hbN) __oob($t19);
$l1 = ord($__hbM[$t19]);
$t20 = ($l1 + 4294967196) & 0xFFFFFFFF;
if ($t20 === 0) { break 7; } elseif ($t20 === 1) { break 15; } elseif ($t20 === 2) { break 15; } elseif ($t20 === 3) { break 7; } else { break 1; }
} while (false);
$t21 = ($l1 !== 19);
if ($t21) { break 14; }
f337($l0);
$t22 = $l0 + 296; if ($t22 + 1 > $__hbN) __oob($t22);
$l0 = ord($__hbM[$t22]);
$t23 = ($l0 === 103);
if ($t23) { break 14; }
$t24 = ($l0 === 130);
if ($t24) { break 14; }
$t25 = ($l0 === 141);
if ($t25) { break 14; }
$t26 = f353($l0);
$s0 = ($t26) ? 2 : 0;
return $s0;
} while (false);
f337($l0);
$t27 = $l0 + 296; if ($t27 + 1 > $__hbN) __oob($t27);
$l0 = ord($__hbM[$t27]);
$t28 = ($l0 !== 4);
if ($t28) { break 2; }
break 5;
} while (false);
f337($l0);
$t29 = $l0 + 296; if ($t29 + 1 > $__hbN) __oob($t29);
$l1 = ord($__hbM[$t29]);
$t30 = ($l1 === 99);
if ($t30) { break 2; }
$t31 = ($l1 === 109);
if ($t31) { break 4; }
$t32 = ($l1 === 148);
if ($t32) { break 4; }
break 6;
} while (false);
$t33 = f905($l0);
$s0 = ($t33) ? 1 : 2;
return $s0;
} while (false);
$t34 = $l0 + 552; if ($t34 + 1 > $__hbN) __oob($t34);
$s0 = ((ord($__hbM[$t34])) + 1) & 0xFFFFFFFF;
return $s0;
} while (false);
$t35 = f353($l3);
$t36 = ($t35 === 0);
if ($t36) { break 2; }
$s0 = (int)((($l3 & 255) === 50));
return $s0;
} while (false);
$s0 = 0;
return $s0;
} while (false);
$t37 = f353($l1);
$l1 = $t37;
do {
$t38 = ($l4 === 31);
if ($t38) { break 1; }
$t39 = ($l1 === 0);
if ($t39) { break 2; }
} while (false);
$l1 = 1;
$l3 = $l3 & 255;
$t40 = ($l3 + 4294967197) & 0xFFFFFFFF;
if ($t40 === 0) { break 5; } elseif ($t40 === 1) { break 3; } elseif ($t40 === 2) { break 6; } elseif ($t40 === 3) { break 6; } elseif ($t40 === 4) { break 3; } else { break 2; }
} while (false);
$s0 = 1;
return $s0;
} while (false);
$t41 = ($l3 === 126);
if ($t41) { break 2; }
$t42 = ($l3 !== 133);
if ($t42) { break 4; }
} while (false);
$l1 = 2;
break 3;
} while (false);
f337($l0);
$l3 = 0;
$t43 = $l0 + 296; if ($t43 + 1 > $__hbN) __oob($t43);
$l0 = ord($__hbM[$t43]);
$t44 = ((($l0 + 4294967197) & 0xFFFFFFFF) < 2);
if ($t44) { break 3; }
$t45 = ($l0 === 103);
if ($t45) { break 3; }
$t46 = ($l0 === 133);
if ($t46) { break 3; }
break 2;
} while (false);
$l1 = 0;
} while (false);
$l3 = $l1;
} while (false);
return $l3;
}

function f348($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$t0 = $l1 + 64; if ($t0 + 8 > $__hbN) __oob($t0);
$l2 = unpack('P', $__hbM, $t0)[1];
$t1 = $l1 + 76; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
$t2 = $l1 + 72; if ($t2 + 4 > $__hbN) __oob($t2);
$l6 = unpack('V', $__hbM, $t2)[1];
$t3 = $l1 + 48; if ($t3 + 8 > $__hbN) __oob($t3);
$l3 = unpack('P', $__hbM, $t3)[1];
$t4 = $l1 + 56; if ($t4 + 8 > $__hbN) __oob($t4);
$l4 = unpack('P', $__hbM, $t4)[1];
f765($l0, $l1);
$t5 = $l0 + 296; $t6 = $l4; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
$t7 = $l0 + 288; $t8 = $l3; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
$t9 = $l0 + 548; $t10 = $l6; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
f774(($l0 + 320) & 0xFFFFFFFF, $l5);
f542(($l0 + 312) & 0xFFFFFFFF);
$t11 = $l0 + 312; $t12 = $l2; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
}

function f349($l0) {
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l1;
f346($l1, $l0);
$t0 = f350($l0, 0);
$l2 = $t0;
f348($l0, $l1);
$__hbG0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
}

function f350($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
f337($l0);
$t0 = $l0 + 296; if ($t0 + 8 > $__hbN) __oob($t0);
$l2 = unpack('P', $__hbM, $t0)[1];
$l3 = ($l2 & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
$t1 = $l0 + 552; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ord($__hbM[$t1]);
if ($t2) { break 1; }
$t3 = $l1;
if ($t3) { break 2; }
$t4 = (($l2 & 256) === 0);
if ($t4) { break 5; }
break 6;
} while (false);
$l4 = ((__shru64(($l2 & 256), 8)) & 0xFFFFFFFF);
$t5 = $l1;
if ($t5) { break 2; }
break 3;
} while (false);
$t6 = (($l3 & 255) === 43);
if ($t6) { break 4; }
$l4 = ((__shru64(($l2 & 256), 8)) & 0xFFFFFFFF);
} while (false);
$t7 = (($l3 & 255) !== 141);
if ($t7) { break 1; }
do {
$t8 = $l0 + 540; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = f2791(unpack('V', $__hbM, $t8)[1]);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$l3 = 141;
break 2;
} while (false);
$s0 = $l4 ^ 1;
return $s0;
} while (false);
$t11 = $l4;
if ($t11) { break 2; }
} while (false);
$t12 = f843($l3);
$s0 = $t12;
return $s0;
} while (false);
return 0;
}

function f351($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l1;
f346($l1, $l0);
f352($l0, 39);
$l2 = 0;
do {
$t0 = $l0 + 296; if ($t0 + 8 > $__hbN) __oob($t0);
$l3 = unpack('P', $__hbM, $t0)[1];
$t1 = (($l3 & 256) !== 0);
if ($t1) { break 1; }
$t2 = f353(($l3 & 0xFFFFFFFF));
$t3 = ($t2 === 0);
if ($t3) { break 1; }
f337($l0);
$t4 = $l0 + 296; if ($t4 + 1 > $__hbN) __oob($t4);
$l2 = (int)(((ord($__hbM[$t4])) === 148));
} while (false);
f348($l0, $l1);
$__hbG0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
}

function f352($l0, $l1) {
global $__hbM, $__hbN;
do {
$t0 = $l0 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = (($l1 & 255) !== (ord($__hbM[$t0])));
if ($t1) { break 1; }
f297($l0, $l1);
} while (false);
}

function f353($l0) {
$l1 = 0;
$l1 = $l0 & 255;
$t0 = f877($l0);
return (((int)(($l1 === 5))) | ((int)(($l1 === 88)))) | $t0;
}

function f354($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l1;
f346($l1, $l0);
f337($l0);
f337($l0);
$t0 = $l0 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$l2 = ord($__hbM[$t0]);
f348($l0, $l1);
$__hbG0 = ($l1 + 80) & 0xFFFFFFFF;
return (int)(($l2 === 40));
}

function f355($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l1;
f346($l1, $l0);
f337($l0);
$l2 = 0;
do {
$t0 = $l0 + 296; if ($t0 + 8 > $__hbN) __oob($t0);
$l3 = unpack('P', $__hbM, $t0)[1];
$t1 = (($l3 & 256) !== 0);
if ($t1) { break 1; }
$t2 = (((($l3 & 0xFFFFFFFF)) & 255) !== 75);
if ($t2) { break 1; }
f337($l0);
$t3 = $l0 + 297; if ($t3 + 1 > $__hbN) __oob($t3);
$l2 = (int)((((ord($__hbM[$t3])) & 1) === 0));
} while (false);
f348($l0, $l1);
$__hbG0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
}

function f356($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l1;
f346($l1, $l0);
f337($l0);
$l2 = 0;
do {
$t0 = $l0 + 296; if ($t0 + 8 > $__hbN) __oob($t0);
$l4 = unpack('P', $__hbM, $t0)[1];
$t1 = (($l4 & 256) !== 0);
if ($t1) { break 1; }
do {
$l3 = ($l4 & 0xFFFFFFFF);
$t2 = (($l3 & 255) === 43);
if ($t2) { break 1; }
$t3 = f353($l3);
$l2 = $t3;
break 2;
} while (false);
f337($l0);
do {
do {
$t4 = $l0 + 296; if ($t4 + 1 > $__hbN) __oob($t4);
$l3 = ord($__hbM[$t4]);
$t5 = ($l3 + 4294967197) & 0xFFFFFFFF;
if ($t5 === 0) { break 2; } elseif ($t5 === 1) { break 3; } elseif ($t5 === 2) { break 3; } elseif ($t5 === 3) { break 3; } elseif ($t5 === 4) { break 2; } else { break 1; }
} while (false);
$t6 = ($l3 !== 134);
if ($t6) { break 2; }
} while (false);
$l2 = 1;
} while (false);
f348($l0, $l1);
$__hbG0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
}

function f357($l0) {
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l1;
f346($l1, $l0);
f352($l0, 51);
$t0 = f358($l0);
$l2 = $t0;
f348($l0, $l1);
$__hbG0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
}

function f358($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$t0 = $l0 + 296; if ($t0 + 8 > $__hbN) __oob($t0);
$l1 = unpack('P', $__hbM, $t0)[1];
return ((int)((((((($l1 & 0xFFFFFFFF)) + 4294967292) & 0xFFFFFFFF) & 255) < 88))) & ((int)((($l1 & 256) === 0)));
}

function f359($l0) {
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l1;
f346($l1, $l0);
$t0 = f360($l0);
$l2 = $t0;
f348($l0, $l1);
$__hbG0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
}

function f360($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
f337($l0);
$l1 = 0;
do {
$t0 = $l0 + 297; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = (ord($__hbM[$t0])) & 1;
if ($t1) { break 1; }
$t2 = f334($l0, 75);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 296; if ($t4 + 8 > $__hbN) __oob($t4);
$l2 = unpack('P', $__hbM, $t4)[1];
$t5 = f353(($l2 & 0xFFFFFFFF));
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$l1 = (int)((($l2 & 256) === 0));
} while (false);
return $l1;
}

function f361($l0) {
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l1;
f346($l1, $l0);
$t0 = f362($l0);
$l2 = $t0;
f348($l0, $l1);
$__hbG0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
}

function f362($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
f337($l0);
$l1 = 65;
do {
do {
$t0 = $l0 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$l2 = ord($__hbM[$t0]);
$t1 = ($l2 === 112);
if ($t1) { break 1; }
$t2 = ($l2 === 123);
if ($t2) { break 1; }
f352($l0, 65);
$l1 = 25;
$t3 = f334($l0, 108);
$t4 = $t3;
if ($t4) { break 1; }
$l2 = 0;
$t5 = $l0 + 296; if ($t5 + 1 > $__hbN) __oob($t5);
$t6 = (((((ord($__hbM[$t5])) + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t6) { break 2; }
} while (false);
f337($l0);
$t7 = $l0 + 296; if ($t7 + 1 > $__hbN) __oob($t7);
$l2 = (int)(($l1 === (ord($__hbM[$t7]))));
} while (false);
return $l2;
}

function f363($l0) {
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l1;
f346($l1, $l0);
$t0 = f364($l0);
$l2 = $t0;
f348($l0, $l1);
$__hbG0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
}

function f364($l0) {
global $__hbM, $__hbN;
f337($l0);
f352($l0, 126);
$t0 = $l0 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
return (int)(((ord($__hbM[$t0])) === 99));
}

function f365($l0) {
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l1;
f346($l1, $l0);
$t0 = f366($l0);
$l2 = $t0;
f348($l0, $l1);
$__hbG0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
}

function f366($l0) {
global $__hbM, $__hbN;
$l1 = 0;
f337($l0);
$l1 = 1;
do {
$t0 = $l0 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) === 133);
if ($t1) { break 1; }
$t2 = f1194($l0, 0);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = f1159($l0, 0);
$l1 = $t4;
} while (false);
return $l1;
}

function f367($l0) {
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l1;
f346($l1, $l0);
$t0 = f368($l0);
$l2 = $t0;
f348($l0, $l1);
$__hbG0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
}

function f368($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
f337($l0);
do {
do {
$t0 = $l0 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$l1 = ord($__hbM[$t0]);
$t1 = ($l1 === 102);
if ($t1) { break 1; }
$t2 = ($l1 === 108);
if ($t2) { break 1; }
do {
do {
do {
$t3 = f985($l1);
$t4 = $t3;
if ($t4) { break 1; }
$l2 = 0;
$t5 = f877($l1);
$t6 = $t5;
if ($t6) { break 2; }
break 5;
} while (false);
f337($l0);
$t7 = $l0 + 296; if ($t7 + 1 > $__hbN) __oob($t7);
$l1 = ord($__hbM[$t7]);
$t8 = f877($l1);
$t9 = ($t8 === 0);
if ($t9) { break 2; }
break 3;
} while (false);
f337($l0);
$t10 = $l0 + 296; if ($t10 + 1 > $__hbN) __oob($t10);
$l1 = ord($__hbM[$t10]);
} while (false);
$t11 = (((($l1 + 4294967197) & 0xFFFFFFFF) & 255) < 2);
if ($t11) { break 1; }
$l2 = 0;
$t12 = (($l1 & 255) !== 126);
if ($t12) { break 2; }
f337($l0);
$t13 = $l0 + 296; if ($t13 + 1 > $__hbN) __oob($t13);
$l0 = ord($__hbM[$t13]);
$t14 = ((($l0 + 4294967197) & 0xFFFFFFFF) < 2);
if ($t14) { break 1; }
$t15 = ($l0 !== 131);
if ($t15) { break 2; }
} while (false);
$s0 = 1;
return $s0;
} while (false);
return $l2;
}

function f369($l0) {
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l1;
f346($l1, $l0);
$t0 = f370($l0);
$l2 = $t0;
f348($l0, $l1);
$__hbG0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
}

function f370($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
do {
while (true) {
$l1 = 0;
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$l2 = ord($__hbM[$t0]);
$t1 = ($l2 + 4294967235) & 0xFFFFFFFF;
if ($t1 === 0) { break 5; } elseif ($t1 === 1) { break 5; } elseif ($t1 === 2) { break 9; } elseif ($t1 === 3) { break 9; } elseif ($t1 === 4) { break 2; } elseif ($t1 === 5) { break 9; } elseif ($t1 === 6) { break 9; } elseif ($t1 === 7) { break 9; } elseif ($t1 === 8) { break 9; } elseif ($t1 === 9) { break 9; } elseif ($t1 === 10) { break 9; } elseif ($t1 === 11) { break 6; } elseif ($t1 === 12) { break 9; } elseif ($t1 === 13) { break 9; } elseif ($t1 === 14) { break 9; } elseif ($t1 === 15) { break 9; } elseif ($t1 === 16) { break 3; } elseif ($t1 === 17) { break 9; } elseif ($t1 === 18) { break 9; } elseif ($t1 === 19) { break 9; } elseif ($t1 === 20) { break 6; } elseif ($t1 === 21) { break 4; } elseif ($t1 === 22) { break 9; } elseif ($t1 === 23) { break 2; } elseif ($t1 === 24) { break 2; } elseif ($t1 === 25) { break 2; } elseif ($t1 === 26) { break 7; } else { break 1; }
} while (false);
do {
$t2 = ($l2 + 4294967250) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 9; } elseif ($t2 === 2) { break 9; } elseif ($t2 === 3) { break 2; } else { break 1; }
} while (false);
do {
do {
do {
$t3 = ($l2 + 4294967279) & 0xFFFFFFFF;
if ($t3 === 0) { break 6; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 11; } elseif ($t3 === 3) { break 11; } elseif ($t3 === 4) { break 11; } elseif ($t3 === 5) { break 6; } elseif ($t3 === 6) { break 11; } elseif ($t3 === 7) { break 3; } else { break 1; }
} while (false);
do {
$t4 = ($l2 + 4294967261) & 0xFFFFFFFF;
if ($t4 === 0) { break 6; } elseif ($t4 === 1) { break 11; } elseif ($t4 === 2) { break 11; } elseif ($t4 === 3) { break 11; } elseif ($t4 === 4) { break 4; } else { break 1; }
} while (false);
$t5 = ($l2 === 56);
if ($t5) { break 3; }
$t6 = ((($l2 + 4294967287) & 0xFFFFFFFF) < 2);
if ($t6) { break 5; }
break 10;
} while (false);
f337($l0);
f352($l0, 72);
$l1 = 1;
$t7 = $l0 + 296; if ($t7 + 1 > $__hbN) __oob($t7);
$l2 = ord($__hbM[$t7]);
$t8 = ($l2 === 13);
if ($t8) { break 9; }
$t9 = ($l2 === 50);
if ($t9) { break 9; }
$t10 = ($l2 === 103);
if ($t10) { break 9; }
$t11 = ($l2 === 109);
if ($t11) { break 9; }
$t12 = ($l2 === 143);
if ($t12) { break 9; }
$t13 = ($l2 !== 168);
if ($t13) { continue 8; }
break 9;
} while (false);
f337($l0);
$l1 = 1;
$t14 = $l0 + 296; if ($t14 + 1 > $__hbN) __oob($t14);
$l0 = ord($__hbM[$t14]);
$t15 = ($l0 === 109);
if ($t15) { break 8; }
$t16 = ($l0 === 143);
if ($t16) { break 8; }
$t17 = ($l0 === 160);
if ($t17) { break 8; }
$t18 = f877($l0);
$s0 = $t18;
return $s0;
} while (false);
f337($l0);
$t19 = $l0 + 297; if ($t19 + 1 > $__hbN) __oob($t19);
$t20 = (((ord($__hbM[$t19])) & 1) === 0);
if ($t20) { continue 6; }
break 7;
} while (false);
f337($l0);
$t21 = $l0 + 296; if ($t21 + 1 > $__hbN) __oob($t21);
$l0 = ord($__hbM[$t21]);
$t22 = ($l0 === 4);
if ($t22) { break 1; }
$t23 = ($l0 === 18);
if ($t23) { break 1; }
$t24 = ($l0 !== 109);
if ($t24) { break 6; }
} while (false);
$l1 = 1;
break 5;
} while (false);
f337($l0);
$t25 = $l0 + 296; if ($t25 + 8 > $__hbN) __oob($t25);
$l3 = unpack('P', $__hbM, $t25)[1];
$t26 = (((int)((($l3 & 256) === 0))) === 0);
if ($t26) { break 4; }
$l0 = ($l3 & 0xFFFFFFFF);
$t27 = f353($l0);
$s0 = $t27 | ((int)((($l0 & 255) === 160)));
return $s0;
} while (false);
f337($l0);
$t28 = $l0 + 296; if ($t28 + 8 > $__hbN) __oob($t28);
$l3 = unpack('P', $__hbM, $t28)[1];
$t29 = f353(($l3 & 0xFFFFFFFF));
$t30 = ($t29 === 0);
if ($t30) { break 3; }
$s0 = (int)((($l3 & 256) === 0));
return $s0;
} while (false);
f337($l0);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l1;
}

function f371($l0) {
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l1;
f346($l1, $l0);
$t0 = f372($l0);
$l2 = $t0;
f348($l0, $l1);
$__hbG0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
}

function f372($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$t0 = $l0 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$l1 = ord($__hbM[$t0]);
f337($l0);
do {
do {
do {
$l2 = ($l1 + 4294967255) & 0xFFFFFFFF;
$t1 = ($l2 > 5);
if ($t1) { break 1; }
$t2 = ((1 << ($l2 & 31)) & 0xFFFFFFFF) & 41;
if ($t2) { break 2; }
} while (false);
do {
$t3 = ($l1 === 10);
if ($t3) { break 1; }
$t4 = ($l1 === 87);
if ($t4) { break 2; }
$l1 = 0;
$t5 = f1336($l0);
$t6 = ($t5 === 0);
if ($t6) { break 3; }
$t7 = $l0 + 297; if ($t7 + 1 > $__hbN) __oob($t7);
$s0 = (int)((((ord($__hbM[$t7])) & 1) === 0));
return $s0;
} while (false);
$t8 = $l0 + 296; if ($t8 + 1 > $__hbN) __oob($t8);
$s0 = (int)(((ord($__hbM[$t8])) === 17));
return $s0;
} while (false);
$t9 = f1336($l0);
$l1 = $t9;
} while (false);
return $l1;
}

function f373($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l1;
f374($l1, $l0);
$t0 = $l0 + 553; if ($t0 + 1 > $__hbN) __oob($t0);
$l2 = ord($__hbM[$t0]);
$t1 = f375($l0);
$l3 = $t1;
do {
do {
$t2 = $l0 + 312; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) === 0);
if ($t3) { break 1; }
$t4 = $l0 + 553; $t5 = $l2; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
f348($l0, $l1);
$l3 = 0;
break 2;
} while (false);
f376($l1);
} while (false);
$__hbG0 = ($l1 + 80) & 0xFFFFFFFF;
return $l3;
}

function f374($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
f771($l0, $l1);
$t0 = $l1 + 296; if ($t0 + 8 > $__hbN) __oob($t0);
$t1 = $l0 + 56; $t2 = unpack('P', $__hbM, $t0)[1]; if ($t1 + 8 > $__hbN) __oob($t1);
__st64($__hbM, $t1, $t2);
$t3 = $l1 + 288; if ($t3 + 8 > $__hbN) __oob($t3);
$t4 = $l0 + 48; $t5 = unpack('P', $__hbM, $t3)[1]; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$t6 = $l1 + 312; if ($t6 + 8 > $__hbN) __oob($t6);
$l2 = unpack('P', $__hbM, $t6)[1];
$t7 = $l1 + 312; $t8 = 0; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1 + 328; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l0 + 76; $t11 = unpack('V', $__hbM, $t9)[1]; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l1 + 548; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = $l0 + 72; $t14 = unpack('V', $__hbM, $t12)[1]; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 64; $t16 = $l2; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
}

function f375($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l1 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
do {
$t1 = f783($l0);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 288; if ($t3 + 8 > $__hbN) __oob($t3);
$l6 = unpack('P', $__hbM, $t3)[1];
f283($l0, 107);
f322(($l1 + 8) & 0xFFFFFFFF, $l0, 130, 100, ($l6 & 0xFFFFFFFF), ((__shru64($l6, 32)) & 0xFFFFFFFF));
$t4 = $l1 + 16; if ($t4 + 8 > $__hbN) __oob($t4);
$l6 = unpack('P', $__hbM, $t4)[1];
$t5 = $l1 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
$l3 = unpack('V', $__hbM, $t5)[1];
$t6 = $l1 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$l4 = unpack('V', $__hbM, $t6)[1];
$t7 = f787($l0);
$t8 = (($t7 & 255) === 106);
if ($t8) { break 1; }
$t9 = f785($l0);
f283($l0, 130);
$t10 = f1211($l0);
$t11 = ($t10 === 0);
if ($t11) { break 1; }
$t12 = $l0 + 548; if ($t12 + 4 > $__hbN) __oob($t12);
$l5 = unpack('V', $__hbM, $t12)[1];
do {
$t13 = $l3;
if ($t13) { break 1; }
$t14 = f1203($l2, $l5);
f306(($l0 + 320) & 0xFFFFFFFF, $t14);
} while (false);
$t15 = $l0 + 544; if ($t15 + 4 > $__hbN) __oob($t15);
$l0 = unpack('V', $__hbM, $t15)[1];
$t16 = $l1 + 16; $t17 = $l6; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l1 + 12; $t19 = $l3; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l1 + 8; $t21 = $l4; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = f821($l0, $l2, $l5, ($l1 + 8) & 0xFFFFFFFF);
$l0 = $t22;
break 2;
} while (false);
$t23 = f245($l0);
$l0 = $t23;
} while (false);
$__hbG0 = ($l1 + 32) & 0xFFFFFFFF;
return $l0;
}

function f376($l0) {
global $__hbM, $__hbN;
do {
$t0 = $l0 + 16; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = (__s32((unpack('V', $__hbM, $t0)[1])) < __s32(2147483650));
if ($t1) { break 1; }
f545(($l0 + 16) & 0xFFFFFFFF);
} while (false);
f542(($l0 + 64) & 0xFFFFFFFF);
}

function f377($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 96) & 0xFFFFFFFF;
$__hbG0 = $l2;
f374(($l2 + 16) & 0xFFFFFFFF, $l1);
$t0 = $l1 + 553; if ($t0 + 1 > $__hbN) __oob($t0);
$l3 = ord($__hbM[$t0]);
f378(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
do {
$t1 = $l1 + 312; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ((unpack('V', $__hbM, $t1)[1]) === 0);
if ($t2) { break 1; }
$t3 = $l1 + 553; $t4 = $l3; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
f348($l1, ($l2 + 16) & 0xFFFFFFFF);
$l1 = 254;
break 2;
} while (false);
$t5 = $l2 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
$l3 = unpack('V', $__hbM, $t5)[1];
$t6 = $l2 + 8; if ($t6 + 1 > $__hbN) __oob($t6);
$l1 = ord($__hbM[$t6]);
f376(($l2 + 16) & 0xFFFFFFFF);
} while (false);
$t7 = $l0 + 4; $t8 = $l3; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0; $t10 = $l1; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
$__hbG0 = ($l2 + 96) & 0xFFFFFFFF;
}

function f378($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = f334($l1, 19);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = $l1 + 553; if ($t2 + 1 > $__hbN) __oob($t2);
$l3 = ord($__hbM[$t2]);
$t3 = $l1 + 553; $t4 = $l3 | 32; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
f323(($l2 + 8) & 0xFFFFFFFF, $l1);
$t5 = $l2 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
$l4 = unpack('V', $__hbM, $t5)[1];
$t6 = $l2 + 8; if ($t6 + 1 > $__hbN) __oob($t6);
$l5 = ord($__hbM[$t6]);
$t7 = $l1 + 553; $t8 = $l3; if ($t7 + 1 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255);
$t9 = $l3 & 32;
if ($t9) { break 2; }
$t10 = $l1 + 296; if ($t10 + 1 > $__hbN) __oob($t10);
$t11 = ((ord($__hbM[$t10])) !== 126);
if ($t11) { break 2; }
} while (false);
f243($l1);
$l5 = 255;
} while (false);
$t12 = $l0 + 4; $t13 = $l4; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; $t15 = $l5; if ($t14 + 1 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f379($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 128) & 0xFFFFFFFF;
$__hbG0 = $l2;
f374(($l2 + 16) & 0xFFFFFFFF, $l1);
$t0 = $l1 + 553; if ($t0 + 1 > $__hbN) __oob($t0);
$l3 = ord($__hbM[$t0]);
f380(($l2 + 96) & 0xFFFFFFFF, $l1);
do {
do {
$t1 = f381(($l2 + 104) & 0xFFFFFFFF, 1068228);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$l4 = 5;
$t3 = f382($l1, ($l2 + 96) & 0xFFFFFFFF);
$l5 = $t3;
break 2;
} while (false);
f250(($l2 + 8) & 0xFFFFFFFF, $l1);
$t4 = $l2 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$l5 = unpack('V', $__hbM, $t4)[1];
$t5 = $l2 + 8; if ($t5 + 1 > $__hbN) __oob($t5);
$l4 = ord($__hbM[$t5]);
} while (false);
do {
do {
$t6 = $l1 + 312; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = ((unpack('V', $__hbM, $t6)[1]) === 0);
if ($t7) { break 1; }
$t8 = $l1 + 553; $t9 = $l3; if ($t8 + 1 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255);
f348($l1, ($l2 + 16) & 0xFFFFFFFF);
$l4 = 255;
break 2;
} while (false);
f376(($l2 + 16) & 0xFFFFFFFF);
} while (false);
$t10 = $l0 + 4; $t11 = $l5; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0; $t13 = $l4; if ($t12 + 1 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255);
$__hbG0 = ($l2 + 128) & 0xFFFFFFFF;
}

function f380($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = $l1 + 296; if ($t0 + 8 > $__hbN) __oob($t0);
$t1 = (((((unpack('P', $__hbM, $t0)[1]) & 0xFFFFFFFF)) & 255) === 160);
if ($t1) { break 1; }
f263($l0, $l1);
break 2;
} while (false);
$t2 = $l1 + 288; if ($t2 + 8 > $__hbN) __oob($t2);
$l5 = unpack('P', $__hbM, $t2)[1];
$t3 = $l1 + 304; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = unpack('V', $__hbM, $t3)[1];
f775(($l2 + 8) & 0xFFFFFFFF, $l1);
$t4 = $l1 + 299; if ($t4 + 1 > $__hbN) __oob($t4);
$l4 = ord($__hbM[$t4]);
$t5 = $l2 + 8; if ($t5 + 8 > $__hbN) __oob($t5);
$l6 = unpack('P', $__hbM, $t5)[1];
f337($l1);
$t6 = $l0 + 28; $t7 = $l4; if ($t6 + 1 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255);
$t8 = $l0 + 24; $t9 = 4294967295; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$l1 = ($l5 & 0xFFFFFFFF);
$t10 = $l0 + 20; $t11 = ((((__shru64($l5, 32)) & 0xFFFFFFFF)) - $l1) & 0xFFFFFFFF; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 16; $t13 = ($l3 + $l1) & 0xFFFFFFFF; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 8; $t15 = $l6; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l0; $t17 = $l5; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f381($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l0; if ($t0 + 8 > $__hbN) __oob($t0);
$t1 = $l2; $t2 = unpack('P', $__hbM, $t0)[1]; if ($t1 + 8 > $__hbN) __oob($t1);
__st64($__hbM, $t1, $t2);
$t3 = $l1; if ($t3 + 8 > $__hbN) __oob($t3);
$t4 = $l2 + 8; $t5 = unpack('P', $__hbM, $t3)[1]; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$t6 = f693($l2, ($l2 + 8) & 0xFFFFFFFF);
$l0 = $t6;
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
}

function f382($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l0 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = $l3 + 16; if ($t2 + 4 > $__hbN) __oob($t2);
$l0 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l0 < 32);
if ($t3) { break 1; }
$l0 = (($l0 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t4 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ($l0 < (unpack('V', $__hbM, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l3 + 16; $t7 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
break 2;
} while (false);
$t8 = f2853($l2, 4, 32);
$l0 = $t8;
$t9 = $l0;
if ($t9) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l1 + 24; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l0 + 24; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$t13 = $l1 + 16; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l0 + 16; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l1 + 8; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l0 + 8; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = $l1; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l0; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
return $l0;
}

function f383($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 96) & 0xFFFFFFFF;
$__hbG0 = $l2;
f374($l2, $l1);
$t0 = $l1 + 553; if ($t0 + 1 > $__hbN) __oob($t0);
$l3 = ord($__hbM[$t0]);
f384(($l2 + 80) & 0xFFFFFFFF, $l1);
do {
do {
$t1 = $l1 + 312; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ((unpack('V', $__hbM, $t1)[1]) === 0);
if ($t2) { break 1; }
$t3 = $l1 + 553; $t4 = $l3; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
f348($l1, $l2);
$t5 = $l0; $t6 = 2; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
break 2;
} while (false);
$t7 = $l2 + 88; if ($t7 + 8 > $__hbN) __oob($t7);
$t8 = $l0 + 8; $t9 = unpack('P', $__hbM, $t7)[1]; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$t10 = $l2 + 80; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l0; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
f376($l2);
} while (false);
$__hbG0 = ($l2 + 96) & 0xFFFFFFFF;
}

function f384($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = $l1 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) === 31);
if ($t1) { break 1; }
f864(($l2 + 8) & 0xFFFFFFFF, $l1);
$t2 = f423($l1, ($l2 + 8) & 0xFFFFFFFF);
$t3 = $l0 + 4; $t4 = $t2; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$l3 = 0;
break 2;
} while (false);
f1188(($l0 + 4) & 0xFFFFFFFF, $l1);
$l3 = 1;
} while (false);
$t5 = $l0; $t6 = $l3; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
do {
do {
do {
$t7 = $l1 + 296; if ($t7 + 8 > $__hbN) __oob($t7);
$l4 = unpack('P', $__hbM, $t7)[1];
$t8 = (($l4 & 256) !== 0);
if ($t8) { break 1; }
$t9 = (((($l4 & 0xFFFFFFFF)) & 255) === 59);
if ($t9) { break 2; }
} while (false);
f258($l0, $l1);
break 2;
} while (false);
f337($l1);
} while (false);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f385($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 96) & 0xFFFFFFFF;
$__hbG0 = $l2;
f374(($l2 + 16) & 0xFFFFFFFF, $l1);
$t0 = $l1 + 553; if ($t0 + 1 > $__hbN) __oob($t0);
$l3 = ord($__hbM[$t0]);
f386(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
do {
$t1 = $l1 + 312; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ((unpack('V', $__hbM, $t1)[1]) === 0);
if ($t2) { break 1; }
$t3 = $l1 + 553; $t4 = $l3; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
f348($l1, ($l2 + 16) & 0xFFFFFFFF);
$l1 = 255;
break 2;
} while (false);
$t5 = $l2 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
$l3 = unpack('V', $__hbM, $t5)[1];
$t6 = $l2 + 8; if ($t6 + 1 > $__hbN) __oob($t6);
$l1 = ord($__hbM[$t6]);
f376(($l2 + 16) & 0xFFFFFFFF);
} while (false);
$t7 = $l0 + 4; $t8 = $l3; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0; $t10 = $l1; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
$__hbG0 = ($l2 + 96) & 0xFFFFFFFF;
}

function f386($l0, $l1) {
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
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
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
$t1 = $l1 + 296; if ($t1 + 1 > $__hbN) __oob($t1);
$l4 = ord($__hbM[$t1]);
$t2 = ($l4 + 4294967233) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 12; } elseif ($t2 === 2) { break 12; } elseif ($t2 === 3) { break 12; } elseif ($t2 === 4) { break 3; } elseif ($t2 === 5) { break 4; } elseif ($t2 === 6) { break 12; } elseif ($t2 === 7) { break 5; } elseif ($t2 === 8) { break 6; } elseif ($t2 === 9) { break 12; } elseif ($t2 === 10) { break 7; } elseif ($t2 === 11) { break 12; } elseif ($t2 === 12) { break 12; } elseif ($t2 === 13) { break 8; } elseif ($t2 === 14) { break 12; } elseif ($t2 === 15) { break 9; } else { break 1; }
} while (false);
do {
do {
$t3 = ($l4 + 4294967243) & 0xFFFFFFFF;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 2; } else { break 11; }
} while (false);
f337($l1);
$t4 = $l1 + 548; if ($t4 + 4 > $__hbN) __oob($t4);
$l5 = unpack('V', $__hbM, $t4)[1];
do {
do {
$t5 = $l1 + 544; if ($t5 + 4 > $__hbN) __oob($t5);
$l6 = unpack('V', $__hbM, $t5)[1];
$t6 = $l6 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$l7 = unpack('V', $__hbM, $t6)[1];
$t7 = $l7 + 16; if ($t7 + 4 > $__hbN) __oob($t7);
$l4 = unpack('V', $__hbM, $t7)[1];
$t8 = ($l4 < 12);
if ($t8) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t9 = $l7; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = ($l4 < (unpack('V', $__hbM, $t9)[1]));
if ($t10) { break 1; }
$t11 = $l7 + 16; $t12 = $l4; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
break 2;
} while (false);
$t13 = f2853($l6, 4, 12);
$l4 = $t13;
$t14 = ($l4 === 0);
if ($t14) { break 15; }
} while (false);
$l7 = 0;
break 11;
} while (false);
f337($l1);
$t15 = $l1 + 548; if ($t15 + 4 > $__hbN) __oob($t15);
$l5 = unpack('V', $__hbM, $t15)[1];
do {
do {
$t16 = $l1 + 544; if ($t16 + 4 > $__hbN) __oob($t16);
$l6 = unpack('V', $__hbM, $t16)[1];
$t17 = $l6 + 8; if ($t17 + 4 > $__hbN) __oob($t17);
$l7 = unpack('V', $__hbM, $t17)[1];
$t18 = $l7 + 16; if ($t18 + 4 > $__hbN) __oob($t18);
$l4 = unpack('V', $__hbM, $t18)[1];
$t19 = ($l4 < 12);
if ($t19) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t20 = $l7; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = ($l4 < (unpack('V', $__hbM, $t20)[1]));
if ($t21) { break 1; }
$t22 = $l7 + 16; $t23 = $l4; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
break 2;
} while (false);
$t24 = f2853($l6, 4, 12);
$l4 = $t24;
$t25 = ($l4 === 0);
if ($t25) { break 14; }
} while (false);
$l7 = 2;
break 10;
} while (false);
f337($l1);
$t26 = $l1 + 548; if ($t26 + 4 > $__hbN) __oob($t26);
$l5 = unpack('V', $__hbM, $t26)[1];
do {
$t27 = $l1 + 544; if ($t27 + 4 > $__hbN) __oob($t27);
$l6 = unpack('V', $__hbM, $t27)[1];
$t28 = $l6 + 8; if ($t28 + 4 > $__hbN) __oob($t28);
$l7 = unpack('V', $__hbM, $t28)[1];
$t29 = $l7 + 16; if ($t29 + 4 > $__hbN) __oob($t29);
$l4 = unpack('V', $__hbM, $t29)[1];
$t30 = ($l4 < 12);
if ($t30) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t31 = $l7; if ($t31 + 4 > $__hbN) __oob($t31);
$t32 = ($l4 < (unpack('V', $__hbM, $t31)[1]));
if ($t32) { break 1; }
$t33 = $l7 + 16; $t34 = $l4; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
$l7 = 4;
break 10;
} while (false);
$l7 = 4;
$t35 = f2853($l6, 4, 12);
$l4 = $t35;
$t36 = $l4;
if ($t36) { break 9; }
break 12;
} while (false);
f337($l1);
$t37 = $l1 + 548; if ($t37 + 4 > $__hbN) __oob($t37);
$l5 = unpack('V', $__hbM, $t37)[1];
do {
do {
$t38 = $l1 + 544; if ($t38 + 4 > $__hbN) __oob($t38);
$l6 = unpack('V', $__hbM, $t38)[1];
$t39 = $l6 + 8; if ($t39 + 4 > $__hbN) __oob($t39);
$l7 = unpack('V', $__hbM, $t39)[1];
$t40 = $l7 + 16; if ($t40 + 4 > $__hbN) __oob($t40);
$l4 = unpack('V', $__hbM, $t40)[1];
$t41 = ($l4 < 12);
if ($t41) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t42 = $l7; if ($t42 + 4 > $__hbN) __oob($t42);
$t43 = ($l4 < (unpack('V', $__hbM, $t42)[1]));
if ($t43) { break 1; }
$t44 = $l7 + 16; $t45 = $l4; if ($t44 + 4 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255); $__hbM[$t44 + 1] = chr(($t45 >> 8) & 255); $__hbM[$t44 + 2] = chr(($t45 >> 16) & 255); $__hbM[$t44 + 3] = chr(($t45 >> 24) & 255);
break 2;
} while (false);
$t46 = f2853($l6, 4, 12);
$l4 = $t46;
$t47 = ($l4 === 0);
if ($t47) { break 12; }
} while (false);
$l7 = 6;
break 8;
} while (false);
f337($l1);
$t48 = $l1 + 548; if ($t48 + 4 > $__hbN) __oob($t48);
$l5 = unpack('V', $__hbM, $t48)[1];
do {
do {
$t49 = $l1 + 544; if ($t49 + 4 > $__hbN) __oob($t49);
$l6 = unpack('V', $__hbM, $t49)[1];
$t50 = $l6 + 8; if ($t50 + 4 > $__hbN) __oob($t50);
$l7 = unpack('V', $__hbM, $t50)[1];
$t51 = $l7 + 16; if ($t51 + 4 > $__hbN) __oob($t51);
$l4 = unpack('V', $__hbM, $t51)[1];
$t52 = ($l4 < 12);
if ($t52) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t53 = $l7; if ($t53 + 4 > $__hbN) __oob($t53);
$t54 = ($l4 < (unpack('V', $__hbM, $t53)[1]));
if ($t54) { break 1; }
$t55 = $l7 + 16; $t56 = $l4; if ($t55 + 4 > $__hbN) __oob($t55);
$__hbM[$t55] = chr($t56 & 255); $__hbM[$t55 + 1] = chr(($t56 >> 8) & 255); $__hbM[$t55 + 2] = chr(($t56 >> 16) & 255); $__hbM[$t55 + 3] = chr(($t56 >> 24) & 255);
break 2;
} while (false);
$t57 = f2853($l6, 4, 12);
$l4 = $t57;
$t58 = ($l4 === 0);
if ($t58) { break 11; }
} while (false);
$l7 = 7;
break 7;
} while (false);
f337($l1);
$t59 = $l1 + 548; if ($t59 + 4 > $__hbN) __oob($t59);
$l5 = unpack('V', $__hbM, $t59)[1];
do {
do {
$t60 = $l1 + 544; if ($t60 + 4 > $__hbN) __oob($t60);
$l6 = unpack('V', $__hbM, $t60)[1];
$t61 = $l6 + 8; if ($t61 + 4 > $__hbN) __oob($t61);
$l7 = unpack('V', $__hbM, $t61)[1];
$t62 = $l7 + 16; if ($t62 + 4 > $__hbN) __oob($t62);
$l4 = unpack('V', $__hbM, $t62)[1];
$t63 = ($l4 < 12);
if ($t63) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t64 = $l7; if ($t64 + 4 > $__hbN) __oob($t64);
$t65 = ($l4 < (unpack('V', $__hbM, $t64)[1]));
if ($t65) { break 1; }
$t66 = $l7 + 16; $t67 = $l4; if ($t66 + 4 > $__hbN) __oob($t66);
$__hbM[$t66] = chr($t67 & 255); $__hbM[$t66 + 1] = chr(($t67 >> 8) & 255); $__hbM[$t66 + 2] = chr(($t67 >> 16) & 255); $__hbM[$t66 + 3] = chr(($t67 >> 24) & 255);
break 2;
} while (false);
$t68 = f2853($l6, 4, 12);
$l4 = $t68;
$t69 = ($l4 === 0);
if ($t69) { break 10; }
} while (false);
$l7 = 8;
break 6;
} while (false);
f337($l1);
$t70 = $l1 + 548; if ($t70 + 4 > $__hbN) __oob($t70);
$l5 = unpack('V', $__hbM, $t70)[1];
do {
do {
$t71 = $l1 + 544; if ($t71 + 4 > $__hbN) __oob($t71);
$l6 = unpack('V', $__hbM, $t71)[1];
$t72 = $l6 + 8; if ($t72 + 4 > $__hbN) __oob($t72);
$l7 = unpack('V', $__hbM, $t72)[1];
$t73 = $l7 + 16; if ($t73 + 4 > $__hbN) __oob($t73);
$l4 = unpack('V', $__hbM, $t73)[1];
$t74 = ($l4 < 12);
if ($t74) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t75 = $l7; if ($t75 + 4 > $__hbN) __oob($t75);
$t76 = ($l4 < (unpack('V', $__hbM, $t75)[1]));
if ($t76) { break 1; }
$t77 = $l7 + 16; $t78 = $l4; if ($t77 + 4 > $__hbN) __oob($t77);
$__hbM[$t77] = chr($t78 & 255); $__hbM[$t77 + 1] = chr(($t78 >> 8) & 255); $__hbM[$t77 + 2] = chr(($t78 >> 16) & 255); $__hbM[$t77 + 3] = chr(($t78 >> 24) & 255);
break 2;
} while (false);
$t79 = f2853($l6, 4, 12);
$l4 = $t79;
$t80 = ($l4 === 0);
if ($t80) { break 9; }
} while (false);
$l7 = 9;
break 5;
} while (false);
f337($l1);
$t81 = $l1 + 548; if ($t81 + 4 > $__hbN) __oob($t81);
$l5 = unpack('V', $__hbM, $t81)[1];
do {
do {
$t82 = $l1 + 544; if ($t82 + 4 > $__hbN) __oob($t82);
$l6 = unpack('V', $__hbM, $t82)[1];
$t83 = $l6 + 8; if ($t83 + 4 > $__hbN) __oob($t83);
$l7 = unpack('V', $__hbM, $t83)[1];
$t84 = $l7 + 16; if ($t84 + 4 > $__hbN) __oob($t84);
$l4 = unpack('V', $__hbM, $t84)[1];
$t85 = ($l4 < 12);
if ($t85) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t86 = $l7; if ($t86 + 4 > $__hbN) __oob($t86);
$t87 = ($l4 < (unpack('V', $__hbM, $t86)[1]));
if ($t87) { break 1; }
$t88 = $l7 + 16; $t89 = $l4; if ($t88 + 4 > $__hbN) __oob($t88);
$__hbM[$t88] = chr($t89 & 255); $__hbM[$t88 + 1] = chr(($t89 >> 8) & 255); $__hbM[$t88 + 2] = chr(($t89 >> 16) & 255); $__hbM[$t88 + 3] = chr(($t89 >> 24) & 255);
break 2;
} while (false);
$t90 = f2853($l6, 4, 12);
$l4 = $t90;
$t91 = ($l4 === 0);
if ($t91) { break 8; }
} while (false);
$l7 = 11;
break 4;
} while (false);
f337($l1);
$l7 = 12;
$t92 = $l1 + 548; if ($t92 + 4 > $__hbN) __oob($t92);
$l5 = unpack('V', $__hbM, $t92)[1];
do {
$t93 = $l1 + 544; if ($t93 + 4 > $__hbN) __oob($t93);
$l8 = unpack('V', $__hbM, $t93)[1];
$t94 = $l8 + 8; if ($t94 + 4 > $__hbN) __oob($t94);
$l6 = unpack('V', $__hbM, $t94)[1];
$t95 = $l6 + 16; if ($t95 + 4 > $__hbN) __oob($t95);
$l4 = unpack('V', $__hbM, $t95)[1];
$t96 = ($l4 < 12);
if ($t96) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t97 = $l6; if ($t97 + 4 > $__hbN) __oob($t97);
$t98 = ($l4 < (unpack('V', $__hbM, $t97)[1]));
if ($t98) { break 1; }
$t99 = $l6 + 16; $t100 = $l4; if ($t99 + 4 > $__hbN) __oob($t99);
$__hbM[$t99] = chr($t100 & 255); $__hbM[$t99 + 1] = chr(($t100 >> 8) & 255); $__hbM[$t99 + 2] = chr(($t100 >> 16) & 255); $__hbM[$t99 + 3] = chr(($t100 >> 24) & 255);
$l7 = 12;
break 4;
} while (false);
$t101 = f2853($l8, 4, 12);
$l4 = $t101;
$t102 = ($l4 === 0);
if ($t102) { break 6; }
break 3;
} while (false);
f337($l1);
$t103 = $l1 + 548; if ($t103 + 4 > $__hbN) __oob($t103);
$l5 = unpack('V', $__hbM, $t103)[1];
do {
do {
$t104 = $l1 + 544; if ($t104 + 4 > $__hbN) __oob($t104);
$l6 = unpack('V', $__hbM, $t104)[1];
$t105 = $l6 + 8; if ($t105 + 4 > $__hbN) __oob($t105);
$l7 = unpack('V', $__hbM, $t105)[1];
$t106 = $l7 + 16; if ($t106 + 4 > $__hbN) __oob($t106);
$l4 = unpack('V', $__hbM, $t106)[1];
$t107 = ($l4 < 12);
if ($t107) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t108 = $l7; if ($t108 + 4 > $__hbN) __oob($t108);
$t109 = ($l4 < (unpack('V', $__hbM, $t108)[1]));
if ($t109) { break 1; }
$t110 = $l7 + 16; $t111 = $l4; if ($t110 + 4 > $__hbN) __oob($t110);
$__hbM[$t110] = chr($t111 & 255); $__hbM[$t110 + 1] = chr(($t111 >> 8) & 255); $__hbM[$t110 + 2] = chr(($t111 >> 16) & 255); $__hbM[$t110 + 3] = chr(($t111 >> 24) & 255);
break 2;
} while (false);
$t112 = f2853($l6, 4, 12);
$l4 = $t112;
$t113 = ($l4 === 0);
if ($t113) { break 6; }
} while (false);
$l7 = 1;
break 2;
} while (false);
$t114 = ($l4 !== 91);
if ($t114) { break 2; }
f337($l1);
$t115 = $l1 + 548; if ($t115 + 4 > $__hbN) __oob($t115);
$l5 = unpack('V', $__hbM, $t115)[1];
do {
do {
$t116 = $l1 + 544; if ($t116 + 4 > $__hbN) __oob($t116);
$l6 = unpack('V', $__hbM, $t116)[1];
$t117 = $l6 + 8; if ($t117 + 4 > $__hbN) __oob($t117);
$l7 = unpack('V', $__hbM, $t117)[1];
$t118 = $l7 + 16; if ($t118 + 4 > $__hbN) __oob($t118);
$l4 = unpack('V', $__hbM, $t118)[1];
$t119 = ($l4 < 12);
if ($t119) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t120 = $l7; if ($t120 + 4 > $__hbN) __oob($t120);
$t121 = ($l4 < (unpack('V', $__hbM, $t120)[1]));
if ($t121) { break 1; }
$t122 = $l7 + 16; $t123 = $l4; if ($t122 + 4 > $__hbN) __oob($t122);
$__hbM[$t122] = chr($t123 & 255); $__hbM[$t122 + 1] = chr(($t123 >> 8) & 255); $__hbM[$t122 + 2] = chr(($t123 >> 16) & 255); $__hbM[$t122 + 3] = chr(($t123 >> 24) & 255);
break 2;
} while (false);
$t124 = f2853($l6, 4, 12);
$l4 = $t124;
$t125 = ($l4 === 0);
if ($t125) { break 5; }
} while (false);
$l7 = 5;
} while (false);
$t126 = $l4 + 8; $t127 = 4294967295; if ($t126 + 4 > $__hbN) __oob($t126);
$__hbM[$t126] = chr($t127 & 255); $__hbM[$t126 + 1] = chr(($t127 >> 8) & 255); $__hbM[$t126 + 2] = chr(($t127 >> 16) & 255); $__hbM[$t126 + 3] = chr(($t127 >> 24) & 255);
$t128 = $l4 + 4; $t129 = $l5; if ($t128 + 4 > $__hbN) __oob($t128);
$__hbM[$t128] = chr($t129 & 255); $__hbM[$t128 + 1] = chr(($t129 >> 8) & 255); $__hbM[$t128 + 2] = chr(($t129 >> 16) & 255); $__hbM[$t128 + 3] = chr(($t129 >> 24) & 255);
$t130 = $l4; $t131 = $l3; if ($t130 + 4 > $__hbN) __oob($t130);
$__hbM[$t130] = chr($t131 & 255); $__hbM[$t130 + 1] = chr(($t131 >> 8) & 255); $__hbM[$t130 + 2] = chr(($t131 >> 16) & 255); $__hbM[$t130 + 3] = chr(($t131 >> 24) & 255);
$t132 = $l1 + 296; if ($t132 + 1 > $__hbN) __oob($t132);
$t133 = ((ord($__hbM[$t132])) !== 101);
if ($t133) { break 2; }
} while (false);
f260(($l2 + 8) & 0xFFFFFFFF, $l1);
$t134 = $l2 + 12; if ($t134 + 4 > $__hbN) __oob($t134);
$l4 = unpack('V', $__hbM, $t134)[1];
$t135 = $l2 + 8; if ($t135 + 1 > $__hbN) __oob($t135);
$l7 = ord($__hbM[$t135]);
} while (false);
$t136 = $l0 + 4; $t137 = $l4; if ($t136 + 4 > $__hbN) __oob($t136);
$__hbM[$t136] = chr($t137 & 255); $__hbM[$t136 + 1] = chr(($t137 >> 8) & 255); $__hbM[$t136 + 2] = chr(($t137 >> 16) & 255); $__hbM[$t136 + 3] = chr(($t137 >> 24) & 255);
$t138 = $l0; $t139 = $l7; if ($t138 + 1 > $__hbN) __oob($t138);
$__hbM[$t138] = chr($t139 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f387($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l1;
f374($l1, $l0);
$t0 = $l0 + 553; if ($t0 + 1 > $__hbN) __oob($t0);
$l2 = ord($__hbM[$t0]);
f388($l0);
do {
do {
$t1 = $l0 + 312; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 553; $t4 = $l2; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
f348($l0, $l1);
break 2;
} while (false);
f376($l1);
} while (false);
$__hbG0 = ($l1 + 80) & 0xFFFFFFFF;
return (int)(($l3 === 0));
}

function f388($l0) {
global $__hbM, $__hbN;
$l1 = 0;
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$l1 = ord($__hbM[$t0]);
$t1 = ($l1 + 4294967255) & 0xFFFFFFFF;
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 3; } else { break 1; }
} while (false);
$t2 = ($l1 === 10);
if ($t2) { break 4; }
$t3 = ($l1 === 87);
if ($t3) { break 3; }
} while (false);
$t4 = f1340($l0);
$t5 = ($t4 === 0);
if ($t5) { break 4; }
break 5;
} while (false);
f337($l0);
$t6 = f1339($l0);
$t7 = ($t6 === 0);
if ($t7) { break 3; }
break 4;
} while (false);
f337($l0);
$t8 = f1336($l0);
$t9 = ($t8 === 0);
if ($t9) { break 2; }
break 3;
} while (false);
f337($l0);
$t10 = $l0 + 296; if ($t10 + 1 > $__hbN) __oob($t10);
$t11 = ((ord($__hbM[$t10])) === 17);
if ($t11) { break 2; }
} while (false);
f243($l0);
} while (false);
}

function f389($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l1;
f374($l1, $l0);
$t0 = $l0 + 553; if ($t0 + 1 > $__hbN) __oob($t0);
$l2 = ord($__hbM[$t0]);
f390($l0);
do {
do {
$t1 = $l0 + 312; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 553; $t4 = $l2; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
f348($l0, $l1);
break 2;
} while (false);
f376($l1);
} while (false);
$__hbG0 = ($l1 + 80) & 0xFFFFFFFF;
return (int)(($l3 === 0));
}

function f390($l0) {
do {
$t0 = f1340($l0);
$t1 = $t0;
if ($t1) { break 1; }
f243($l0);
} while (false);
}

function f391($l0, $l1, $l2, $l3, $l4) {
global $__hbG0;
$l5 = 0;
$l5 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l5;
f392(($l5 + 4) & 0xFFFFFFFF, $l3, $l4);
f2780($l0, ($l5 + 4) & 0xFFFFFFFF, $l1, $l2);
$__hbG0 = ($l5 + 16) & 0xFFFFFFFF;
}

function f392($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
f122(($l3 + 8) & 0xFFFFFFFF, $l2, 1, 1);
$t0 = $l3 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l3 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
$t2 = $l0 + 8; $t3 = 0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 4; $t5 = $l5; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = $l4; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
do {
$t8 = ($l2 === 0);
if ($t8) { break 1; }
do {
$t9 = ($l2 === 0);
if ($t9) { break 1; }
__copy($__hbM, $l5, $l1, $l2);
} while (false);
$t10 = $l0 + 8; $t11 = $l2; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f393($l0, $l1, $l2, $l3, $l4) {
global $__hbG0;
$l5 = 0;
$l5 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l5;
f392(($l5 + 4) & 0xFFFFFFFF, $l3, $l4);
f2779($l0, ($l5 + 4) & 0xFFFFFFFF, $l1, $l2);
$__hbG0 = ($l5 + 16) & 0xFFFFFFFF;
}

