<?php
namespace AstroValidation;
function f1022($l0, $l1, $l2) {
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
$l11 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l0 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l11 = unpack('P', $__hbM, $t0)[1];
f283($l0, 108);
f327(($l3 + 8) & 0xFFFFFFFF, $l0, 131, 100, ($l11 & 0xFFFFFFFF), ((__shru64($l11, 32)) & 0xFFFFFFFF));
$t1 = $l3 + 16; if ($t1 + 8 > $__hbN) __oob($t1);
$l11 = unpack('P', $__hbM, $t1)[1];
$t2 = $l3 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = unpack('V', $__hbM, $t2)[1];
$t3 = $l3 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l5 = unpack('V', $__hbM, $t3)[1];
do {
$t4 = $l3 + 24; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ((unpack('V', $__hbM, $t4)[1]) !== 1);
if ($t5) { break 1; }
$t6 = $l3 + 28; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l0 + 548; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = f939(1069489, 28, unpack('V', $__hbM, $t6)[1], unpack('V', $__hbM, $t7)[1]);
f306(($l0 + 320) & 0xFFFFFFFF, $t8);
} while (false);
f283($l0, 131);
do {
$t9 = ($l4 === 1);
if ($t9) { break 1; }
$t10 = $l0 + 548; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = f1212($l1, unpack('V', $__hbM, $t10)[1]);
f306(($l0 + 320) & 0xFFFFFFFF, $t11);
} while (false);
do {
do {
do {
$t12 = f963($l0);
$l6 = $t12;
$t13 = ($l6 === 0);
if ($t13) { break 1; }
f1199($l0);
$t14 = $l0 + 548; if ($t14 + 4 > $__hbN) __oob($t14);
$l7 = unpack('V', $__hbM, $t14)[1];
$t15 = f1017($l2, 9);
$l8 = $t15;
$t16 = f1017($l2, 10);
$l9 = $t16;
do {
do {
$t17 = $l0 + 544; if ($t17 + 4 > $__hbN) __oob($t17);
$l10 = unpack('V', $__hbM, $t17)[1];
$t18 = $l10 + 8; if ($t18 + 4 > $__hbN) __oob($t18);
$l2 = unpack('V', $__hbM, $t18)[1];
$t19 = $l2 + 16; if ($t19 + 4 > $__hbN) __oob($t19);
$l0 = unpack('V', $__hbM, $t19)[1];
$t20 = ($l0 < 36);
if ($t20) { break 1; }
$l0 = (($l0 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t21 = $l2; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = ($l0 < (unpack('V', $__hbM, $t21)[1]));
if ($t22) { break 1; }
$t23 = $l2 + 16; $t24 = $l0; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
break 2;
} while (false);
$t25 = f2853($l10, 4, 36);
$l0 = $t25;
$t26 = ($l0 === 0);
if ($t26) { break 4; }
} while (false);
$t27 = $l0 + 33; $t28 = $l9; if ($t27 + 1 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255);
$t29 = $l0 + 32; $t30 = $l8; if ($t29 + 1 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255);
$t31 = $l0 + 28; $t32 = 4294967295; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l0 + 24; $t34 = $l6; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0 + 16; $t36 = $l11; if ($t35 + 8 > $__hbN) __oob($t35);
__st64($__hbM, $t35, $t36);
$t37 = $l0 + 12; $t38 = $l4; if ($t37 + 4 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255); $__hbM[$t37 + 1] = chr(($t38 >> 8) & 255); $__hbM[$t37 + 2] = chr(($t38 >> 16) & 255); $__hbM[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l0 + 8; $t40 = $l5; if ($t39 + 4 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255); $__hbM[$t39 + 2] = chr(($t40 >> 16) & 255); $__hbM[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l0 + 4; $t42 = $l7; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l0; $t44 = $l1; if ($t43 + 4 > $__hbN) __oob($t43);
$__hbM[$t43] = chr($t44 & 255); $__hbM[$t43 + 1] = chr(($t44 >> 8) & 255); $__hbM[$t43 + 2] = chr(($t44 >> 16) & 255); $__hbM[$t43 + 3] = chr(($t44 >> 24) & 255);
break 2;
} while (false);
$t45 = $l0 + 548; if ($t45 + 4 > $__hbN) __oob($t45);
$t46 = f1213($l1, unpack('V', $__hbM, $t45)[1]);
$t47 = f268($l0, $t46);
$l0 = $t47;
} while (false);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1023($l0, $l1) {
$t0 = f447(1078599, 30);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1024($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__hbM, $__hbN;
global $__hbG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l7 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l7;
f1026(($l7 + 4) & 0xFFFFFFFF, $l1, $l5);
$t0 = $l7 + 12; if ($t0 + 1 > $__hbN) __oob($t0);
$l8 = ord($__hbM[$t0]);
$t1 = $l7 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l9 = unpack('V', $__hbM, $t1)[1];
$t2 = $l7 + 4; if ($t2 + 1 > $__hbN) __oob($t2);
$l10 = ord($__hbM[$t2]);
$t3 = f1017($l5, 2);
$t4 = f1031($l1, $t3, 0, 1);
$l11 = $t4;
$t5 = $l1 + 544; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1 + 548; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = unpack('V', $__hbM, $t5)[1];
$t8 = unpack('V', $__hbM, $t6)[1];
$t9 = f1017($l5, 10);
$t10 = f1017($l5, 12);
$t11 = f1032($l5);
$t12 = f409($t7, $l2, $t8, $l3, $l6, $l10, $l9, $l11, $l4, $l8, $t9, $t10, 0, $t11);
$l4 = $t12;
f1034($l1, $l4);
f483($l1, $l5, 61182, 0);
$t13 = $l0 + 4; $t14 = $l4; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0; $t16 = 1; if ($t15 + 1 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255);
$__hbG0 = ($l7 + 16) & 0xFFFFFFFF;
}

function f1025($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
f337($l1);
$t0 = $l1 + 553; if ($t0 + 1 > $__hbN) __oob($t0);
$l4 = ord($__hbM[$t0]);
$t1 = $l1 + 553; $t2 = ($l4 & 241) | 4; if ($t1 + 1 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255);
$t3 = f1029($l1);
$l5 = $t3;
$t4 = $l1 + 553; $t5 = $l4; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
$t6 = $l1 + 548; if ($t6 + 4 > $__hbN) __oob($t6);
$l6 = unpack('V', $__hbM, $t6)[1];
$t7 = $l1 + 544; if ($t7 + 4 > $__hbN) __oob($t7);
$l4 = unpack('V', $__hbM, $t7)[1];
$t8 = $l5 + 16; if ($t8 + 8 > $__hbN) __oob($t8);
$t9 = $l3 + 8; $t10 = unpack('P', $__hbM, $t8)[1]; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$t11 = $l5 + 8; if ($t11 + 8 > $__hbN) __oob($t11);
$t12 = $l3; $t13 = unpack('P', $__hbM, $t11)[1]; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
do {
do {
$t14 = $l4 + 8; if ($t14 + 4 > $__hbN) __oob($t14);
$l5 = unpack('V', $__hbM, $t14)[1];
$t15 = $l5 + 16; if ($t15 + 4 > $__hbN) __oob($t15);
$l1 = unpack('V', $__hbM, $t15)[1];
$t16 = ($l1 < 32);
if ($t16) { break 1; }
$l1 = (($l1 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t17 = $l5; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = ($l1 < (unpack('V', $__hbM, $t17)[1]));
if ($t18) { break 1; }
$t19 = $l5 + 16; $t20 = $l1; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
break 2;
} while (false);
$t21 = f2853($l4, 4, 32);
$l1 = $t21;
$t22 = $l1;
if ($t22) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t23 = $l1 + 4; $t24 = $l6; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1; $t26 = $l2; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l3; if ($t27 + 8 > $__hbN) __oob($t27);
$t28 = $l1 + 8; $t29 = unpack('P', $__hbM, $t27)[1]; if ($t28 + 8 > $__hbN) __oob($t28);
__st64($__hbM, $t28, $t29);
$t30 = $l3 + 8; if ($t30 + 8 > $__hbN) __oob($t30);
$t31 = $l1 + 16; $t32 = unpack('P', $__hbM, $t30)[1]; if ($t31 + 8 > $__hbN) __oob($t31);
__st64($__hbM, $t31, $t32);
$t33 = $l1 + 24; $t34 = 4294967295; if ($t33 + 8 > $__hbN) __oob($t33);
__st64($__hbM, $t33, $t34);
$t35 = $l0 + 4; $t36 = $l1; if ($t35 + 4 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255); $__hbM[$t35 + 1] = chr(($t36 >> 8) & 255); $__hbM[$t35 + 2] = chr(($t36 >> 16) & 255); $__hbM[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l0; $t38 = 0; if ($t37 + 1 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f1026($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
$t0 = $l2 + 16; if ($t0 + 2 > $__hbN) __oob($t0);
$l4 = (ord($__hbM[$t0]) | (ord($__hbM[$t0 + 1]) << 8));
$t1 = (($l4 & 3584) === 0);
if ($t1) { break 1; }
f643($l1, $l2, 57855, $l1);
} while (false);
do {
do {
do {
do {
$t2 = $l1 + 296; if ($t2 + 1 > $__hbN) __oob($t2);
$t3 = ((ord($__hbM[$t2])) !== 166);
if ($t3) { break 1; }
f906(($l3 + 8) & 0xFFFFFFFF, $l1);
$t4 = (($l4 & 14) === 0);
if ($t4) { break 3; }
$t5 = $l1 + 552; if ($t5 + 1 > $__hbN) __oob($t5);
$t6 = (ord($__hbM[$t5])) & 1;
if ($t6) { break 2; }
break 3;
} while (false);
f1027($l0, $l1);
break 3;
} while (false);
f666($l1, $l2, 61425, 0);
} while (false);
do {
$t7 = f303(($l3 + 16) & 0xFFFFFFFF, 1068228);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = $l3 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l3 + 12; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = f1028(unpack('V', $__hbM, $t9)[1], unpack('V', $__hbM, $t10)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t11);
} while (false);
$t12 = f423($l1, ($l3 + 8) & 0xFFFFFFFF);
$l1 = $t12;
$t13 = $l0 + 8; $t14 = 0; if ($t13 + 1 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255);
$t15 = $l0 + 4; $t16 = $l1; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; $t18 = 65; if ($t17 + 1 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255);
} while (false);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
}

function f1027($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = $l1 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$l3 = ord($__hbM[$t0]);
$t1 = ($l3 !== 160);
if ($t1) { break 1; }
f894(($l2 + 8) & 0xFFFFFFFF, $l1);
$l3 = 0;
$t2 = $l2 + 8; if ($t2 + 1 > $__hbN) __oob($t2);
$l4 = ord($__hbM[$t2]);
$t3 = $l2 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$l1 = unpack('V', $__hbM, $t3)[1];
break 2;
} while (false);
do {
$t4 = (((($l3 + 107) & 0xFFFFFFFF) & 255) < 11);
if ($t4) { break 1; }
do {
do {
$t5 = ($l3 === 108);
if ($t5) { break 1; }
$t6 = ($l3 === 166);
if ($t6) { break 2; }
f864(($l2 + 56) & 0xFFFFFFFF, $l1);
$t7 = f423($l1, ($l2 + 56) & 0xFFFFFFFF);
$l1 = $t7;
$l3 = 0;
$l4 = 64;
break 4;
} while (false);
f1093(($l2 + 24) & 0xFFFFFFFF, $l1);
$l3 = 1;
$t8 = $l2 + 24; if ($t8 + 1 > $__hbN) __oob($t8);
$l4 = ord($__hbM[$t8]);
$t9 = $l2 + 28; if ($t9 + 4 > $__hbN) __oob($t9);
$l1 = unpack('V', $__hbM, $t9)[1];
break 3;
} while (false);
f906(($l2 + 32) & 0xFFFFFFFF, $l1);
$t10 = $l2 + 40; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l2 + 44; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = $l2 + 32; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = $l2 + 36; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = f1094(unpack('V', $__hbM, $t10)[1], unpack('V', $__hbM, $t11)[1], unpack('V', $__hbM, $t12)[1], unpack('V', $__hbM, $t13)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t14);
$l3 = 0;
$l4 = 65;
$t15 = f423($l1, ($l2 + 32) & 0xFFFFFFFF);
$l1 = $t15;
break 2;
} while (false);
f894(($l2 + 16) & 0xFFFFFFFF, $l1);
$l3 = 0;
$t16 = $l2 + 16; if ($t16 + 1 > $__hbN) __oob($t16);
$l4 = ord($__hbM[$t16]);
$t17 = $l2 + 20; if ($t17 + 4 > $__hbN) __oob($t17);
$l1 = unpack('V', $__hbM, $t17)[1];
} while (false);
$t18 = $l0 + 8; $t19 = $l3; if ($t18 + 1 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255);
$t20 = $l0 + 4; $t21 = $l1; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0; $t23 = $l4; if ($t22 + 1 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255);
$__hbG0 = ($l2 + 80) & 0xFFFFFFFF;
}

function f1028($l0, $l1) {
$t0 = f447(1077124, 50);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1029($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l5 = unpack('P', $__hbM, $t0)[1];
f282($l1, $l0, 109, 132);
$t1 = $l0 + 548; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
do {
do {
$t2 = $l0 + 544; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$t3 = $l3 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
$t4 = $l4 + 16; if ($t4 + 4 > $__hbN) __oob($t4);
$l0 = unpack('V', $__hbM, $t4)[1];
$t5 = ($l0 < 32);
if ($t5) { break 1; }
$l0 = (($l0 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t6 = $l4; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = ($l0 < (unpack('V', $__hbM, $t6)[1]));
if ($t7) { break 1; }
$t8 = $l4 + 16; $t9 = $l0; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
break 2;
} while (false);
$t10 = f2853($l3, 4, 32);
$l0 = $t10;
$t11 = $l0;
if ($t11) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = $l0 + 4; $t13 = $l2; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; $t15 = $l5; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l1; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l0 + 8; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = $l1 + 8; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l0 + 16; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = $l0 + 24; $t23 = 4294967295; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
}

function f1030($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__hbM, $__hbN;
$t0 = f1017($l9, 2);
$t1 = f1031($l1, $t0, $l4, 1);
$l4 = $t1;
$t2 = $l1 + 544; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l1 + 548; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = unpack('V', $__hbM, $t2)[1];
$t5 = unpack('V', $__hbM, $t3)[1];
$t6 = f1017($l9, 10);
$t7 = f1017($l9, 12);
$t8 = f1032($l9);
$t9 = f409($t4, $l2, $t5, $l3, $l10, $l5, $l6, $l4, 1, $l7, $t6, $t7, $l8, $t8);
$l9 = $t9;
f1033($l1, $l9);
$t10 = $l0 + 4; $t11 = $l9; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0; $t13 = 1; if ($t12 + 1 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255);
}

function f1031($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l0 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
$t1 = $l4 + 8; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l4 + 44; $t4 = 0; if ($t3 + 2 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255);
$t5 = $l4 + 28; $t6 = 0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = f1233($l0, $l5, $l4, $l1, $l2, $l3, 1, ($l4 + 28) & 0xFFFFFFFF);
$l0 = $t7;
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
return $l0;
}

function f1032($l0) {
global $__hbM, $__hbN;
do {
$t0 = $l0 + 16; if ($t0 + 2 > $__hbN) __oob($t0);
$l0 = (ord($__hbM[$t0]) | (ord($__hbM[$t0 + 1]) << 8));
$t1 = (($l0 & 8) === 0);
if ($t1) { break 1; }
$s0 = 2;
return $s0;
} while (false);
do {
$t2 = (($l0 & 4) === 0);
if ($t2) { break 1; }
$s0 = 1;
return $s0;
} while (false);
return ((($l0 >> (1 & 31)) & 1) + 4294967295) & 0xFFFFFFFF;
}

function f1033($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1011($l0, $l1);
do {
$t0 = $l1 + 40; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = f2553(ord($__hbM[$t0]));
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = $l1 + 32; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = (unpack('V', $__hbM, $t3)[1]) + 52; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ((unpack('V', $__hbM, $t4)[1]) === 0);
if ($t5) { break 1; }
$l3 = ($l1 + 24) & 0xFFFFFFFF;
f1470(($l2 + 16) & 0xFFFFFFFF, $l3);
do {
do {
$t6 = $l2 + 16; if ($t6 + 4 > $__hbN) __oob($t6);
$l1 = unpack('V', $__hbM, $t6)[1];
$t7 = ($l1 === 0);
if ($t7) { break 1; }
$t8 = $l2 + 28; if ($t8 + 4 > $__hbN) __oob($t8);
$l3 = unpack('V', $__hbM, $t8)[1];
$t9 = $l2 + 24; if ($t9 + 4 > $__hbN) __oob($t9);
$l4 = unpack('V', $__hbM, $t9)[1];
$t10 = $l2 + 20; if ($t10 + 4 > $__hbN) __oob($t10);
$l5 = unpack('V', $__hbM, $t10)[1];
break 2;
} while (false);
$t11 = $l0 + 308; if ($t11 + 4 > $__hbN) __oob($t11);
$l1 = unpack('V', $__hbM, $t11)[1];
$t12 = $l0 + 304; if ($t12 + 4 > $__hbN) __oob($t12);
$l5 = unpack('V', $__hbM, $t12)[1];
f2577(($l2 + 8) & 0xFFFFFFFF, $l3);
$t13 = $l2 + 8; if ($t13 + 4 > $__hbN) __oob($t13);
$l4 = unpack('V', $__hbM, $t13)[1];
$t14 = $l2 + 12; if ($t14 + 4 > $__hbN) __oob($t14);
$l3 = unpack('V', $__hbM, $t14)[1];
f757($l2, $l5, $l1, $l4, $l3, 1068268);
$t15 = $l2 + 4; if ($t15 + 4 > $__hbN) __oob($t15);
$l5 = unpack('V', $__hbM, $t15)[1];
$t16 = $l2; if ($t16 + 4 > $__hbN) __oob($t16);
$l1 = unpack('V', $__hbM, $t16)[1];
} while (false);
$t17 = f1041($l1, $l5, $l4, $l3);
f306(($l0 + 320) & 0xFFFFFFFF, $t17);
} while (false);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f1034($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1011($l0, $l1);
do {
do {
do {
$t0 = $l1 + 41; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) + 4294967294) & 0xFFFFFFFF;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } else { break 3; }
} while (false);
$t2 = $l1 + 32; if ($t2 + 4 > $__hbN) __oob($t2);
f992($l0, unpack('V', $__hbM, $t2)[1]);
break 2;
} while (false);
$t3 = $l1 + 32; if ($t3 + 4 > $__hbN) __oob($t3);
f994($l0, unpack('V', $__hbM, $t3)[1]);
} while (false);
do {
$t4 = $l1 + 40; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = f2553(ord($__hbM[$t4]));
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$t7 = $l1 + 32; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = (unpack('V', $__hbM, $t7)[1]) + 52; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = ((unpack('V', $__hbM, $t8)[1]) === 0);
if ($t9) { break 1; }
$l3 = ($l1 + 24) & 0xFFFFFFFF;
f1470(($l2 + 16) & 0xFFFFFFFF, $l3);
do {
do {
$t10 = $l2 + 16; if ($t10 + 4 > $__hbN) __oob($t10);
$l1 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l1 === 0);
if ($t11) { break 1; }
$t12 = $l2 + 28; if ($t12 + 4 > $__hbN) __oob($t12);
$l3 = unpack('V', $__hbM, $t12)[1];
$t13 = $l2 + 24; if ($t13 + 4 > $__hbN) __oob($t13);
$l4 = unpack('V', $__hbM, $t13)[1];
$t14 = $l2 + 20; if ($t14 + 4 > $__hbN) __oob($t14);
$l5 = unpack('V', $__hbM, $t14)[1];
break 2;
} while (false);
$t15 = $l0 + 308; if ($t15 + 4 > $__hbN) __oob($t15);
$l1 = unpack('V', $__hbM, $t15)[1];
$t16 = $l0 + 304; if ($t16 + 4 > $__hbN) __oob($t16);
$l5 = unpack('V', $__hbM, $t16)[1];
f2577(($l2 + 8) & 0xFFFFFFFF, $l3);
$t17 = $l2 + 8; if ($t17 + 4 > $__hbN) __oob($t17);
$l4 = unpack('V', $__hbM, $t17)[1];
$t18 = $l2 + 12; if ($t18 + 4 > $__hbN) __oob($t18);
$l3 = unpack('V', $__hbM, $t18)[1];
f757($l2, $l5, $l1, $l4, $l3, 1068284);
$t19 = $l2 + 4; if ($t19 + 4 > $__hbN) __oob($t19);
$l5 = unpack('V', $__hbM, $t19)[1];
$t20 = $l2; if ($t20 + 4 > $__hbN) __oob($t20);
$l1 = unpack('V', $__hbM, $t20)[1];
} while (false);
$t21 = f1042($l1, $l5, $l4, $l3);
f306(($l0 + 320) & 0xFFFFFFFF, $t21);
} while (false);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f1035($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__hbM, $__hbN;
global $__hbG0;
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
$l22 = 0;
$l10 = ($__hbG0 - 96) & 0xFFFFFFFF;
$__hbG0 = $l10;
$t0 = $l10 + 60; $t1 = $l4; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l10 + 56; $t3 = $l3; if ($t2 + 1 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255);
$l11 = 0;
do {
$t4 = $l1 + 552; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = ((ord($__hbM[$t4])) !== 1);
if ($t5) { break 1; }
$t6 = f963($l1);
$l11 = $t6;
} while (false);
$l12 = 255;
do {
$t7 = f334($l1, 103);
$t8 = ($t7 === 0);
if ($t8) { break 1; }
$t9 = $l1 + 553; if ($t9 + 1 > $__hbN) __oob($t9);
$l13 = ord($__hbM[$t9]);
$t10 = $l1 + 553; $t11 = ($l13 & 248) | 1; if ($t10 + 1 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255);
f830(($l10 + 48) & 0xFFFFFFFF, $l1);
$t12 = $l10 + 52; if ($t12 + 4 > $__hbN) __oob($t12);
$l14 = unpack('V', $__hbM, $t12)[1];
$t13 = $l10 + 48; if ($t13 + 1 > $__hbN) __oob($t13);
$l12 = ord($__hbM[$t13]);
$t14 = $l1 + 553; $t15 = $l13; if ($t14 + 1 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255);
} while (false);
$t16 = $l10 + 68; $t17 = $l14; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l10 + 64; $t19 = $l12; if ($t18 + 1 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255);
do {
do {
do {
$t20 = $l1 + 296; if ($t20 + 8 > $__hbN) __oob($t20);
$l13 = ((unpack('P', $__hbM, $t20)[1]) & 0xFFFFFFFF);
$t21 = (($l13 & 255) === 134);
if ($t21) { break 1; }
$t22 = $l1 + 288; if ($t22 + 8 > $__hbN) __oob($t22);
$l22 = unpack('P', $__hbM, $t22)[1];
$t23 = f791($l1);
$t24 = $t23;
if ($t24) { break 2; }
f295(($l10 + 40) & 0xFFFFFFFF, $l13);
$t25 = $l10 + 40; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = $l10 + 44; if ($t26 + 4 > $__hbN) __oob($t26);
$t27 = f793(1069324, 1, unpack('V', $__hbM, $t25)[1], unpack('V', $__hbM, $t26)[1], ($l22 & 0xFFFFFFFF), ((__shru64($l22, 32)) & 0xFFFFFFFF));
f274(($l10 + 32) & 0xFFFFFFFF, $l1, $t27);
$t28 = $l10 + 36; if ($t28 + 4 > $__hbN) __oob($t28);
$l1 = unpack('V', $__hbM, $t28)[1];
$t29 = $l10 + 32; if ($t29 + 1 > $__hbN) __oob($t29);
$l8 = ord($__hbM[$t29]);
break 3;
} while (false);
f337($l1);
} while (false);
$t30 = f1017($l8, 0);
$l13 = $t30;
$t31 = f1017($l8, 10);
$l15 = $t31;
do {
$t32 = $l5;
if ($t32) { break 1; }
f1470(($l10 + 80) & 0xFFFFFFFF, ($l10 + 56) & 0xFFFFFFFF);
$t33 = $l10 + 80; if ($t33 + 4 > $__hbN) __oob($t33);
$l16 = unpack('V', $__hbM, $t33)[1];
$t34 = ($l16 === 0);
if ($t34) { break 1; }
$t35 = $l10 + 84; if ($t35 + 4 > $__hbN) __oob($t35);
$t36 = $l10 + 76; $t37 = unpack('V', $__hbM, $t35)[1]; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l10 + 72; $t39 = $l16; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l10 + 92; if ($t40 + 4 > $__hbN) __oob($t40);
$l16 = unpack('V', $__hbM, $t40)[1];
$t41 = $l10 + 88; if ($t41 + 4 > $__hbN) __oob($t41);
$l17 = unpack('V', $__hbM, $t41)[1];
do {
$t42 = f693(($l10 + 72) & 0xFFFFFFFF, 1068228);
$t43 = ($t42 === 0);
if ($t43) { break 1; }
$t44 = f1036($l17, $l16);
f306(($l1 + 320) & 0xFFFFFFFF, $t44);
} while (false);
$t45 = ($l15 === 0);
if ($t45) { break 1; }
$t46 = f693(($l10 + 72) & 0xFFFFFFFF, 1069316);
$t47 = ($t46 === 0);
if ($t47) { break 1; }
$t48 = $l1 + 553; if ($t48 + 1 > $__hbN) __oob($t48);
$t49 = (ord($__hbM[$t48])) & 64;
if ($t49) { break 1; }
$t50 = f1015($l17, $l16);
f306(($l1 + 320) & 0xFFFFFFFF, $t50);
} while (false);
do {
$t51 = (($l13 & ((int)((($l12 & 255) !== 255)))) === 0);
if ($t51) { break 1; }
f1470(($l10 + 80) & 0xFFFFFFFF, ($l10 + 56) & 0xFFFFFFFF);
do {
do {
$t52 = $l10 + 80; if ($t52 + 4 > $__hbN) __oob($t52);
$l16 = unpack('V', $__hbM, $t52)[1];
$t53 = ($l16 === 0);
if ($t53) { break 1; }
$t54 = $l10 + 92; if ($t54 + 4 > $__hbN) __oob($t54);
$l17 = unpack('V', $__hbM, $t54)[1];
$t55 = $l10 + 88; if ($t55 + 4 > $__hbN) __oob($t55);
$l18 = unpack('V', $__hbM, $t55)[1];
$t56 = $l10 + 84; if ($t56 + 4 > $__hbN) __oob($t56);
$l19 = unpack('V', $__hbM, $t56)[1];
break 2;
} while (false);
$t57 = $l1 + 308; if ($t57 + 4 > $__hbN) __oob($t57);
$l16 = unpack('V', $__hbM, $t57)[1];
$t58 = $l1 + 304; if ($t58 + 4 > $__hbN) __oob($t58);
$l19 = unpack('V', $__hbM, $t58)[1];
f2577(($l10 + 24) & 0xFFFFFFFF, ($l10 + 56) & 0xFFFFFFFF);
$t59 = $l10 + 24; if ($t59 + 4 > $__hbN) __oob($t59);
$l18 = unpack('V', $__hbM, $t59)[1];
$t60 = $l10 + 28; if ($t60 + 4 > $__hbN) __oob($t60);
$l17 = unpack('V', $__hbM, $t60)[1];
f757(($l10 + 16) & 0xFFFFFFFF, $l19, $l16, $l18, $l17, 1068252);
$t61 = $l10 + 20; if ($t61 + 4 > $__hbN) __oob($t61);
$l19 = unpack('V', $__hbM, $t61)[1];
$t62 = $l10 + 16; if ($t62 + 4 > $__hbN) __oob($t62);
$l16 = unpack('V', $__hbM, $t62)[1];
} while (false);
$t63 = f1037($l16, $l19, $l18, $l17);
f306(($l1 + 320) & 0xFFFFFFFF, $t63);
} while (false);
do {
$t64 = $l1 + 553; if ($t64 + 1 > $__hbN) __oob($t64);
$t65 = (((ord($__hbM[$t64])) & 64) === 0);
if ($t65) { break 1; }
$t66 = (($l12 & 255) === 255);
if ($t66) { break 1; }
$t67 = f1017($l8, 9);
$l16 = $t67;
do {
$t68 = $l11;
if ($t68) { break 1; }
$t69 = $l16;
if ($t69) { break 2; }
} while (false);
f2577(($l10 + 8) & 0xFFFFFFFF, ($l10 + 64) & 0xFFFFFFFF);
$t70 = $l10 + 8; if ($t70 + 4 > $__hbN) __oob($t70);
$t71 = $l10 + 12; if ($t71 + 4 > $__hbN) __oob($t71);
$t72 = f964(unpack('V', $__hbM, $t70)[1], unpack('V', $__hbM, $t71)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t72);
} while (false);
$t73 = $l1 + 548; if ($t73 + 4 > $__hbN) __oob($t73);
$l16 = unpack('V', $__hbM, $t73)[1];
$t74 = f1017($l8, 4);
$l17 = $t74;
$t75 = f1017($l8, 12);
$l18 = $t75;
$t76 = $l6; if ($t76 + 4 > $__hbN) __oob($t76);
$l6 = unpack('V', $__hbM, $t76)[1];
$t77 = f1017($l8, 9);
$l19 = $t77;
$t78 = f1032($l8);
$l20 = $t78;
do {
do {
do {
$t79 = $l1 + 544; if ($t79 + 4 > $__hbN) __oob($t79);
$l21 = unpack('V', $__hbM, $t79)[1];
$t80 = $l21 + 8; if ($t80 + 4 > $__hbN) __oob($t80);
$l8 = unpack('V', $__hbM, $t80)[1];
$t81 = $l8 + 16; if ($t81 + 4 > $__hbN) __oob($t81);
$l1 = unpack('V', $__hbM, $t81)[1];
$t82 = ($l1 < 60);
if ($t82) { break 1; }
$l1 = (($l1 + 4294967236) & 0xFFFFFFFF) & 4294967292;
$t83 = $l8; if ($t83 + 4 > $__hbN) __oob($t83);
$t84 = ($l1 < (unpack('V', $__hbM, $t83)[1]));
if ($t84) { break 1; }
$t85 = $l8 + 16; $t86 = $l1; if ($t85 + 4 > $__hbN) __oob($t85);
$__hbM[$t85] = chr($t86 & 255); $__hbM[$t85 + 1] = chr(($t86 >> 8) & 255); $__hbM[$t85 + 2] = chr(($t86 >> 16) & 255); $__hbM[$t85 + 3] = chr(($t86 >> 24) & 255);
break 2;
} while (false);
$t87 = f2853($l21, 4, 60);
$l1 = $t87;
$t88 = ($l1 === 0);
if ($t88) { break 2; }
} while (false);
$t89 = $l1 + 4; $t90 = $l16; if ($t89 + 4 > $__hbN) __oob($t89);
$__hbM[$t89] = chr($t90 & 255); $__hbM[$t89 + 1] = chr(($t90 >> 8) & 255); $__hbM[$t89 + 2] = chr(($t90 >> 16) & 255); $__hbM[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l1; $t92 = $l2; if ($t91 + 4 > $__hbN) __oob($t91);
$__hbM[$t91] = chr($t92 & 255); $__hbM[$t91 + 1] = chr(($t92 >> 8) & 255); $__hbM[$t91 + 2] = chr(($t92 >> 16) & 255); $__hbM[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l1 + 56; $t94 = $l20; if ($t93 + 1 > $__hbN) __oob($t93);
$__hbM[$t93] = chr($t94 & 255);
$t95 = $l1 + 55; $t96 = $l19; if ($t95 + 1 > $__hbN) __oob($t95);
$__hbM[$t95] = chr($t96 & 255);
$t97 = $l1 + 54; $t98 = $l7; if ($t97 + 1 > $__hbN) __oob($t97);
$__hbM[$t97] = chr($t98 & 255);
$t99 = $l1 + 53; $t100 = $l6; if ($t99 + 1 > $__hbN) __oob($t99);
$__hbM[$t99] = chr($t100 & 255);
$t101 = $l1 + 52; $t102 = $l18; if ($t101 + 1 > $__hbN) __oob($t101);
$__hbM[$t101] = chr($t102 & 255);
$t103 = $l1 + 51; $t104 = $l17; if ($t103 + 1 > $__hbN) __oob($t103);
$__hbM[$t103] = chr($t104 & 255);
$t105 = $l1 + 50; $t106 = $l15; if ($t105 + 1 > $__hbN) __oob($t105);
$__hbM[$t105] = chr($t106 & 255);
$t107 = $l1 + 49; $t108 = $l5; if ($t107 + 1 > $__hbN) __oob($t107);
$__hbM[$t107] = chr($t108 & 255);
$t109 = $l1 + 48; $t110 = $l13; if ($t109 + 1 > $__hbN) __oob($t109);
$__hbM[$t109] = chr($t110 & 255);
$t111 = $l1 + 44; $t112 = 4294967295; if ($t111 + 4 > $__hbN) __oob($t111);
$__hbM[$t111] = chr($t112 & 255); $__hbM[$t111 + 1] = chr(($t112 >> 8) & 255); $__hbM[$t111 + 2] = chr(($t112 >> 16) & 255); $__hbM[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l1 + 40; $t114 = $l14; if ($t113 + 4 > $__hbN) __oob($t113);
$__hbM[$t113] = chr($t114 & 255); $__hbM[$t113 + 1] = chr(($t114 >> 8) & 255); $__hbM[$t113 + 2] = chr(($t114 >> 16) & 255); $__hbM[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l1 + 36; $t116 = $l12; if ($t115 + 1 > $__hbN) __oob($t115);
$__hbM[$t115] = chr($t116 & 255);
$t117 = $l1 + 32; $t118 = $l11; if ($t117 + 4 > $__hbN) __oob($t117);
$__hbM[$t117] = chr($t118 & 255); $__hbM[$t117 + 1] = chr(($t118 >> 8) & 255); $__hbM[$t117 + 2] = chr(($t118 >> 16) & 255); $__hbM[$t117 + 3] = chr(($t118 >> 24) & 255);
$t119 = $l1 + 28; $t120 = $l4; if ($t119 + 4 > $__hbN) __oob($t119);
$__hbM[$t119] = chr($t120 & 255); $__hbM[$t119 + 1] = chr(($t120 >> 8) & 255); $__hbM[$t119 + 2] = chr(($t120 >> 16) & 255); $__hbM[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l1 + 24; $t122 = $l3; if ($t121 + 1 > $__hbN) __oob($t121);
$__hbM[$t121] = chr($t122 & 255);
$t123 = $l9; if ($t123 + 8 > $__hbN) __oob($t123);
$t124 = $l1 + 8; $t125 = unpack('P', $__hbM, $t123)[1]; if ($t124 + 8 > $__hbN) __oob($t124);
__st64($__hbM, $t124, $t125);
$t126 = $l9 + 8; if ($t126 + 8 > $__hbN) __oob($t126);
$t127 = $l1 + 16; $t128 = unpack('P', $__hbM, $t126)[1]; if ($t127 + 8 > $__hbN) __oob($t127);
__st64($__hbM, $t127, $t128);
$l8 = 2;
break 2;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t129 = $l0; $t130 = $l8; if ($t129 + 1 > $__hbN) __oob($t129);
$__hbM[$t129] = chr($t130 & 255);
$t131 = $l0 + 4; $t132 = $l1; if ($t131 + 4 > $__hbN) __oob($t131);
$__hbM[$t131] = chr($t132 & 255); $__hbM[$t131 + 1] = chr(($t132 >> 8) & 255); $__hbM[$t131 + 2] = chr(($t132 >> 16) & 255); $__hbM[$t131 + 3] = chr(($t132 >> 24) & 255);
$__hbG0 = ($l10 + 96) & 0xFFFFFFFF;
}

function f1036($l0, $l1) {
$t0 = f447(1073498, 46);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1037($l0, $l1, $l2, $l3) {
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
f743(($l4 + 12) & 0xFFFFFFFF, 1062973, ($l4 + 24) & 0xFFFFFFFF);
$t8 = f510(1081879, ($l4 + 12) & 0xFFFFFFFF);
$t9 = f2628($t8, $l2, $l3);
$l1 = $t9;
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
return $l1;
}

function f1038($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__hbM, $__hbN;
global $__hbG0;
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
$l9 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l9;
$l10 = 0;
do {
$t0 = $l1 + 552; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) !== 1);
if ($t1) { break 1; }
$t2 = f963($l1);
$l10 = $t2;
} while (false);
do {
do {
$t3 = f334($l1, 103);
$t4 = $t3;
if ($t4) { break 1; }
$l11 = 255;
break 2;
} while (false);
f316(($l9 + 8) & 0xFFFFFFFF, $l1);
$t5 = $l9 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
$l12 = unpack('V', $__hbM, $t5)[1];
$t6 = $l9 + 8; if ($t6 + 1 > $__hbN) __oob($t6);
$l11 = ord($__hbM[$t6]);
} while (false);
f807($l1);
$t7 = f1017($l7, 0);
$l13 = $t7;
do {
$t8 = $l7 + 16; if ($t8 + 2 > $__hbN) __oob($t8);
$t9 = ((((ord($__hbM[$t8]) | (ord($__hbM[$t8 + 1]) << 8))) & 44833) === 0);
if ($t9) { break 1; }
f651($l1, $l7, 16606, 1);
} while (false);
$t10 = $l1 + 548; if ($t10 + 4 > $__hbN) __oob($t10);
$l14 = unpack('V', $__hbM, $t10)[1];
$t11 = f1017($l7, 10);
$l15 = $t11;
$t12 = f1017($l7, 12);
$l16 = $t12;
$t13 = f1032($l7);
$l17 = $t13;
do {
do {
$t14 = $l1 + 544; if ($t14 + 4 > $__hbN) __oob($t14);
$l18 = unpack('V', $__hbM, $t14)[1];
$t15 = $l18 + 8; if ($t15 + 4 > $__hbN) __oob($t15);
$l7 = unpack('V', $__hbM, $t15)[1];
$t16 = $l7 + 16; if ($t16 + 4 > $__hbN) __oob($t16);
$l1 = unpack('V', $__hbM, $t16)[1];
$t17 = ($l1 < 56);
if ($t17) { break 1; }
$l1 = (($l1 + 4294967240) & 0xFFFFFFFF) & 4294967292;
$t18 = $l7; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = ($l1 < (unpack('V', $__hbM, $t18)[1]));
if ($t19) { break 1; }
$t20 = $l7 + 16; $t21 = $l1; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
break 2;
} while (false);
$t22 = f2853($l18, 4, 56);
$l1 = $t22;
$t23 = $l1;
if ($t23) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t24 = $l1 + 4; $t25 = $l14; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l1; $t27 = $l2; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1 + 53; $t29 = $l17; if ($t28 + 1 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255);
$t30 = $l1 + 52; $t31 = $l6; if ($t30 + 1 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255);
$t32 = $l1 + 51; $t33 = $l16; if ($t32 + 1 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255);
$t34 = $l1 + 50; $t35 = $l15; if ($t34 + 1 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255);
$t36 = $l1 + 49; $t37 = $l5; if ($t36 + 1 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255);
$t38 = $l1 + 48; $t39 = $l13; if ($t38 + 1 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255);
$t40 = $l1 + 44; $t41 = 4294967295; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l1 + 40; $t43 = $l12; if ($t42 + 4 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255); $__hbM[$t42 + 1] = chr(($t43 >> 8) & 255); $__hbM[$t42 + 2] = chr(($t43 >> 16) & 255); $__hbM[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l1 + 36; $t45 = $l11; if ($t44 + 1 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255);
$t46 = $l1 + 32; $t47 = $l10; if ($t46 + 4 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255); $__hbM[$t46 + 1] = chr(($t47 >> 8) & 255); $__hbM[$t46 + 2] = chr(($t47 >> 16) & 255); $__hbM[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l1 + 28; $t49 = $l4; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l1 + 24; $t51 = $l3; if ($t50 + 1 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255);
$t52 = $l8; if ($t52 + 8 > $__hbN) __oob($t52);
$t53 = $l1 + 8; $t54 = unpack('P', $__hbM, $t52)[1]; if ($t53 + 8 > $__hbN) __oob($t53);
__st64($__hbM, $t53, $t54);
$t55 = $l8 + 8; if ($t55 + 8 > $__hbN) __oob($t55);
$t56 = $l1 + 16; $t57 = unpack('P', $__hbM, $t55)[1]; if ($t56 + 8 > $__hbN) __oob($t56);
__st64($__hbM, $t56, $t57);
$t58 = $l0 + 4; $t59 = $l1; if ($t58 + 4 > $__hbN) __oob($t58);
$__hbM[$t58] = chr($t59 & 255); $__hbM[$t58 + 1] = chr(($t59 >> 8) & 255); $__hbM[$t58 + 2] = chr(($t59 >> 16) & 255); $__hbM[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l0; $t61 = 3; if ($t60 + 1 > $__hbN) __oob($t60);
$__hbM[$t60] = chr($t61 & 255);
$__hbG0 = ($l9 + 16) & 0xFFFFFFFF;
}

function f1039($l0, $l1) {
$t0 = f509(1074166, 4, 1074170, 62);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1040($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
f1011($l0, $l1);
do {
$t0 = $l1 + 32; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2 + 40; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$t3 = $l3; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l3 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = f1043(unpack('V', $__hbM, $t3)[1], unpack('V', $__hbM, $t4)[1]);
f306(($l0 + 320) & 0xFFFFFFFF, $t5);
$t6 = $l1 + 32; if ($t6 + 4 > $__hbN) __oob($t6);
$l2 = unpack('V', $__hbM, $t6)[1];
} while (false);
do {
$t7 = $l2 + 36; if ($t7 + 4 > $__hbN) __oob($t7);
$l3 = unpack('V', $__hbM, $t7)[1];
$t8 = ($l3 === 0);
if ($t8) { break 1; }
$t9 = $l3; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l3 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = f1044(unpack('V', $__hbM, $t9)[1], unpack('V', $__hbM, $t10)[1]);
f306(($l0 + 320) & 0xFFFFFFFF, $t11);
$t12 = $l1 + 32; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = unpack('V', $__hbM, $t12)[1];
} while (false);
do {
$t13 = $l2 + 52; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = ((unpack('V', $__hbM, $t13)[1]) === 0);
if ($t14) { break 1; }
$t15 = $l2 + 48; if ($t15 + 4 > $__hbN) __oob($t15);
$l2 = unpack('V', $__hbM, $t15)[1];
$t16 = ($l2 === 0);
if ($t16) { break 1; }
$t17 = $l2; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l2 + 4; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = f1045(unpack('V', $__hbM, $t17)[1], unpack('V', $__hbM, $t18)[1]);
f306(($l0 + 320) & 0xFFFFFFFF, $t19);
} while (false);
}

function f1041($l0, $l1, $l2, $l3) {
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
f743(($l4 + 12) & 0xFFFFFFFF, 1063122, ($l4 + 24) & 0xFFFFFFFF);
$t8 = f510(1081883, ($l4 + 12) & 0xFFFFFFFF);
$t9 = f2628($t8, $l2, $l3);
$l1 = $t9;
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
return $l1;
}

function f1042($l0, $l1, $l2, $l3) {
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
f743(($l4 + 12) & 0xFFFFFFFF, 1063046, ($l4 + 24) & 0xFFFFFFFF);
$t8 = f510(1082334, ($l4 + 12) & 0xFFFFFFFF);
$t9 = f2628($t8, $l2, $l3);
$l1 = $t9;
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
return $l1;
}

function f1043($l0, $l1) {
$t0 = f509(1078960, 4, 1078964, 45);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1044($l0, $l1) {
$t0 = f509(1079009, 4, 1079013, 58);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1079071, 48);
return $t2;
}

function f1045($l0, $l1) {
$t0 = f509(1076792, 4, 1076796, 59);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1046($l0, $l1) {
$t0 = f447(1077782, 48);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1077830, 32);
return $t2;
}

function f1047($l0, $l1) {
$t0 = f509(1077712, 4, 1077716, 51);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1077767, 15);
return $t2;
}

function f1048($l0, $l1) {
$t0 = f447(1074416, 48);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1049($l0, $l1, $l2, $l3) {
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
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l4 = ($__hbG0 - 192) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l1 + 296; if ($t0 + 8 > $__hbN) __oob($t0);
$l19 = unpack('P', $__hbM, $t0)[1];
$t1 = $l1 + 288; if ($t1 + 8 > $__hbN) __oob($t1);
$l20 = unpack('P', $__hbM, $t1)[1];
f1075(($l4 + 32) & 0xFFFFFFFF, $l1);
$l5 = ((__shru64($l20, 32)) & 0xFFFFFFFF);
$l6 = ($l19 & 0xFFFFFFFF);
$l7 = ($l20 & 0xFFFFFFFF);
$l8 = 0;
do {
do {
do {
do {
$t2 = $l1 + 552; if ($t2 + 1 > $__hbN) __oob($t2);
$t3 = ((ord($__hbM[$t2])) !== 1);
if ($t3) { break 1; }
$t4 = $l4 + 32; if ($t4 + 1 > $__hbN) __oob($t4);
$l9 = ord($__hbM[$t4]);
$t5 = (($l9 & 255) === 2);
if ($t5) { break 1; }
$l10 = $l7;
$l11 = $l5;
$l12 = $l6;
$t6 = (($l6 & 255) !== 72);
if ($t6) { break 2; }
do {
do {
$t7 = $l1 + 296; if ($t7 + 8 > $__hbN) __oob($t7);
$l12 = ((unpack('P', $__hbM, $t7)[1]) & 0xFFFFFFFF);
$l8 = $l12 & 255;
$t8 = ($l8 === 50);
if ($t8) { break 1; }
$t9 = $l1 + 288; if ($t9 + 8 > $__hbN) __oob($t9);
$l20 = unpack('P', $__hbM, $t9)[1];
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
$t12 = $l1 + 296; if ($t12 + 8 > $__hbN) __oob($t12);
$l12 = ((unpack('P', $__hbM, $t12)[1]) & 0xFFFFFFFF);
$t13 = (($l12 & 255) === 50);
if ($t13) { break 1; }
$t14 = $l1 + 288; if ($t14 + 8 > $__hbN) __oob($t14);
$l21 = unpack('P', $__hbM, $t14)[1];
do {
$t15 = (($l12 & 255) === 160);
if ($t15) { break 1; }
$t16 = (((($l12 + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t16) { break 1; }
$t17 = $l4 + 76; if ($t17 + 8 > $__hbN) __oob($t17);
$t18 = $l4 + 44; $t19 = unpack('P', $__hbM, $t17)[1]; if ($t18 + 8 > $__hbN) __oob($t18);
__st64($__hbM, $t18, $t19);
$t20 = $l4 + 84; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = $l4 + 52; $t22 = unpack('V', $__hbM, $t20)[1]; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l4 + 56; $t24 = 4294967295; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l4 + 68; if ($t25 + 8 > $__hbN) __oob($t25);
$t26 = $l4 + 36; $t27 = unpack('P', $__hbM, $t25)[1]; if ($t26 + 8 > $__hbN) __oob($t26);
__st64($__hbM, $t26, $t27);
$t28 = $l4 + 32; $t29 = 0; if ($t28 + 1 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255);
$l8 = 1;
break 4;
} while (false);
$t30 = $l4 + 35; if ($t30 + 1 > $__hbN) __oob($t30);
$t31 = $l4 + 118; $t32 = ord($__hbM[$t30]); if ($t31 + 1 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255);
$t33 = $l4 + 33; if ($t33 + 2 > $__hbN) __oob($t33);
$t34 = $l4 + 116; $t35 = (ord($__hbM[$t33]) | (ord($__hbM[$t33 + 1]) << 8)); if ($t34 + 2 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255);
$t36 = $l4 + 36; if ($t36 + 4 > $__hbN) __oob($t36);
$l13 = unpack('V', $__hbM, $t36)[1];
$t37 = $l4 + 40; if ($t37 + 4 > $__hbN) __oob($t37);
$l14 = unpack('V', $__hbM, $t37)[1];
$t38 = $l4 + 44; if ($t38 + 4 > $__hbN) __oob($t38);
$l15 = unpack('V', $__hbM, $t38)[1];
$t39 = $l4 + 48; if ($t39 + 4 > $__hbN) __oob($t39);
$l16 = unpack('V', $__hbM, $t39)[1];
$t40 = $l4 + 52; if ($t40 + 4 > $__hbN) __oob($t40);
$l17 = unpack('V', $__hbM, $t40)[1];
$t41 = $l4 + 56; if ($t41 + 4 > $__hbN) __oob($t41);
$l18 = unpack('V', $__hbM, $t41)[1];
$t42 = $l4 + 60; if ($t42 + 8 > $__hbN) __oob($t42);
$l20 = unpack('P', $__hbM, $t42)[1];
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
$t43 = $l1 + 296; if ($t43 + 8 > $__hbN) __oob($t43);
$l12 = ((unpack('P', $__hbM, $t43)[1]) & 0xFFFFFFFF);
$l8 = ((int)((($l12 & 255) === 160))) | ((int)((((($l12 + 4294967292) & 0xFFFFFFFF) & 255) < 88)));
$t44 = $l8;
if ($t44) { break 1; }
$t45 = $l1 + 304; if ($t45 + 4 > $__hbN) __oob($t45);
$l15 = ((unpack('V', $__hbM, $t45)[1]) + $l7) & 0xFFFFFFFF;
$l16 = ($l5 - $l7) & 0xFFFFFFFF;
$t46 = f413($l15, $l16);
$l17 = $t46;
$t47 = $l4 + 56; $t48 = 4294967295; if ($t47 + 4 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255); $__hbM[$t47 + 1] = chr(($t48 >> 8) & 255); $__hbM[$t47 + 2] = chr(($t48 >> 16) & 255); $__hbM[$t47 + 3] = chr(($t48 >> 24) & 255);
$l6 = 0;
$t49 = $l4 + 32; $t50 = 0; if ($t49 + 1 > $__hbN) __oob($t49);
$__hbM[$t49] = chr($t50 & 255);
$t51 = $l4 + 100; if ($t51 + 8 > $__hbN) __oob($t51);
$t52 = $l4 + 44; $t53 = unpack('P', $__hbM, $t51)[1]; if ($t52 + 8 > $__hbN) __oob($t52);
__st64($__hbM, $t52, $t53);
$t54 = $l4 + 108; if ($t54 + 4 > $__hbN) __oob($t54);
$t55 = $l4 + 52; $t56 = unpack('V', $__hbM, $t54)[1]; if ($t55 + 4 > $__hbN) __oob($t55);
$__hbM[$t55] = chr($t56 & 255); $__hbM[$t55 + 1] = chr(($t56 >> 8) & 255); $__hbM[$t55 + 2] = chr(($t56 >> 16) & 255); $__hbM[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l4 + 92; if ($t57 + 8 > $__hbN) __oob($t57);
$t58 = $l4 + 36; $t59 = unpack('P', $__hbM, $t57)[1]; if ($t58 + 8 > $__hbN) __oob($t58);
__st64($__hbM, $t58, $t59);
$l12 = 72;
$l13 = $l7;
$l14 = $l5;
$l10 = $l7;
$l11 = $l5;
break 2;
} while (false);
$t60 = $l1 + 288; if ($t60 + 8 > $__hbN) __oob($t60);
$l20 = unpack('P', $__hbM, $t60)[1];
$t61 = $l4 + 108; if ($t61 + 4 > $__hbN) __oob($t61);
$l17 = unpack('V', $__hbM, $t61)[1];
$t62 = $l4 + 104; if ($t62 + 4 > $__hbN) __oob($t62);
$l16 = unpack('V', $__hbM, $t62)[1];
$t63 = $l4 + 100; if ($t63 + 4 > $__hbN) __oob($t63);
$l15 = unpack('V', $__hbM, $t63)[1];
$t64 = $l4 + 96; if ($t64 + 4 > $__hbN) __oob($t64);
$l14 = unpack('V', $__hbM, $t64)[1];
$t65 = $l4 + 92; if ($t65 + 4 > $__hbN) __oob($t65);
$l13 = unpack('V', $__hbM, $t65)[1];
f1075(($l4 + 32) & 0xFFFFFFFF, $l1);
$l11 = ((__shru64($l20, 32)) & 0xFFFFFFFF);
$l10 = ($l20 & 0xFFFFFFFF);
$l6 = 1;
} while (false);
$l18 = 4294967295;
$l9 = 0;
} while (false);
$t66 = $l1 + 552; if ($t66 + 1 > $__hbN) __oob($t66);
$t67 = ord($__hbM[$t66]);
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
$t70 = $l4 + 33; if ($t70 + 2 > $__hbN) __oob($t70);
$t71 = $l4 + 116; $t72 = (ord($__hbM[$t70]) | (ord($__hbM[$t70 + 1]) << 8)); if ($t71 + 2 > $__hbN) __oob($t71);
$__hbM[$t71] = chr($t72 & 255); $__hbM[$t71 + 1] = chr(($t72 >> 8) & 255);
$t73 = $l4 + 35; if ($t73 + 1 > $__hbN) __oob($t73);
$t74 = $l4 + 118; $t75 = ord($__hbM[$t73]); if ($t74 + 1 > $__hbN) __oob($t74);
$__hbM[$t74] = chr($t75 & 255);
$t76 = $l1 + 296; if ($t76 + 4 > $__hbN) __oob($t76);
$l12 = unpack('V', $__hbM, $t76)[1];
$t77 = $l1 + 288; if ($t77 + 8 > $__hbN) __oob($t77);
$l21 = unpack('P', $__hbM, $t77)[1];
$t78 = $l4 + 32; if ($t78 + 1 > $__hbN) __oob($t78);
$l9 = ord($__hbM[$t78]);
$t79 = $l4 + 36; if ($t79 + 4 > $__hbN) __oob($t79);
$l13 = unpack('V', $__hbM, $t79)[1];
$t80 = $l4 + 40; if ($t80 + 4 > $__hbN) __oob($t80);
$l14 = unpack('V', $__hbM, $t80)[1];
$t81 = $l4 + 44; if ($t81 + 4 > $__hbN) __oob($t81);
$l15 = unpack('V', $__hbM, $t81)[1];
$t82 = $l4 + 48; if ($t82 + 4 > $__hbN) __oob($t82);
$l16 = unpack('V', $__hbM, $t82)[1];
$t83 = $l4 + 52; if ($t83 + 4 > $__hbN) __oob($t83);
$l17 = unpack('V', $__hbM, $t83)[1];
$t84 = $l4 + 56; if ($t84 + 4 > $__hbN) __oob($t84);
$l18 = unpack('V', $__hbM, $t84)[1];
$t85 = $l4 + 60; if ($t85 + 8 > $__hbN) __oob($t85);
$l20 = unpack('P', $__hbM, $t85)[1];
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
$t87 = $l1 + 552; if ($t87 + 1 > $__hbN) __oob($t87);
$t88 = (((ord($__hbM[$t87])) & 1) === 0);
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
$t96 = $l4 + 32; if ($t96 + 1 > $__hbN) __oob($t96);
$t97 = ((ord($__hbM[$t96])) !== 2);
if ($t97) { break 1; }
f2580(($l4 + 16) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
$t98 = $l4 + 16; if ($t98 + 4 > $__hbN) __oob($t98);
$t99 = $l4 + 20; if ($t99 + 4 > $__hbN) __oob($t99);
$t100 = f1088(unpack('V', $__hbM, $t98)[1], unpack('V', $__hbM, $t99)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t100);
break 2;
} while (false);
$t101 = f892($l12);
$t102 = ($t101 === 0);
if ($t102) { break 1; }
f295(($l4 + 24) & 0xFFFFFFFF, $l12);
$t103 = $l4 + 24; if ($t103 + 4 > $__hbN) __oob($t103);
$t104 = $l4 + 28; if ($t104 + 4 > $__hbN) __oob($t104);
$t105 = f893($l10, $l11, unpack('V', $__hbM, $t103)[1], unpack('V', $__hbM, $t104)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t105);
} while (false);
$t106 = $l1 + 548; if ($t106 + 4 > $__hbN) __oob($t106);
$l1 = unpack('V', $__hbM, $t106)[1];
do {
do {
$t107 = (($l9 & 255) === 255);
if ($t107) { break 1; }
$t108 = $l4 + 120; $t109 = $l9; if ($t108 + 1 > $__hbN) __oob($t108);
$__hbM[$t108] = chr($t109 & 255);
$t110 = $l4 + 116; if ($t110 + 2 > $__hbN) __oob($t110);
$t111 = $l4 + 121; $t112 = (ord($__hbM[$t110]) | (ord($__hbM[$t110 + 1]) << 8)); if ($t111 + 2 > $__hbN) __oob($t111);
$__hbM[$t111] = chr($t112 & 255); $__hbM[$t111 + 1] = chr(($t112 >> 8) & 255);
$t113 = $l4 + 118; if ($t113 + 1 > $__hbN) __oob($t113);
$t114 = $l4 + 123; $t115 = ord($__hbM[$t113]); if ($t114 + 1 > $__hbN) __oob($t114);
$__hbM[$t114] = chr($t115 & 255);
$t116 = $l4 + 148; $t117 = $l20; if ($t116 + 8 > $__hbN) __oob($t116);
__st64($__hbM, $t116, $t117);
$t118 = $l4 + 144; $t119 = $l18; if ($t118 + 4 > $__hbN) __oob($t118);
$__hbM[$t118] = chr($t119 & 255); $__hbM[$t118 + 1] = chr(($t119 >> 8) & 255); $__hbM[$t118 + 2] = chr(($t119 >> 16) & 255); $__hbM[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l4 + 140; $t121 = $l17; if ($t120 + 4 > $__hbN) __oob($t120);
$__hbM[$t120] = chr($t121 & 255); $__hbM[$t120 + 1] = chr(($t121 >> 8) & 255); $__hbM[$t120 + 2] = chr(($t121 >> 16) & 255); $__hbM[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l4 + 136; $t123 = $l16; if ($t122 + 4 > $__hbN) __oob($t122);
$__hbM[$t122] = chr($t123 & 255); $__hbM[$t122 + 1] = chr(($t123 >> 8) & 255); $__hbM[$t122 + 2] = chr(($t123 >> 16) & 255); $__hbM[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = $l4 + 132; $t125 = $l15; if ($t124 + 4 > $__hbN) __oob($t124);
$__hbM[$t124] = chr($t125 & 255); $__hbM[$t124 + 1] = chr(($t125 >> 8) & 255); $__hbM[$t124 + 2] = chr(($t125 >> 16) & 255); $__hbM[$t124 + 3] = chr(($t125 >> 24) & 255);
$t126 = $l4 + 128; $t127 = $l14; if ($t126 + 4 > $__hbN) __oob($t126);
$__hbM[$t126] = chr($t127 & 255); $__hbM[$t126 + 1] = chr(($t127 >> 8) & 255); $__hbM[$t126 + 2] = chr(($t127 >> 16) & 255); $__hbM[$t126 + 3] = chr(($t127 >> 24) & 255);
$t128 = $l4 + 124; $t129 = $l13; if ($t128 + 4 > $__hbN) __oob($t128);
$__hbM[$t128] = chr($t129 & 255); $__hbM[$t128 + 1] = chr(($t129 >> 8) & 255); $__hbM[$t128 + 2] = chr(($t129 >> 16) & 255); $__hbM[$t128 + 3] = chr(($t129 >> 24) & 255);
break 2;
} while (false);
f1089(($l4 + 120) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
} while (false);
f2580(($l4 + 8) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
$t130 = $l4 + 8; if ($t130 + 8 > $__hbN) __oob($t130);
$l20 = unpack('P', $__hbM, $t130)[1];
f2550($l4, ($l4 + 32) & 0xFFFFFFFF);
$t131 = $l4; if ($t131 + 4 > $__hbN) __oob($t131);
$l6 = unpack('V', $__hbM, $t131)[1];
$t132 = $l4 + 4; if ($t132 + 4 > $__hbN) __oob($t132);
$l12 = unpack('V', $__hbM, $t132)[1];
$t133 = f413($l6, $l12);
$l9 = $t133;
$t134 = $l0 + 4; $t135 = $l1; if ($t134 + 4 > $__hbN) __oob($t134);
$__hbM[$t134] = chr($t135 & 255); $__hbM[$t134 + 1] = chr(($t135 >> 8) & 255); $__hbM[$t134 + 2] = chr(($t135 >> 16) & 255); $__hbM[$t134 + 3] = chr(($t135 >> 24) & 255);
$t136 = $l0; $t137 = $l7; if ($t136 + 4 > $__hbN) __oob($t136);
$__hbM[$t136] = chr($t137 & 255); $__hbM[$t136 + 1] = chr(($t137 >> 8) & 255); $__hbM[$t136 + 2] = chr(($t137 >> 16) & 255); $__hbM[$t136 + 3] = chr(($t137 >> 24) & 255);
__copy($__hbM, ($l0 + 8) & 0xFFFFFFFF, ($l4 + 120) & 0xFFFFFFFF, 36);
$t138 = $l0 + 76; $t139 = $l8; if ($t138 + 1 > $__hbN) __oob($t138);
$__hbM[$t138] = chr($t139 & 255);
$t140 = $l0 + 72; $t141 = 4294967295; if ($t140 + 4 > $__hbN) __oob($t140);
$__hbM[$t140] = chr($t141 & 255); $__hbM[$t140 + 1] = chr(($t141 >> 8) & 255); $__hbM[$t140 + 2] = chr(($t141 >> 16) & 255); $__hbM[$t140 + 3] = chr(($t141 >> 24) & 255);
$t142 = $l0 + 64; $t143 = 4294967295; if ($t142 + 8 > $__hbN) __oob($t142);
__st64($__hbM, $t142, $t143);
$t144 = $l0 + 60; $t145 = $l9; if ($t144 + 4 > $__hbN) __oob($t144);
$__hbM[$t144] = chr($t145 & 255); $__hbM[$t144 + 1] = chr(($t145 >> 8) & 255); $__hbM[$t144 + 2] = chr(($t145 >> 16) & 255); $__hbM[$t144 + 3] = chr(($t145 >> 24) & 255);
$t146 = $l0 + 56; $t147 = $l12; if ($t146 + 4 > $__hbN) __oob($t146);
$__hbM[$t146] = chr($t147 & 255); $__hbM[$t146 + 1] = chr(($t147 >> 8) & 255); $__hbM[$t146 + 2] = chr(($t147 >> 16) & 255); $__hbM[$t146 + 3] = chr(($t147 >> 24) & 255);
$t148 = $l0 + 52; $t149 = $l6; if ($t148 + 4 > $__hbN) __oob($t148);
$__hbM[$t148] = chr($t149 & 255); $__hbM[$t148 + 1] = chr(($t149 >> 8) & 255); $__hbM[$t148 + 2] = chr(($t149 >> 16) & 255); $__hbM[$t148 + 3] = chr(($t149 >> 24) & 255);
$t150 = $l0 + 44; $t151 = $l20; if ($t150 + 8 > $__hbN) __oob($t150);
__st64($__hbM, $t150, $t151);
$l8 = 2;
break 2;
} while (false);
do {
do {
$t152 = (($l9 & 255) === 255);
if ($t152) { break 1; }
$t153 = $l4 + 156; $t154 = $l9; if ($t153 + 1 > $__hbN) __oob($t153);
$__hbM[$t153] = chr($t154 & 255);
$t155 = $l4 + 116; if ($t155 + 2 > $__hbN) __oob($t155);
$t156 = $l4 + 157; $t157 = (ord($__hbM[$t155]) | (ord($__hbM[$t155 + 1]) << 8)); if ($t156 + 2 > $__hbN) __oob($t156);
$__hbM[$t156] = chr($t157 & 255); $__hbM[$t156 + 1] = chr(($t157 >> 8) & 255);
$t158 = $l4 + 118; if ($t158 + 1 > $__hbN) __oob($t158);
$t159 = $l4 + 159; $t160 = ord($__hbM[$t158]); if ($t159 + 1 > $__hbN) __oob($t159);
$__hbM[$t159] = chr($t160 & 255);
$t161 = $l4 + 184; $t162 = $l20; if ($t161 + 8 > $__hbN) __oob($t161);
__st64($__hbM, $t161, $t162);
$t163 = $l4 + 180; $t164 = $l18; if ($t163 + 4 > $__hbN) __oob($t163);
$__hbM[$t163] = chr($t164 & 255); $__hbM[$t163 + 1] = chr(($t164 >> 8) & 255); $__hbM[$t163 + 2] = chr(($t164 >> 16) & 255); $__hbM[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = $l4 + 176; $t166 = $l17; if ($t165 + 4 > $__hbN) __oob($t165);
$__hbM[$t165] = chr($t166 & 255); $__hbM[$t165 + 1] = chr(($t166 >> 8) & 255); $__hbM[$t165 + 2] = chr(($t166 >> 16) & 255); $__hbM[$t165 + 3] = chr(($t166 >> 24) & 255);
$t167 = $l4 + 172; $t168 = $l16; if ($t167 + 4 > $__hbN) __oob($t167);
$__hbM[$t167] = chr($t168 & 255); $__hbM[$t167 + 1] = chr(($t168 >> 8) & 255); $__hbM[$t167 + 2] = chr(($t168 >> 16) & 255); $__hbM[$t167 + 3] = chr(($t168 >> 24) & 255);
$t169 = $l4 + 168; $t170 = $l15; if ($t169 + 4 > $__hbN) __oob($t169);
$__hbM[$t169] = chr($t170 & 255); $__hbM[$t169 + 1] = chr(($t170 >> 8) & 255); $__hbM[$t169 + 2] = chr(($t170 >> 16) & 255); $__hbM[$t169 + 3] = chr(($t170 >> 24) & 255);
$t171 = $l4 + 164; $t172 = $l14; if ($t171 + 4 > $__hbN) __oob($t171);
$__hbM[$t171] = chr($t172 & 255); $__hbM[$t171 + 1] = chr(($t172 >> 8) & 255); $__hbM[$t171 + 2] = chr(($t172 >> 16) & 255); $__hbM[$t171 + 3] = chr(($t172 >> 24) & 255);
$t173 = $l4 + 160; $t174 = $l13; if ($t173 + 4 > $__hbN) __oob($t173);
$__hbM[$t173] = chr($t174 & 255); $__hbM[$t173 + 1] = chr(($t174 >> 8) & 255); $__hbM[$t173 + 2] = chr(($t174 >> 16) & 255); $__hbM[$t173 + 3] = chr(($t174 >> 24) & 255);
break 2;
} while (false);
f1089(($l4 + 156) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
} while (false);
$t175 = $l1 + 548; if ($t175 + 4 > $__hbN) __oob($t175);
$l1 = unpack('V', $__hbM, $t175)[1];
__copy($__hbM, ($l0 + 44) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF, 36);
$t176 = $l0 + 4; $t177 = $l1; if ($t176 + 4 > $__hbN) __oob($t176);
$__hbM[$t176] = chr($t177 & 255); $__hbM[$t176 + 1] = chr(($t177 >> 8) & 255); $__hbM[$t176 + 2] = chr(($t177 >> 16) & 255); $__hbM[$t176 + 3] = chr(($t177 >> 24) & 255);
$t178 = $l0; $t179 = $l7; if ($t178 + 4 > $__hbN) __oob($t178);
$__hbM[$t178] = chr($t179 & 255); $__hbM[$t178 + 1] = chr(($t179 >> 8) & 255); $__hbM[$t178 + 2] = chr(($t179 >> 16) & 255); $__hbM[$t178 + 3] = chr(($t179 >> 24) & 255);
__copy($__hbM, ($l0 + 8) & 0xFFFFFFFF, ($l4 + 156) & 0xFFFFFFFF, 36);
$t180 = $l0 + 80; $t181 = 4294967295; if ($t180 + 4 > $__hbN) __oob($t180);
$__hbM[$t180] = chr($t181 & 255); $__hbM[$t180 + 1] = chr(($t181 >> 8) & 255); $__hbM[$t180 + 2] = chr(($t181 >> 16) & 255); $__hbM[$t180 + 3] = chr(($t181 >> 24) & 255);
} while (false);
$t182 = $l0 + 84; $t183 = $l8; if ($t182 + 1 > $__hbN) __oob($t182);
$__hbM[$t182] = chr($t183 & 255);
$__hbG0 = ($l4 + 192) & 0xFFFFFFFF;
}

function f1050($l0, $l1) {
$t0 = f447(1082513, 60);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1082573, 21);
return $t2;
}

function f1051($l0, $l1) {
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
$l2 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l2;
$l3 = 0;
do {
do {
do {
$t0 = $l1 + 296; if ($t0 + 8 > $__hbN) __oob($t0);
$l12 = unpack('P', $__hbM, $t0)[1];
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
$t4 = $l1 + 288; if ($t4 + 8 > $__hbN) __oob($t4);
$l12 = unpack('P', $__hbM, $t4)[1];
f283($l1, 109);
$t5 = $l1 + 553; if ($t5 + 1 > $__hbN) __oob($t5);
$l5 = ord($__hbM[$t5]);
$t6 = $l1 + 553; $t7 = 0; if ($t6 + 1 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255);
$l6 = ($l12 & 0xFFFFFFFF);
f317(($l2 + 40) & 0xFFFFFFFF, $l1, 132, 100, $l6, ((__shru64($l12, 32)) & 0xFFFFFFFF));
$t8 = $l1 + 553; $t9 = $l5; if ($t8 + 1 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255);
$t10 = $l2 + 48; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l2 + 32; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$t13 = $l2 + 40; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l2 + 24; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
f283($l1, 132);
$t16 = 0 + 1067696; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l2 + 48; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = 0 + 1067688; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l2 + 40; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$l7 = ($l1 + 320) & 0xFFFFFFFF;
f2604(($l2 + 16) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
$t22 = $l2 + 20; if ($t22 + 4 > $__hbN) __oob($t22);
$l5 = __mul32((unpack('V', $__hbM, $t22)[1]), 80);
$t23 = $l2 + 16; if ($t23 + 4 > $__hbN) __oob($t23);
$l4 = unpack('V', $__hbM, $t23)[1];
do {
while (true) {
$t24 = ($l5 === 0);
if ($t24) { break 2; }
$l8 = ($l4 + 8) & 0xFFFFFFFF;
f2550(($l2 + 8) & 0xFFFFFFFF, $l8);
$t25 = $l2 + 12; if ($t25 + 4 > $__hbN) __oob($t25);
$l9 = unpack('V', $__hbM, $t25)[1];
$t26 = $l2 + 8; if ($t26 + 4 > $__hbN) __oob($t26);
$l10 = unpack('V', $__hbM, $t26)[1];
f2580($l2, $l8);
$t27 = $l2; if ($t27 + 4 > $__hbN) __oob($t27);
$l8 = unpack('V', $__hbM, $t27)[1];
$t28 = $l2 + 4; if ($t28 + 4 > $__hbN) __oob($t28);
$l11 = unpack('V', $__hbM, $t28)[1];
f1052(($l2 + 68) & 0xFFFFFFFF, ($l2 + 40) & 0xFFFFFFFF, $l10, $l9, $l8, $l11);
do {
$t29 = $l2 + 68; if ($t29 + 4 > $__hbN) __oob($t29);
$t30 = ((unpack('V', $__hbM, $t29)[1]) === 0);
if ($t30) { break 1; }
$t31 = $l2 + 72; if ($t31 + 4 > $__hbN) __oob($t31);
$t32 = $l2 + 76; if ($t32 + 4 > $__hbN) __oob($t32);
$t33 = f1053($l10, $l9, unpack('V', $__hbM, $t31)[1], unpack('V', $__hbM, $t32)[1], $l8, $l11);
f306($l7, $t33);
} while (false);
$l4 = ($l4 + 80) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967216) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t34 = $l2 + 24; if ($t34 + 8 > $__hbN) __oob($t34);
$t35 = $l0 + 8; $t36 = unpack('P', $__hbM, $t34)[1]; if ($t35 + 8 > $__hbN) __oob($t35);
__st64($__hbM, $t35, $t36);
$t37 = $l2 + 32; if ($t37 + 8 > $__hbN) __oob($t37);
$t38 = $l0 + 16; $t39 = unpack('P', $__hbM, $t37)[1]; if ($t38 + 8 > $__hbN) __oob($t38);
__st64($__hbM, $t38, $t39);
$t40 = $l0 + 28; $t41 = $l3; if ($t40 + 1 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255);
$t42 = $l0 + 24; $t43 = 4294967295; if ($t42 + 4 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255); $__hbM[$t42 + 1] = chr(($t43 >> 8) & 255); $__hbM[$t42 + 2] = chr(($t43 >> 16) & 255); $__hbM[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l0; $t45 = $l6; if ($t44 + 4 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255); $__hbM[$t44 + 1] = chr(($t45 >> 8) & 255); $__hbM[$t44 + 2] = chr(($t45 >> 16) & 255); $__hbM[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l1 + 548; if ($t46 + 4 > $__hbN) __oob($t46);
$t47 = $l0 + 4; $t48 = unpack('V', $__hbM, $t46)[1]; if ($t47 + 4 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255); $__hbM[$t47 + 1] = chr(($t48 >> 8) & 255); $__hbM[$t47 + 2] = chr(($t48 >> 16) & 255); $__hbM[$t47 + 3] = chr(($t48 >> 24) & 255);
f1054(($l2 + 40) & 0xFFFFFFFF);
break 2;
} while (false);
$t49 = $l0 + 28; $t50 = 2; if ($t49 + 1 > $__hbN) __oob($t49);
$__hbM[$t49] = chr($t50 & 255);
} while (false);
$__hbG0 = ($l2 + 80) & 0xFFFFFFFF;
}

