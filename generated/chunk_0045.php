<?php
namespace AstroValidation;
function f1551($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l3 + 8; $t1 = 4294967294; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 12; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l3 + 20; $t5 = 4294967294; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l3 + 24; $t7 = $l2; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
f1591($l0, ($l3 + 8) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
}

function f1552($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
$t0 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l2 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = unpack('V', $__hbM, $t2)[1];
break 2;
} while (false);
$t3 = $l2 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
} while (false);
do {
do {
$t4 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ((unpack('V', $__hbM, $t4)[1]) === 4294967295);
if ($t5) { break 1; }
$t6 = $l1 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$l5 = unpack('V', $__hbM, $t6)[1];
break 2;
} while (false);
$t7 = $l1 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
$l5 = unpack('V', $__hbM, $t7)[1];
} while (false);
do {
do {
$t8 = ($l4 < $l5);
if ($t8) { break 1; }
f1541(($l3 + 40) & 0xFFFFFFFF, $l1);
f1541(($l3 + 32) & 0xFFFFFFFF, $l2);
$t9 = $l3 + 40; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l3 + 44; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l3 + 32; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = $l3 + 36; if ($t12 + 4 > $__hbN) __oob($t12);
f1565(unpack('V', $__hbM, $t9)[1], unpack('V', $__hbM, $t10)[1], unpack('V', $__hbM, $t11)[1], unpack('V', $__hbM, $t12)[1]);
break 2;
} while (false);
f1541(($l3 + 24) & 0xFFFFFFFF, $l1);
$t13 = $l3 + 24; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l3 + 28; if ($t14 + 4 > $__hbN) __oob($t14);
f1534(($l3 + 48) & 0xFFFFFFFF, unpack('V', $__hbM, $t13)[1], unpack('V', $__hbM, $t14)[1], $l4, 1099888);
$t15 = $l3 + 60; if ($t15 + 4 > $__hbN) __oob($t15);
$l1 = unpack('V', $__hbM, $t15)[1];
$t16 = $l3 + 56; if ($t16 + 4 > $__hbN) __oob($t16);
$l5 = unpack('V', $__hbM, $t16)[1];
f1541(($l3 + 16) & 0xFFFFFFFF, $l2);
$t17 = $l3 + 48; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l3 + 52; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l3 + 16; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = $l3 + 20; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = f1566(unpack('V', $__hbM, $t17)[1], unpack('V', $__hbM, $t18)[1], unpack('V', $__hbM, $t19)[1], unpack('V', $__hbM, $t20)[1]);
$l6 = $t21;
f1519($l2, $l5, $l1);
$t22 = (($l6 & 255) === 0);
if ($t22) { break 1; }
f1541(($l3 + 8) & 0xFFFFFFFF, $l2);
$t23 = $l3 + 8; if ($t23 + 4 > $__hbN) __oob($t23);
$t24 = $l3 + 12; if ($t24 + 4 > $__hbN) __oob($t24);
f1557($l3, $l4, unpack('V', $__hbM, $t23)[1], unpack('V', $__hbM, $t24)[1], 1099904);
$t25 = $l3; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = $l3 + 4; if ($t26 + 4 > $__hbN) __oob($t26);
f1564(unpack('V', $__hbM, $t25)[1], unpack('V', $__hbM, $t26)[1], 1099920, 1);
} while (false);
f1529($l2);
$t27 = $l2 + 8; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = $l0 + 8; $t29 = unpack('V', $__hbM, $t27)[1]; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l2; if ($t30 + 8 > $__hbN) __oob($t30);
$t31 = $l0; $t32 = unpack('P', $__hbM, $t30)[1]; if ($t31 + 8 > $__hbN) __oob($t31);
__st64($__hbM, $t31, $t32);
$__hbG0 = ($l3 + 64) & 0xFFFFFFFF;
}

function f1553($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
f1515(($l3 + 4) & 0xFFFFFFFF, $l1);
f1516(($l3 + 4) & 0xFFFFFFFF, $l2);
$t0 = $l3 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 8; $t2 = unpack('V', $__hbM, $t0)[1]; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l3 + 4; if ($t3 + 8 > $__hbN) __oob($t3);
$t4 = $l0; $t5 = unpack('P', $__hbM, $t3)[1]; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f1554($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l5;
$l6 = 0;
f1483(($l5 + 4) & 0xFFFFFFFF, 0, ((($l2 + $l4) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF);
do {
do {
$t0 = $l5 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l5 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l6 = unpack('V', $__hbM, $t2)[1];
$t3 = $l5 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l7 = unpack('V', $__hbM, $t3)[1];
break 2;
} while (false);
$l7 = 4;
$t4 = $l5 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ((unpack('V', $__hbM, $t4)[1]) !== 1);
if ($t5) { break 1; }
$l7 = ($l5 + 12) & 0xFFFFFFFF;
$l6 = 1;
} while (false);
f1570($l7, $l6, $l1, $l2, $l3, $l4);
f1529(($l5 + 4) & 0xFFFFFFFF);
$t6 = $l5 + 12; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l0 + 8; $t8 = unpack('V', $__hbM, $t6)[1]; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l5 + 4; if ($t9 + 8 > $__hbN) __oob($t9);
$t10 = $l0; $t11 = unpack('P', $__hbM, $t9)[1]; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
$__hbG0 = ($l5 + 16) & 0xFFFFFFFF;
}

function f1555($l0, $l1) {
$t0 = f1592($l0, $l1);
return ($t0 & 128) >> (7 & 31);
}

function f1556($l0, $l1, $l2) {
global $__hbM, $__hbN;
f1560($l1, $l2);
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 8; $t2 = unpack('V', $__hbM, $t0)[1]; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1; if ($t3 + 8 > $__hbN) __oob($t3);
$t4 = $l0; $t5 = unpack('P', $__hbM, $t3)[1]; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
f1473($l2);
}

function f1557($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
do {
$t0 = ($l3 < $l1);
if ($t0) { break 1; }
$t1 = $l0 + 4; $t2 = ($l3 - $l1) & 0xFFFFFFFF; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = ($l2 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
return;
} while (false);
f2958($l1, $l3, $l3, $l4);
throw new \RuntimeException('wasm trap: unreachable');
}

function f1558($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
do {
do {
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = (int)(((unpack('V', $__hbM, $t1)[1]) === 4294967294));
$l6 = ($l5) ? $l4 : $l1;
$t2 = $l6; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) === 4294967295);
if ($t3) { break 1; }
$t4 = $l6 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = unpack('V', $__hbM, $t4)[1];
if ($t5) { break 2; }
break 3;
} while (false);
$t6 = (($l5) ? (($l4 + 4) & 0xFFFFFFFF) : (($l1 + 4) & 0xFFFFFFFF)); if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = ((unpack('V', $__hbM, $t6)[1]) !== 1);
if ($t7) { break 2; }
} while (false);
do {
$t8 = !__ltu64($l2, 137438953472);
if ($t8) { break 1; }
$t9 = $l1 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l3 + 8; $t11 = unpack('V', $__hbM, $t9)[1]; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l1; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l3; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
f1493($l0, $l3, ((__shru64($l2, 5)) & 0xFFFFFFFF), (($l2 & 0xFFFFFFFF)) & 31);
break 3;
} while (false);
f2989(1094084, 17, 1094208);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1494($l0, $l1);
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f1559($l0, $l1) {
$t0 = f1592($l0, $l1);
return (int)((__s32((__s8_32($t0 & 255))) > __s32(4294967295)));
}

function f1560($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1541(($l2 + 8) & 0xFFFFFFFF, $l0);
f1541($l2, $l1);
$t0 = $l2 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l2 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
f1564(unpack('V', $__hbM, $t0)[1], unpack('V', $__hbM, $t1)[1], unpack('V', $__hbM, $t2)[1], unpack('V', $__hbM, $t3)[1]);
f1529($l0);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1561($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$t0 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
do {
do {
do {
$t1 = (($l1 & 255) === 1);
if ($t1) { break 1; }
do {
$t2 = ($l3 === 4294967295);
if ($t2) { break 1; }
$t3 = $l2 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ((unpack('V', $__hbM, $t3)[1]) === 0);
if ($t4) { break 3; }
break 4;
} while (false);
$t5 = $l2 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = ((unpack('V', $__hbM, $t5)[1]) === 0);
if ($t6) { break 2; }
break 3;
} while (false);
$t7 = (($l2 + ((($l3 === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t8 = 0; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
f1519($l2, 4, 0);
f1529($l2);
} while (false);
$l1 = 1;
} while (false);
$t9 = $l0 + 12; $t10 = $l1; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
$t11 = $l2 + 8; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = $l0 + 8; $t13 = unpack('V', $__hbM, $t11)[1]; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l2; if ($t14 + 8 > $__hbN) __oob($t14);
$t15 = $l0; $t16 = unpack('P', $__hbM, $t14)[1]; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
}

function f1562($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l2 + 8; $t2 = unpack('V', $__hbM, $t0)[1]; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1; if ($t3 + 8 > $__hbN) __oob($t3);
$t4 = $l2; $t5 = unpack('P', $__hbM, $t3)[1]; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
f1529($l2);
$t6 = $l2 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l0 + 8; $t8 = unpack('V', $__hbM, $t6)[1]; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2; if ($t9 + 8 > $__hbN) __oob($t9);
$t10 = $l0; $t11 = unpack('P', $__hbM, $t9)[1]; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1563($l0, $l1, $l2, $l3) {
do {
$t0 = ($l1 === $l3);
if ($t0) { break 1; }
$s0 = (((int)(($l1 > $l3))) - ((int)(($l1 < $l3)))) & 0xFFFFFFFF;
return $s0;
} while (false);
$l1 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t1 = f1508($l0, ($l0 + $l1) & 0xFFFFFFFF, $l2, ($l2 + $l1) & 0xFFFFFFFF);
return $t1;
}

function f1564($l0, $l1, $l2, $l3) {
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
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
$l5 = (($l1 < $l3)) ? $l1 : $l3;
f1534(($l4 + 8) & 0xFFFFFFFF, $l0, $l1, $l5, 1094464);
$t0 = $l4 + 20; if ($t0 + 4 > $__hbN) __oob($t0);
$l6 = unpack('V', $__hbM, $t0)[1];
$t1 = $l4 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l7 = unpack('V', $__hbM, $t1)[1];
$t2 = $l4 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l1 = unpack('V', $__hbM, $t2)[1];
$t3 = $l4 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$l8 = unpack('V', $__hbM, $t3)[1];
f1534(($l4 + 8) & 0xFFFFFFFF, $l2, $l3, $l5, 1094480);
$t4 = $l4 + 20; if ($t4 + 4 > $__hbN) __oob($t4);
$l9 = unpack('V', $__hbM, $t4)[1];
$t5 = $l4 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$l0 = unpack('V', $__hbM, $t5)[1];
$t6 = $l4 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l4 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
f1506(($l4 + 8) & 0xFFFFFFFF, $l1, ($l1 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, unpack('V', $__hbM, $t6)[1], unpack('V', $__hbM, $t7)[1]);
$l2 = 0;
$t8 = $l4 + 28; if ($t8 + 4 > $__hbN) __oob($t8);
$l3 = unpack('V', $__hbM, $t8)[1];
$t9 = $l4 + 24; if ($t9 + 4 > $__hbN) __oob($t9);
$l5 = unpack('V', $__hbM, $t9)[1];
$l1 = ($l3 - $l5) & 0xFFFFFFFF;
$l1 = (($l1 > $l3)) ? 0 : $l1;
$l3 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$t10 = $l4 + 16; if ($t10 + 4 > $__hbN) __oob($t10);
$l10 = unpack('V', $__hbM, $t10)[1];
$t11 = $l4 + 8; if ($t11 + 4 > $__hbN) __oob($t11);
$l11 = unpack('V', $__hbM, $t11)[1];
do {
while (true) {
$t12 = ($l1 === 0);
if ($t12) { break 2; }
$l5 = ($l11 + $l3) & 0xFFFFFFFF;
$t13 = $l5; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l5;
$l5 = unpack('V', $__hbM, $t13)[1];
$t15 = (($l10 + $l3) & 0xFFFFFFFF); if ($t15 + 4 > $__hbN) __oob($t15);
$l8 = unpack('V', $__hbM, $t15)[1];
$l12 = ($l5 - $l8) & 0xFFFFFFFF;
$l2 = $l2 & 255;
$t16 = $t14; $t17 = ($l12 - $l2) & 0xFFFFFFFF; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$l2 = ((int)(($l5 < $l8))) | ((int)(($l12 < $l2)));
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
$t18 = (($l2 & 255) === 0);
if ($t18) { break 1; }
$l3 = ($l6 << (2 & 31)) & 0xFFFFFFFF;
while (true) {
$t19 = ($l3 === 0);
if ($t19) { break 3; }
$t20 = $l7; if ($t20 + 4 > $__hbN) __oob($t20);
$l1 = unpack('V', $__hbM, $t20)[1];
$t21 = $l7; $t22 = ($l1 + 4294967295) & 0xFFFFFFFF; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$l3 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$t23 = ($l1 === 0);
if ($t23) { continue 1; }
break;
}
} while (false);
$l3 = ($l9 << (2 & 31)) & 0xFFFFFFFF;
while (true) {
$t24 = ($l3 === 0);
if ($t24) { break 3; }
$l3 = ($l3 + 4294967292) & 0xFFFFFFFF;
$t25 = $l0; if ($t25 + 4 > $__hbN) __oob($t25);
$l1 = unpack('V', $__hbM, $t25)[1];
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$t26 = ($l1 === 0);
if ($t26) { continue 1; }
break;
}
} while (false);
f2957(1094496, 105, 1094548);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
}

function f1565($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
$l5 = (($l1 < $l3)) ? $l1 : $l3;
f1534($l4, $l0, $l1, $l5, 1094564);
$t0 = $l4 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = unpack('V', $__hbM, $t0)[1];
$t1 = $l4 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l6 = unpack('V', $__hbM, $t1)[1];
$t2 = $l4; if ($t2 + 4 > $__hbN) __oob($t2);
$l7 = unpack('V', $__hbM, $t2)[1];
f1534($l4, $l2, $l3, $l5, 1094580);
$t3 = $l4 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$l2 = unpack('V', $__hbM, $t3)[1];
$t4 = $l4 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$l1 = unpack('V', $__hbM, $t4)[1];
$t5 = $l4; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l4 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = f1566($l7, $l6, unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1]);
$l3 = $t7;
do {
$t8 = $l0;
if ($t8) { break 1; }
do {
do {
$t9 = $l3 & 255;
if ($t9) { break 1; }
$l3 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
while (true) {
$t10 = ($l3 === 0);
if ($t10) { break 3; }
$l3 = ($l3 + 4294967292) & 0xFFFFFFFF;
$t11 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$l0 = unpack('V', $__hbM, $t11)[1];
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$t12 = ($l0 === 0);
if ($t12) { continue 1; }
break;
}
} while (false);
f2957(1094496, 105, 1094648);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l4 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2953(1094596, 33, 1094632);
throw new \RuntimeException('wasm trap: unreachable');
}

function f1566($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
f1567(($l4 + 8) & 0xFFFFFFFF, $l0, ($l0 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l2, ($l2 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
$l3 = 0;
$t0 = $l4 + 28; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l4 + 24; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = unpack('V', $__hbM, $t1)[1];
$l0 = ($l2 - $l1) & 0xFFFFFFFF;
$l0 = (($l0 > $l2)) ? 0 : $l0;
$l2 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t2 = $l4 + 16; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
$t3 = $l4 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l6 = unpack('V', $__hbM, $t3)[1];
do {
while (true) {
$t4 = ($l0 === 0);
if ($t4) { break 2; }
$l1 = ($l5 + $l2) & 0xFFFFFFFF;
$t5 = (($l6 + $l2) & 0xFFFFFFFF); if ($t5 + 4 > $__hbN) __oob($t5);
$l7 = unpack('V', $__hbM, $t5)[1];
$t6 = $l1; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l1;
$l1 = unpack('V', $__hbM, $t6)[1];
$l8 = ($l7 - $l1) & 0xFFFFFFFF;
$l3 = $l3 & 255;
$t8 = $t7; $t9 = ($l8 - $l3) & 0xFFFFFFFF; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$l3 = ((int)(($l7 < $l1))) | ((int)(($l8 < $l3)));
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$l2 = ($l2 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
return $l3;
}

function f1567($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l5 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l5;
$t0 = $l5 + 12; $t1 = $l4; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 8; $t3 = $l3; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = f2935(($l5 + 8) & 0xFFFFFFFF);
$l6 = $t4;
$t5 = $l0 + 16; $t6 = 0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 12; $t8 = $l4; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 8; $t10 = $l3; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 4; $t12 = $l2; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$l4 = (($l2 - $l1) & 0xFFFFFFFF) >> (2 & 31);
$t15 = $l0 + 20; $t16 = (($l4 < $l6)) ? $l4 : $l6; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$__hbG0 = ($l5 + 16) & 0xFFFFFFFF;
}

function f1568($l0, $l1, $l2) {
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
f1517(($l3 + 4) & 0xFFFFFFFF, $l1, $l2);
f1529(($l3 + 4) & 0xFFFFFFFF);
f1569($l0, ($l3 + 4) & 0xFFFFFFFF);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f1569($l0, $l1) {
global $__hbM, $__hbN;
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
$t6 = $l0 + 12; $t7 = 2; if ($t6 + 1 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255);
$t8 = $l1; if ($t8 + 8 > $__hbN) __oob($t8);
$t9 = $l0; $t10 = unpack('P', $__hbM, $t8)[1]; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$t11 = $l1 + 8; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = $l0 + 8; $t13 = unpack('V', $__hbM, $t11)[1]; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
return;
} while (false);
$t14 = 0 + 1094456; if ($t14 + 8 > $__hbN) __oob($t14);
$t15 = $l0 + 8; $t16 = unpack('P', $__hbM, $t14)[1]; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
$t17 = 0 + 1094448; if ($t17 + 8 > $__hbN) __oob($t17);
$t18 = $l0; $t19 = unpack('P', $__hbM, $t17)[1]; if ($t18 + 8 > $__hbN) __oob($t18);
__st64($__hbM, $t18, $t19);
f1473($l1);
}

function f1570($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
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
$l6 = ($__hbG0 - 496) & 0xFFFFFFFF;
$__hbG0 = $l6;
do {
do {
do {
do {
while (true) {
do {
do {
do {
do {
$t0 = $l3;
if ($t0) { break 1; }
$l7 = 0;
break 2;
} while (false);
$t1 = $l2; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ((unpack('V', $__hbM, $t1)[1]) === 0);
if ($t2) { break 2; }
$l7 = $l3;
} while (false);
$l8 = $l2;
break 2;
} while (false);
$l9 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
$l10 = 0;
$l11 = 0;
while (true) {
$t3 = ($l9 === $l10);
if ($t3) { break 7; }
do {
$t4 = (($l2 + $l10) & 0xFFFFFFFF); if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = unpack('V', $__hbM, $t4)[1];
if ($t5) { break 1; }
$l10 = ($l10 + 4) & 0xFFFFFFFF;
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
f1557(($l6 + 128) & 0xFFFFFFFF, $l11, $l2, $l3, 1094664);
$t6 = $l6 + 132; if ($t6 + 4 > $__hbN) __oob($t6);
$l7 = unpack('V', $__hbM, $t6)[1];
$t7 = $l6 + 128; if ($t7 + 4 > $__hbN) __oob($t7);
$l8 = unpack('V', $__hbM, $t7)[1];
f1557(($l6 + 120) & 0xFFFFFFFF, $l11, $l0, $l1, 1094680);
$t8 = $l6 + 124; if ($t8 + 4 > $__hbN) __oob($t8);
$l1 = unpack('V', $__hbM, $t8)[1];
$t9 = $l6 + 120; if ($t9 + 4 > $__hbN) __oob($t9);
$l0 = unpack('V', $__hbM, $t9)[1];
} while (false);
do {
do {
do {
do {
$t10 = $l5;
if ($t10) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t11 = $l4; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ((unpack('V', $__hbM, $t11)[1]) === 0);
if ($t12) { break 2; }
$l3 = $l5;
} while (false);
$l2 = $l4;
break 2;
} while (false);
$l2 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$l10 = 0;
$l11 = 0;
while (true) {
$t13 = ($l2 === $l10);
if ($t13) { break 7; }
do {
$t14 = (($l4 + $l10) & 0xFFFFFFFF); if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = unpack('V', $__hbM, $t14)[1];
if ($t15) { break 1; }
$l10 = ($l10 + 4) & 0xFFFFFFFF;
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
f1557(($l6 + 112) & 0xFFFFFFFF, $l11, $l4, $l5, 1094696);
$t16 = $l6 + 116; if ($t16 + 4 > $__hbN) __oob($t16);
$l3 = unpack('V', $__hbM, $t16)[1];
$t17 = $l6 + 112; if ($t17 + 4 > $__hbN) __oob($t17);
$l2 = unpack('V', $__hbM, $t17)[1];
f1557(($l6 + 104) & 0xFFFFFFFF, $l11, $l0, $l1, 1094712);
$t18 = $l6 + 108; if ($t18 + 4 > $__hbN) __oob($t18);
$l1 = unpack('V', $__hbM, $t18)[1];
$t19 = $l6 + 104; if ($t19 + 4 > $__hbN) __oob($t19);
$l0 = unpack('V', $__hbM, $t19)[1];
} while (false);
do {
do {
$t20 = ($l7 >= $l3);
if ($t20) { break 1; }
$l9 = $l3;
$l12 = $l2;
$l3 = $l7;
$l2 = $l8;
break 2;
} while (false);
$l9 = $l7;
$l12 = $l8;
} while (false);
do {
do {
do {
$t21 = ($l3 < 33);
if ($t21) { break 1; }
$t22 = ((($l3 << (1 & 31)) & 0xFFFFFFFF) <= $l9);
if ($t22) { break 2; }
$t23 = ($l3 < 257);
if ($t23) { break 7; }
$l4 = ((__divu($l9, 3)) + 1) & 0xFFFFFFFF;
$l10 = (($l3 < $l4)) ? $l3 : $l4;
f1568(($l6 + 136) & 0xFFFFFFFF, $l2, $l10);
$l11 = ($l3 - $l10) & 0xFFFFFFFF;
$l5 = (($l11 < $l4)) ? $l11 : $l4;
$l11 = ($l5 + $l10) & 0xFFFFFFFF;
$t24 = ($l11 > $l3);
if ($t24) { break 3; }
f1568(($l6 + 152) & 0xFFFFFFFF, ($l2 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l5);
f1557(($l6 + 88) & 0xFFFFFFFF, $l11, $l2, $l3, 1094744);
$t25 = $l6 + 88; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = $l6 + 92; if ($t26 + 4 > $__hbN) __oob($t26);
f1568(($l6 + 168) & 0xFFFFFFFF, unpack('V', $__hbM, $t25)[1], unpack('V', $__hbM, $t26)[1]);
$t27 = ($l9 === 0);
if ($t27) { break 5; }
f1568(($l6 + 184) & 0xFFFFFFFF, $l12, $l4);
$l10 = ($l9 - $l4) & 0xFFFFFFFF;
$l2 = (($l10 < $l4)) ? $l10 : $l4;
$l10 = ($l2 + $l4) & 0xFFFFFFFF;
$t28 = ($l10 > $l9);
if ($t28) { break 6; }
f1568(($l6 + 200) & 0xFFFFFFFF, ($l12 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l2);
f1557(($l6 + 80) & 0xFFFFFFFF, $l10, $l12, $l9, 1094792);
$t29 = $l6 + 80; if ($t29 + 4 > $__hbN) __oob($t29);
$t30 = $l6 + 84; if ($t30 + 4 > $__hbN) __oob($t30);
f1568(($l6 + 216) & 0xFFFFFFFF, unpack('V', $__hbM, $t29)[1], unpack('V', $__hbM, $t30)[1]);
f1571(($l6 + 232) & 0xFFFFFFFF, ($l6 + 136) & 0xFFFFFFFF, ($l6 + 168) & 0xFFFFFFFF);
f1571(($l6 + 248) & 0xFFFFFFFF, ($l6 + 184) & 0xFFFFFFFF, ($l6 + 216) & 0xFFFFFFFF);
f1572(($l6 + 264) & 0xFFFFFFFF, ($l6 + 232) & 0xFFFFFFFF, ($l6 + 152) & 0xFFFFFFFF);
f1572(($l6 + 280) & 0xFFFFFFFF, ($l6 + 248) & 0xFFFFFFFF, ($l6 + 200) & 0xFFFFFFFF);
f1573(($l6 + 296) & 0xFFFFFFFF, ($l6 + 136) & 0xFFFFFFFF, ($l6 + 184) & 0xFFFFFFFF);
f1573(($l6 + 312) & 0xFFFFFFFF, ($l6 + 168) & 0xFFFFFFFF, ($l6 + 216) & 0xFFFFFFFF);
$t31 = $l6 + 240; if ($t31 + 8 > $__hbN) __oob($t31);
$t32 = $l6 + 464; $t33 = unpack('P', $__hbM, $t31)[1]; if ($t32 + 8 > $__hbN) __oob($t32);
__st64($__hbM, $t32, $t33);
$t34 = $l6 + 232; if ($t34 + 8 > $__hbN) __oob($t34);
$t35 = $l6 + 456; $t36 = unpack('P', $__hbM, $t34)[1]; if ($t35 + 8 > $__hbN) __oob($t35);
__st64($__hbM, $t35, $t36);
$t37 = $l6 + 160; if ($t37 + 8 > $__hbN) __oob($t37);
$t38 = $l6 + 480; $t39 = unpack('P', $__hbM, $t37)[1]; if ($t38 + 8 > $__hbN) __oob($t38);
__st64($__hbM, $t38, $t39);
$t40 = $l6 + 152; if ($t40 + 8 > $__hbN) __oob($t40);
$t41 = $l6 + 472; $t42 = unpack('P', $__hbM, $t40)[1]; if ($t41 + 8 > $__hbN) __oob($t41);
__st64($__hbM, $t41, $t42);
f1574(($l6 + 408) & 0xFFFFFFFF, ($l6 + 456) & 0xFFFFFFFF, ($l6 + 472) & 0xFFFFFFFF);
$t43 = $l6 + 256; if ($t43 + 8 > $__hbN) __oob($t43);
$t44 = $l6 + 464; $t45 = unpack('P', $__hbM, $t43)[1]; if ($t44 + 8 > $__hbN) __oob($t44);
__st64($__hbM, $t44, $t45);
$t46 = $l6 + 248; if ($t46 + 8 > $__hbN) __oob($t46);
$t47 = $l6 + 456; $t48 = unpack('P', $__hbM, $t46)[1]; if ($t47 + 8 > $__hbN) __oob($t47);
__st64($__hbM, $t47, $t48);
$t49 = $l6 + 208; if ($t49 + 8 > $__hbN) __oob($t49);
$t50 = $l6 + 480; $t51 = unpack('P', $__hbM, $t49)[1]; if ($t50 + 8 > $__hbN) __oob($t50);
__st64($__hbM, $t50, $t51);
$t52 = $l6 + 200; if ($t52 + 8 > $__hbN) __oob($t52);
$t53 = $l6 + 472; $t54 = unpack('P', $__hbM, $t52)[1]; if ($t53 + 8 > $__hbN) __oob($t53);
__st64($__hbM, $t53, $t54);
f1574(($l6 + 424) & 0xFFFFFFFF, ($l6 + 456) & 0xFFFFFFFF, ($l6 + 472) & 0xFFFFFFFF);
f1575(($l6 + 328) & 0xFFFFFFFF, ($l6 + 408) & 0xFFFFFFFF, ($l6 + 424) & 0xFFFFFFFF);
f1573(($l6 + 344) & 0xFFFFFFFF, ($l6 + 264) & 0xFFFFFFFF, ($l6 + 280) & 0xFFFFFFFF);
$t55 = $l6 + 272; if ($t55 + 8 > $__hbN) __oob($t55);
$t56 = $l6 + 464; $t57 = unpack('P', $__hbM, $t55)[1]; if ($t56 + 8 > $__hbN) __oob($t56);
__st64($__hbM, $t56, $t57);
$t58 = $l6 + 264; if ($t58 + 8 > $__hbN) __oob($t58);
$t59 = $l6 + 456; $t60 = unpack('P', $__hbM, $t58)[1]; if ($t59 + 8 > $__hbN) __oob($t59);
__st64($__hbM, $t59, $t60);
$t61 = $l6 + 176; if ($t61 + 8 > $__hbN) __oob($t61);
$t62 = $l6 + 480; $t63 = unpack('P', $__hbM, $t61)[1]; if ($t62 + 8 > $__hbN) __oob($t62);
__st64($__hbM, $t62, $t63);
$t64 = $l6 + 168; if ($t64 + 8 > $__hbN) __oob($t64);
$t65 = $l6 + 472; $t66 = unpack('P', $__hbM, $t64)[1]; if ($t65 + 8 > $__hbN) __oob($t65);
__st64($__hbM, $t65, $t66);
f1574(($l6 + 424) & 0xFFFFFFFF, ($l6 + 456) & 0xFFFFFFFF, ($l6 + 472) & 0xFFFFFFFF);
f1576(($l6 + 456) & 0xFFFFFFFF, ($l6 + 424) & 0xFFFFFFFF);
$t67 = $l6 + 144; if ($t67 + 8 > $__hbN) __oob($t67);
$t68 = $l6 + 480; $t69 = unpack('P', $__hbM, $t67)[1]; if ($t68 + 8 > $__hbN) __oob($t68);
__st64($__hbM, $t68, $t69);
$t70 = $l6 + 136; if ($t70 + 8 > $__hbN) __oob($t70);
$t71 = $l6 + 472; $t72 = unpack('P', $__hbM, $t70)[1]; if ($t71 + 8 > $__hbN) __oob($t71);
__st64($__hbM, $t71, $t72);
f1577(($l6 + 408) & 0xFFFFFFFF, ($l6 + 456) & 0xFFFFFFFF, ($l6 + 472) & 0xFFFFFFFF);
$t73 = $l6 + 288; if ($t73 + 8 > $__hbN) __oob($t73);
$t74 = $l6 + 464; $t75 = unpack('P', $__hbM, $t73)[1]; if ($t74 + 8 > $__hbN) __oob($t74);
__st64($__hbM, $t74, $t75);
$t76 = $l6 + 280; if ($t76 + 8 > $__hbN) __oob($t76);
$t77 = $l6 + 456; $t78 = unpack('P', $__hbM, $t76)[1]; if ($t77 + 8 > $__hbN) __oob($t77);
__st64($__hbM, $t77, $t78);
$t79 = $l6 + 224; if ($t79 + 8 > $__hbN) __oob($t79);
$t80 = $l6 + 480; $t81 = unpack('P', $__hbM, $t79)[1]; if ($t80 + 8 > $__hbN) __oob($t80);
__st64($__hbM, $t80, $t81);
$t82 = $l6 + 216; if ($t82 + 8 > $__hbN) __oob($t82);
$t83 = $l6 + 472; $t84 = unpack('P', $__hbM, $t82)[1]; if ($t83 + 8 > $__hbN) __oob($t83);
__st64($__hbM, $t83, $t84);
f1574(($l6 + 424) & 0xFFFFFFFF, ($l6 + 456) & 0xFFFFFFFF, ($l6 + 472) & 0xFFFFFFFF);
f1576(($l6 + 456) & 0xFFFFFFFF, ($l6 + 424) & 0xFFFFFFFF);
$t85 = $l6 + 192; if ($t85 + 8 > $__hbN) __oob($t85);
$t86 = $l6 + 480; $t87 = unpack('P', $__hbM, $t85)[1]; if ($t86 + 8 > $__hbN) __oob($t86);
__st64($__hbM, $t86, $t87);
$t88 = $l6 + 184; if ($t88 + 8 > $__hbN) __oob($t88);
$t89 = $l6 + 472; $t90 = unpack('P', $__hbM, $t88)[1]; if ($t89 + 8 > $__hbN) __oob($t89);
__st64($__hbM, $t89, $t90);
f1577(($l6 + 424) & 0xFFFFFFFF, ($l6 + 456) & 0xFFFFFFFF, ($l6 + 472) & 0xFFFFFFFF);
f1575(($l6 + 360) & 0xFFFFFFFF, ($l6 + 408) & 0xFFFFFFFF, ($l6 + 424) & 0xFFFFFFFF);
f1578(($l6 + 440) & 0xFFFFFFFF, ($l6 + 360) & 0xFFFFFFFF, ($l6 + 328) & 0xFFFFFFFF);
$t91 = $l6 + 452; if ($t91 + 1 > $__hbN) __oob($t91);
$l10 = ord($__hbM[$t91]);
f1512(($l6 + 472) & 0xFFFFFFFF, ($l6 + 440) & 0xFFFFFFFF, 3);
f1561(($l6 + 376) & 0xFFFFFFFF, $l10, ($l6 + 472) & 0xFFFFFFFF);
$t92 = $l6 + 336; if ($t92 + 8 > $__hbN) __oob($t92);
$t93 = $l6 + 480; $t94 = unpack('P', $__hbM, $t92)[1]; if ($t93 + 8 > $__hbN) __oob($t93);
__st64($__hbM, $t93, $t94);
$t95 = $l6 + 328; if ($t95 + 8 > $__hbN) __oob($t95);
$t96 = $l6 + 472; $t97 = unpack('P', $__hbM, $t95)[1]; if ($t96 + 8 > $__hbN) __oob($t96);
__st64($__hbM, $t96, $t97);
f1578(($l6 + 456) & 0xFFFFFFFF, ($l6 + 472) & 0xFFFFFFFF, ($l6 + 344) & 0xFFFFFFFF);
f1579(($l6 + 392) & 0xFFFFFFFF, ($l6 + 456) & 0xFFFFFFFF);
$t98 = $l6 + 352; if ($t98 + 8 > $__hbN) __oob($t98);
$t99 = $l6 + 480; $t100 = unpack('P', $__hbM, $t98)[1]; if ($t99 + 8 > $__hbN) __oob($t99);
__st64($__hbM, $t99, $t100);
$t101 = $l6 + 344; if ($t101 + 8 > $__hbN) __oob($t101);
$t102 = $l6 + 472; $t103 = unpack('P', $__hbM, $t101)[1]; if ($t102 + 8 > $__hbN) __oob($t102);
__st64($__hbM, $t102, $t103);
f1578(($l6 + 408) & 0xFFFFFFFF, ($l6 + 472) & 0xFFFFFFFF, ($l6 + 296) & 0xFFFFFFFF);
$t104 = $l6 + 384; if ($t104 + 8 > $__hbN) __oob($t104);
$t105 = $l6 + 480; $t106 = unpack('P', $__hbM, $t104)[1]; if ($t105 + 8 > $__hbN) __oob($t105);
__st64($__hbM, $t105, $t106);
$t107 = $l6 + 376; if ($t107 + 8 > $__hbN) __oob($t107);
$t108 = $l6 + 472; $t109 = unpack('P', $__hbM, $t107)[1]; if ($t108 + 8 > $__hbN) __oob($t108);
__st64($__hbM, $t108, $t109);
f1580(($l6 + 456) & 0xFFFFFFFF, ($l6 + 408) & 0xFFFFFFFF, ($l6 + 472) & 0xFFFFFFFF);
f1579(($l6 + 424) & 0xFFFFFFFF, ($l6 + 456) & 0xFFFFFFFF);
$t110 = $l6 + 324; if ($t110 + 1 > $__hbN) __oob($t110);
$l10 = ord($__hbM[$t110]);
f1510(($l6 + 456) & 0xFFFFFFFF, ($l6 + 312) & 0xFFFFFFFF);
f1561(($l6 + 472) & 0xFFFFFFFF, $l10, ($l6 + 456) & 0xFFFFFFFF);
f1574(($l6 + 376) & 0xFFFFFFFF, ($l6 + 424) & 0xFFFFFFFF, ($l6 + 472) & 0xFFFFFFFF);
f1572(($l6 + 424) & 0xFFFFFFFF, ($l6 + 392) & 0xFFFFFFFF, ($l6 + 312) & 0xFFFFFFFF);
$t111 = $l6 + 408; if ($t111 + 8 > $__hbN) __oob($t111);
$l18 = unpack('P', $__hbM, $t111)[1];
$t112 = 0 + 1094448; if ($t112 + 8 > $__hbN) __oob($t112);
$l19 = unpack('P', $__hbM, $t112)[1];
$t113 = $l6 + 408; $t114 = $l19; if ($t113 + 8 > $__hbN) __oob($t113);
__st64($__hbM, $t113, $t114);
$t115 = $l6 + 416; if ($t115 + 8 > $__hbN) __oob($t115);
$l20 = unpack('P', $__hbM, $t115)[1];
$t116 = 0 + 1094456; if ($t116 + 8 > $__hbN) __oob($t116);
$l21 = unpack('P', $__hbM, $t116)[1];
$t117 = $l6 + 416; $t118 = $l21; if ($t117 + 8 > $__hbN) __oob($t117);
__st64($__hbM, $t117, $t118);
$t119 = $l6 + 464; $t120 = $l20; if ($t119 + 8 > $__hbN) __oob($t119);
__st64($__hbM, $t119, $t120);
$t121 = $l6 + 456; $t122 = $l18; if ($t121 + 8 > $__hbN) __oob($t121);
__st64($__hbM, $t121, $t122);
f1581(($l6 + 472) & 0xFFFFFFFF, ($l6 + 456) & 0xFFFFFFFF, ($l6 + 424) & 0xFFFFFFFF);
f1473(($l6 + 408) & 0xFFFFFFFF);
$t123 = $l6 + 480; if ($t123 + 8 > $__hbN) __oob($t123);
$t124 = $l6 + 416; $t125 = unpack('P', $__hbM, $t123)[1]; if ($t124 + 8 > $__hbN) __oob($t124);
__st64($__hbM, $t124, $t125);
$t126 = $l6 + 472; if ($t126 + 8 > $__hbN) __oob($t126);
$t127 = $l6 + 408; $t128 = unpack('P', $__hbM, $t126)[1]; if ($t127 + 8 > $__hbN) __oob($t127);
__st64($__hbM, $t127, $t128);
f1473(($l6 + 424) & 0xFFFFFFFF);
$t129 = $l6 + 392; if ($t129 + 8 > $__hbN) __oob($t129);
$l18 = unpack('P', $__hbM, $t129)[1];
$t130 = $l6 + 392; $t131 = $l19; if ($t130 + 8 > $__hbN) __oob($t130);
__st64($__hbM, $t130, $t131);
$t132 = $l6 + 400; if ($t132 + 8 > $__hbN) __oob($t132);
$l19 = unpack('P', $__hbM, $t132)[1];
$t133 = $l6 + 400; $t134 = $l21; if ($t133 + 8 > $__hbN) __oob($t133);
__st64($__hbM, $t133, $t134);
$t135 = $l6 + 464; $t136 = $l19; if ($t135 + 8 > $__hbN) __oob($t135);
__st64($__hbM, $t135, $t136);
$t137 = $l6 + 456; $t138 = $l18; if ($t137 + 8 > $__hbN) __oob($t137);
__st64($__hbM, $t137, $t138);
f1578(($l6 + 472) & 0xFFFFFFFF, ($l6 + 456) & 0xFFFFFFFF, ($l6 + 376) & 0xFFFFFFFF);
f1473(($l6 + 392) & 0xFFFFFFFF);
$t139 = $l6 + 480; if ($t139 + 8 > $__hbN) __oob($t139);
$t140 = $l6 + 400; $t141 = unpack('P', $__hbM, $t139)[1]; if ($t140 + 8 > $__hbN) __oob($t140);
__st64($__hbM, $t140, $t141);
$t142 = $l6 + 472; if ($t142 + 8 > $__hbN) __oob($t142);
$t143 = $l6 + 392; $t144 = unpack('P', $__hbM, $t142)[1]; if ($t143 + 8 > $__hbN) __oob($t143);
__st64($__hbM, $t143, $t144);
$t145 = $l6 + 488; $t146 = ($l6 + 312) & 0xFFFFFFFF; if ($t145 + 4 > $__hbN) __oob($t145);
$__hbM[$t145] = chr($t146 & 255); $__hbM[$t145 + 1] = chr(($t146 >> 8) & 255); $__hbM[$t145 + 2] = chr(($t146 >> 16) & 255); $__hbM[$t145 + 3] = chr(($t146 >> 24) & 255);
$t147 = $l6 + 484; $t148 = ($l6 + 376) & 0xFFFFFFFF; if ($t147 + 4 > $__hbN) __oob($t147);
$__hbM[$t147] = chr($t148 & 255); $__hbM[$t147 + 1] = chr(($t148 >> 8) & 255); $__hbM[$t147 + 2] = chr(($t148 >> 16) & 255); $__hbM[$t147 + 3] = chr(($t148 >> 24) & 255);
$t149 = $l6 + 480; $t150 = ($l6 + 408) & 0xFFFFFFFF; if ($t149 + 4 > $__hbN) __oob($t149);
$__hbM[$t149] = chr($t150 & 255); $__hbM[$t149 + 1] = chr(($t150 >> 8) & 255); $__hbM[$t149 + 2] = chr(($t150 >> 16) & 255); $__hbM[$t149 + 3] = chr(($t150 >> 24) & 255);
$t151 = $l6 + 476; $t152 = ($l6 + 392) & 0xFFFFFFFF; if ($t151 + 4 > $__hbN) __oob($t151);
$__hbM[$t151] = chr($t152 & 255); $__hbM[$t151 + 1] = chr(($t152 >> 8) & 255); $__hbM[$t151 + 2] = chr(($t152 >> 16) & 255); $__hbM[$t151 + 3] = chr(($t152 >> 24) & 255);
$t153 = $l6 + 472; $t154 = ($l6 + 296) & 0xFFFFFFFF; if ($t153 + 4 > $__hbN) __oob($t153);
$__hbM[$t153] = chr($t154 & 255); $__hbM[$t153 + 1] = chr(($t154 >> 8) & 255); $__hbM[$t153 + 2] = chr(($t154 >> 16) & 255); $__hbM[$t153 + 3] = chr(($t154 >> 24) & 255);
$l10 = 16;
while (true) {
do {
do {
do {
do {
$t155 = ($l10 === 4294967292);
if ($t155) { break 1; }
$l2 = $l10 >> (2 & 31);
$l11 = ((($l6 + 472) & 0xFFFFFFFF) + $l10) & 0xFFFFFFFF;
$t156 = $l11; if ($t156 + 4 > $__hbN) __oob($t156);
$t157 = (unpack('V', $__hbM, $t156)[1]) + 12; if ($t157 + 1 > $__hbN) __oob($t157);
$t158 = ord($__hbM[$t157]);
if ($t158 === 0) { break 2; } elseif ($t158 === 1) { break 4; } elseif ($t158 === 2) { break 3; } else { break 2; }
} while (false);
f1473(($l6 + 408) & 0xFFFFFFFF);
f1473(($l6 + 392) & 0xFFFFFFFF);
f1473(($l6 + 376) & 0xFFFFFFFF);
f1473(($l6 + 312) & 0xFFFFFFFF);
f1473(($l6 + 296) & 0xFFFFFFFF);
break 12;
} while (false);
f1557(($l6 + 56) & 0xFFFFFFFF, __mul32($l2, $l4), $l0, $l1, 1094808);
$t159 = $l11; if ($t159 + 4 > $__hbN) __oob($t159);
f1541(($l6 + 48) & 0xFFFFFFFF, unpack('V', $__hbM, $t159)[1]);
$t160 = $l6 + 56; if ($t160 + 4 > $__hbN) __oob($t160);
$t161 = $l6 + 60; if ($t161 + 4 > $__hbN) __oob($t161);
$t162 = $l6 + 48; if ($t162 + 4 > $__hbN) __oob($t162);
$t163 = $l6 + 52; if ($t163 + 4 > $__hbN) __oob($t163);
f1564(unpack('V', $__hbM, $t160)[1], unpack('V', $__hbM, $t161)[1], unpack('V', $__hbM, $t162)[1], unpack('V', $__hbM, $t163)[1]);
break 2;
} while (false);
f1557(($l6 + 72) & 0xFFFFFFFF, __mul32($l2, $l4), $l0, $l1, 1094824);
$t164 = $l11; if ($t164 + 4 > $__hbN) __oob($t164);
f1541(($l6 + 64) & 0xFFFFFFFF, unpack('V', $__hbM, $t164)[1]);
$t165 = $l6 + 72; if ($t165 + 4 > $__hbN) __oob($t165);
$t166 = $l6 + 76; if ($t166 + 4 > $__hbN) __oob($t166);
$t167 = $l6 + 64; if ($t167 + 4 > $__hbN) __oob($t167);
$t168 = $l6 + 68; if ($t168 + 4 > $__hbN) __oob($t168);
$t169 = f1582(unpack('V', $__hbM, $t165)[1], unpack('V', $__hbM, $t166)[1], unpack('V', $__hbM, $t167)[1], unpack('V', $__hbM, $t168)[1]);
} while (false);
$l10 = ($l10 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = ($l2 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = 0;
while (true) {
$t170 = ($l2 === $l13);
if ($t170) { break 8; }
f1557($l6, $l5, $l0, $l1, 1094984);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t171 = $l2; if ($t171 + 4 > $__hbN) __oob($t171);
$l11 = unpack('V', $__hbM, $t171)[1];
$t172 = $l6 + 4; if ($t172 + 4 > $__hbN) __oob($t172);
$l10 = unpack('V', $__hbM, $t172)[1];
$t173 = $l6; if ($t173 + 4 > $__hbN) __oob($t173);
$l3 = unpack('V', $__hbM, $t173)[1];
$l7 = ($l2 + 4) & 0xFFFFFFFF;
$l2 = $l7;
$t174 = ($l11 === 0);
if ($t174) { continue 1; }
f1534(($l6 + 472) & 0xFFFFFFFF, $l3, $l10, $l9, 1095032);
$t175 = $l6 + 484; if ($t175 + 4 > $__hbN) __oob($t175);
$l8 = unpack('V', $__hbM, $t175)[1];
$t176 = $l6 + 480; if ($t176 + 4 > $__hbN) __oob($t176);
$l14 = unpack('V', $__hbM, $t176)[1];
$t177 = $l6 + 472; if ($t177 + 4 > $__hbN) __oob($t177);
$l10 = unpack('V', $__hbM, $t177)[1];
$t178 = $l6 + 476; if ($t178 + 4 > $__hbN) __oob($t178);
f1506(($l6 + 472) & 0xFFFFFFFF, $l10, ($l10 + (((unpack('V', $__hbM, $t178)[1]) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l12, $l9);
$t179 = $l6 + 492; if ($t179 + 4 > $__hbN) __oob($t179);
$l10 = unpack('V', $__hbM, $t179)[1];
$t180 = $l6 + 488; if ($t180 + 4 > $__hbN) __oob($t180);
$l3 = unpack('V', $__hbM, $t180)[1];
$l2 = ($l10 - $l3) & 0xFFFFFFFF;
$l2 = (($l2 > $l10)) ? 0 : $l2;
$l10 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
$t181 = $l6 + 480; if ($t181 + 4 > $__hbN) __oob($t181);
$l3 = unpack('V', $__hbM, $t181)[1];
$t182 = $l6 + 472; if ($t182 + 4 > $__hbN) __oob($t182);
$l4 = unpack('V', $__hbM, $t182)[1];
$l19 = $l11;
$l18 = 0;
do {
while (true) {
$t183 = ($l2 === 0);
if ($t183) { break 2; }
$l11 = ($l4 + $l10) & 0xFFFFFFFF;
$t184 = $l11; if ($t184 + 4 > $__hbN) __oob($t184);
$t185 = (($l3 + $l10) & 0xFFFFFFFF); if ($t185 + 4 > $__hbN) __oob($t185);
$l18 = __add64((__add64($l18, (unpack('V', $__hbM, $t184)[1]))), (__mul64((unpack('V', $__hbM, $t185)[1]), $l19)));
$t186 = $l11; $t187 = $l18; if ($t186 + 4 > $__hbN) __oob($t186);
$__hbM[$t186] = chr($t187 & 255); $__hbM[$t186 + 1] = chr(($t187 >> 8) & 255); $__hbM[$t186 + 2] = chr(($t187 >> 16) & 255); $__hbM[$t186 + 3] = chr(($t187 >> 24) & 255);
$l18 = __shru64($l18, 32);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l10 = ($l10 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t188 = $l6 + 472; $t189 = $l18; if ($t188 + 4 > $__hbN) __oob($t188);
$__hbM[$t188] = chr($t189 & 255); $__hbM[$t188 + 1] = chr(($t189 >> 8) & 255); $__hbM[$t188 + 2] = chr(($t189 >> 16) & 255); $__hbM[$t188 + 3] = chr(($t189 >> 24) & 255);
$t190 = f1582($l14, $l8, ($l6 + 472) & 0xFFFFFFFF, 1);
$l10 = $t190;
$t191 = $l6 + 456; $t192 = $l10; if ($t191 + 4 > $__hbN) __oob($t191);
$__hbM[$t191] = chr($t192 & 255); $__hbM[$t191 + 1] = chr(($t192 >> 8) & 255); $__hbM[$t191 + 2] = chr(($t192 >> 16) & 255); $__hbM[$t191 + 3] = chr(($t192 >> 24) & 255);
do {
$t193 = $l10;
if ($t193) { break 1; }
$l2 = $l7;
continue 2;
} while (false);
break;
}
f1489(0, ($l6 + 456) & 0xFFFFFFFF, 1095048, 1095052, 75, 1095092);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = $l9 >> (1 & 31);
f1534(($l6 + 472) & 0xFFFFFFFF, $l12, $l9, $l10, 1094952);
$t194 = $l6 + 484; if ($t194 + 4 > $__hbN) __oob($t194);
$l5 = unpack('V', $__hbM, $t194)[1];
$t195 = $l6 + 480; if ($t195 + 4 > $__hbN) __oob($t195);
$l4 = unpack('V', $__hbM, $t195)[1];
$t196 = $l6 + 472; if ($t196 + 4 > $__hbN) __oob($t196);
$t197 = $l6 + 476; if ($t197 + 4 > $__hbN) __oob($t197);
f1570($l0, $l1, $l2, $l3, unpack('V', $__hbM, $t196)[1], unpack('V', $__hbM, $t197)[1]);
f1557(($l6 + 96) & 0xFFFFFFFF, $l10, $l0, $l1, 1094968);
$t198 = $l6 + 100; if ($t198 + 4 > $__hbN) __oob($t198);
$l1 = unpack('V', $__hbM, $t198)[1];
$t199 = $l6 + 96; if ($t199 + 4 > $__hbN) __oob($t199);
$l0 = unpack('V', $__hbM, $t199)[1];
continue 2;
} while (false);
break;
}
f2958($l10, $l11, $l3, 1094728);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2958(0, $l4, 0, 1094760);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2958($l4, $l10, $l9, 1094776);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = $l3 >> (1 & 31);
f1534(($l6 + 472) & 0xFFFFFFFF, $l2, $l3, $l10, 1094840);
$t200 = $l6 + 480; if ($t200 + 4 > $__hbN) __oob($t200);
$l4 = unpack('V', $__hbM, $t200)[1];
$t201 = $l6 + 476; if ($t201 + 4 > $__hbN) __oob($t201);
$l5 = unpack('V', $__hbM, $t201)[1];
$t202 = $l6 + 472; if ($t202 + 4 > $__hbN) __oob($t202);
$l7 = unpack('V', $__hbM, $t202)[1];
$t203 = $l6 + 484; if ($t203 + 4 > $__hbN) __oob($t203);
$l2 = unpack('V', $__hbM, $t203)[1];
f1534(($l6 + 472) & 0xFFFFFFFF, $l12, $l9, $l10, 1094856);
$t204 = $l6 + 480; if ($t204 + 4 > $__hbN) __oob($t204);
$l9 = unpack('V', $__hbM, $t204)[1];
$t205 = $l6 + 476; if ($t205 + 4 > $__hbN) __oob($t205);
$l12 = unpack('V', $__hbM, $t205)[1];
$t206 = $l6 + 472; if ($t206 + 4 > $__hbN) __oob($t206);
$l8 = unpack('V', $__hbM, $t206)[1];
$l11 = 0;
$t207 = $l6 + 484; if ($t207 + 4 > $__hbN) __oob($t207);
$l14 = unpack('V', $__hbM, $t207)[1];
$l13 = ((($l2 + $l14) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
f1483(($l6 + 408) & 0xFFFFFFFF, 0, $l13);
do {
do {
$t208 = $l6 + 408; if ($t208 + 4 > $__hbN) __oob($t208);
$t209 = ((unpack('V', $__hbM, $t208)[1]) === 4294967295);
if ($t209) { break 1; }
$t210 = $l6 + 416; if ($t210 + 4 > $__hbN) __oob($t210);
$l11 = unpack('V', $__hbM, $t210)[1];
$t211 = $l6 + 412; if ($t211 + 4 > $__hbN) __oob($t211);
$l15 = unpack('V', $__hbM, $t211)[1];
break 2;
} while (false);
$l15 = 4;
$t212 = $l6 + 412; if ($t212 + 4 > $__hbN) __oob($t212);
$t213 = ((unpack('V', $__hbM, $t212)[1]) !== 1);
if ($t213) { break 1; }
$l15 = ($l6 + 416) & 0xFFFFFFFF;
$l11 = 1;
} while (false);
f1570($l15, $l11, $l4, $l2, $l9, $l14);
f1529(($l6 + 408) & 0xFFFFFFFF);
f1557(($l6 + 40) & 0xFFFFFFFF, $l10, $l0, $l1, 1094872);
$t214 = $l6 + 44; if ($t214 + 4 > $__hbN) __oob($t214);
$l15 = unpack('V', $__hbM, $t214)[1];
$t215 = $l6 + 40; if ($t215 + 4 > $__hbN) __oob($t215);
$l16 = unpack('V', $__hbM, $t215)[1];
do {
do {
$t216 = $l6 + 408; if ($t216 + 4 > $__hbN) __oob($t216);
$t217 = ((unpack('V', $__hbM, $t216)[1]) === 4294967295);
if ($t217) { break 1; }
$t218 = $l6 + 416; if ($t218 + 4 > $__hbN) __oob($t218);
$l11 = unpack('V', $__hbM, $t218)[1];
$t219 = $l6 + 412; if ($t219 + 4 > $__hbN) __oob($t219);
$l17 = unpack('V', $__hbM, $t219)[1];
break 2;
} while (false);
$l11 = 1;
do {
$t220 = $l6 + 412; if ($t220 + 4 > $__hbN) __oob($t220);
$t221 = ((unpack('V', $__hbM, $t220)[1]) === 1);
if ($t221) { break 1; }
$l17 = 4;
$l11 = 0;
break 2;
} while (false);
$l17 = ($l6 + 416) & 0xFFFFFFFF;
} while (false);
$t222 = f1582($l16, $l15, $l17, $l11);
f1557(($l6 + 32) & 0xFFFFFFFF, $l3 & 510, $l0, $l1, 1094888);
$t223 = $l6 + 36; if ($t223 + 4 > $__hbN) __oob($t223);
$l3 = unpack('V', $__hbM, $t223)[1];
$t224 = $l6 + 32; if ($t224 + 4 > $__hbN) __oob($t224);
$l15 = unpack('V', $__hbM, $t224)[1];
do {
do {
$t225 = $l6 + 408; if ($t225 + 4 > $__hbN) __oob($t225);
$t226 = ((unpack('V', $__hbM, $t225)[1]) === 4294967295);
if ($t226) { break 1; }
$t227 = $l6 + 416; if ($t227 + 4 > $__hbN) __oob($t227);
$l11 = unpack('V', $__hbM, $t227)[1];
$t228 = $l6 + 412; if ($t228 + 4 > $__hbN) __oob($t228);
$l16 = unpack('V', $__hbM, $t228)[1];
break 2;
} while (false);
$l11 = 1;
do {
$t229 = $l6 + 412; if ($t229 + 4 > $__hbN) __oob($t229);
$t230 = ((unpack('V', $__hbM, $t229)[1]) === 1);
if ($t230) { break 1; }
$l16 = 4;
$l11 = 0;
break 2;
} while (false);
$l16 = ($l6 + 416) & 0xFFFFFFFF;
} while (false);
$t231 = f1582($l15, $l3, $l16, $l11);
$t232 = $l6 + 408; if ($t232 + 4 > $__hbN) __oob($t232);
$t233 = (((($l6 + 408) & 0xFFFFFFFF) + ((((unpack('V', $__hbM, $t232)[1]) === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t234 = 0; if ($t233 + 4 > $__hbN) __oob($t233);
$__hbM[$t233] = chr($t234 & 255); $__hbM[$t233 + 1] = chr(($t234 >> 8) & 255); $__hbM[$t233 + 2] = chr(($t234 >> 16) & 255); $__hbM[$t233 + 3] = chr(($t234 >> 24) & 255);
f1524(($l6 + 408) & 0xFFFFFFFF, $l13);
$l11 = ((($l6 + 408) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t235 = $l6 + 412; if ($t235 + 4 > $__hbN) __oob($t235);
$l3 = unpack('V', $__hbM, $t235)[1];
$t236 = $l6 + 408; if ($t236 + 4 > $__hbN) __oob($t236);
$l15 = (int)(((unpack('V', $__hbM, $t236)[1]) === 4294967295));
$t237 = $l6 + 416; if ($t237 + 4 > $__hbN) __oob($t237);
f1570(($l15) ? (($l3 & 1) ? $l11 : 4) : $l3, ($l15) ? $l3 : (unpack('V', $__hbM, $t237)[1]), $l7, $l5, $l8, $l12);
f1529(($l6 + 408) & 0xFFFFFFFF);
$t238 = $l6 + 412; if ($t238 + 4 > $__hbN) __oob($t238);
$l3 = unpack('V', $__hbM, $t238)[1];
$t239 = $l6 + 408; if ($t239 + 4 > $__hbN) __oob($t239);
$l15 = (int)(((unpack('V', $__hbM, $t239)[1]) === 4294967295));
$t240 = $l6 + 416; if ($t240 + 4 > $__hbN) __oob($t240);
$t241 = f1582($l0, $l1, ($l15) ? (($l3 & 1) ? $l11 : 4) : $l3, ($l15) ? $l3 : (unpack('V', $__hbM, $t240)[1]));
f1557(($l6 + 24) & 0xFFFFFFFF, $l10, $l0, $l1, 1094904);
$t242 = $l6 + 24; if ($t242 + 4 > $__hbN) __oob($t242);
$t243 = $l6 + 28; if ($t243 + 4 > $__hbN) __oob($t243);
$t244 = $l6 + 412; if ($t244 + 4 > $__hbN) __oob($t244);
$l3 = unpack('V', $__hbM, $t244)[1];
$t245 = $l6 + 408; if ($t245 + 4 > $__hbN) __oob($t245);
$l15 = (int)(((unpack('V', $__hbM, $t245)[1]) === 4294967295));
$t246 = $l6 + 416; if ($t246 + 4 > $__hbN) __oob($t246);
$t247 = f1582(unpack('V', $__hbM, $t242)[1], unpack('V', $__hbM, $t243)[1], ($l15) ? (($l3 & 1) ? $l11 : 4) : $l3, ($l15) ? $l3 : (unpack('V', $__hbM, $t246)[1]));
f1583(($l6 + 472) & 0xFFFFFFFF, $l4, $l2, $l7, $l5);
$t248 = $l6 + 472; if ($t248 + 1 > $__hbN) __oob($t248);
$l2 = ord($__hbM[$t248]);
$t249 = $l6 + 484; if ($t249 + 4 > $__hbN) __oob($t249);
$t250 = $l6 + 432; $t251 = unpack('V', $__hbM, $t249)[1]; if ($t250 + 4 > $__hbN) __oob($t250);
$__hbM[$t250] = chr($t251 & 255); $__hbM[$t250 + 1] = chr(($t251 >> 8) & 255); $__hbM[$t250 + 2] = chr(($t251 >> 16) & 255); $__hbM[$t250 + 3] = chr(($t251 >> 24) & 255);
$t252 = $l6 + 476; if ($t252 + 8 > $__hbN) __oob($t252);
$t253 = $l6 + 424; $t254 = unpack('P', $__hbM, $t252)[1]; if ($t253 + 8 > $__hbN) __oob($t253);
__st64($__hbM, $t253, $t254);
f1583(($l6 + 472) & 0xFFFFFFFF, $l9, $l14, $l8, $l12);
$t255 = $l6 + 472; if ($t255 + 1 > $__hbN) __oob($t255);
$l3 = ord($__hbM[$t255]);
$t256 = $l6 + 484; if ($t256 + 4 > $__hbN) __oob($t256);
$t257 = $l6 + 464; $t258 = unpack('V', $__hbM, $t256)[1]; if ($t257 + 4 > $__hbN) __oob($t257);
$__hbM[$t257] = chr($t258 & 255); $__hbM[$t257 + 1] = chr(($t258 >> 8) & 255); $__hbM[$t257 + 2] = chr(($t258 >> 16) & 255); $__hbM[$t257 + 3] = chr(($t258 >> 24) & 255);
$t259 = $l6 + 476; if ($t259 + 8 > $__hbN) __oob($t259);
$t260 = $l6 + 456; $t261 = unpack('P', $__hbM, $t259)[1]; if ($t260 + 8 > $__hbN) __oob($t260);
__st64($__hbM, $t260, $t261);
do {
do {
do {
$t262 = f1584($l2, $l3);
$t263 = $t262 & 255;
if ($t263 === 0) { break 1; } elseif ($t263 === 1) { break 3; } elseif ($t263 === 2) { break 2; } else { break 1; }
} while (false);
f1557(($l6 + 8) & 0xFFFFFFFF, $l10, $l0, $l1, 1094920);
do {
do {
$t264 = $l6 + 424; if ($t264 + 4 > $__hbN) __oob($t264);
$t265 = ((unpack('V', $__hbM, $t264)[1]) === 4294967295);
if ($t265) { break 1; }
$t266 = $l6 + 432; if ($t266 + 4 > $__hbN) __oob($t266);
$l10 = unpack('V', $__hbM, $t266)[1];
$t267 = $l6 + 428; if ($t267 + 4 > $__hbN) __oob($t267);
$l11 = unpack('V', $__hbM, $t267)[1];
break 2;
} while (false);
$l10 = 1;
do {
$t268 = $l6 + 428; if ($t268 + 4 > $__hbN) __oob($t268);
$t269 = ((unpack('V', $__hbM, $t268)[1]) === 1);
if ($t269) { break 1; }
$l11 = 4;
$l10 = 0;
break 2;
} while (false);
$l11 = ($l6 + 432) & 0xFFFFFFFF;
} while (false);
$t270 = $l6 + 12; if ($t270 + 4 > $__hbN) __oob($t270);
$l3 = unpack('V', $__hbM, $t270)[1];
$t271 = $l6 + 8; if ($t271 + 4 > $__hbN) __oob($t271);
$l4 = unpack('V', $__hbM, $t271)[1];
do {
do {
$t272 = $l6 + 456; if ($t272 + 4 > $__hbN) __oob($t272);
$t273 = ((unpack('V', $__hbM, $t272)[1]) === 4294967295);
if ($t273) { break 1; }
$t274 = $l6 + 464; if ($t274 + 4 > $__hbN) __oob($t274);
$l2 = unpack('V', $__hbM, $t274)[1];
$t275 = $l6 + 460; if ($t275 + 4 > $__hbN) __oob($t275);
$l9 = unpack('V', $__hbM, $t275)[1];
break 2;
} while (false);
$l2 = 1;
do {
$t276 = $l6 + 460; if ($t276 + 4 > $__hbN) __oob($t276);
$t277 = ((unpack('V', $__hbM, $t276)[1]) === 1);
if ($t277) { break 1; }
$l9 = 4;
$l2 = 0;
break 2;
} while (false);
$l9 = ($l6 + 464) & 0xFFFFFFFF;
} while (false);
f1570($l4, $l3, $l11, $l10, $l9, $l2);
break 2;
} while (false);
$t278 = $l6 + 408; if ($t278 + 4 > $__hbN) __oob($t278);
$t279 = (((($l6 + 408) & 0xFFFFFFFF) + ((((unpack('V', $__hbM, $t278)[1]) === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t280 = 0; if ($t279 + 4 > $__hbN) __oob($t279);
$__hbM[$t279] = chr($t280 & 255); $__hbM[$t279 + 1] = chr(($t280 >> 8) & 255); $__hbM[$t279 + 2] = chr(($t280 >> 16) & 255); $__hbM[$t279 + 3] = chr(($t280 >> 24) & 255);
f1524(($l6 + 408) & 0xFFFFFFFF, $l13);
$t281 = $l6 + 412; if ($t281 + 4 > $__hbN) __oob($t281);
$l2 = unpack('V', $__hbM, $t281)[1];
$l9 = ($l2 & 1) ? $l11 : 4;
$t282 = $l6 + 408; if ($t282 + 4 > $__hbN) __oob($t282);
$l3 = (int)(((unpack('V', $__hbM, $t282)[1]) === 4294967295));
$t283 = $l6 + 416; if ($t283 + 4 > $__hbN) __oob($t283);
$l5 = unpack('V', $__hbM, $t283)[1];
do {
do {
$t284 = $l6 + 424; if ($t284 + 4 > $__hbN) __oob($t284);
$t285 = ((unpack('V', $__hbM, $t284)[1]) === 4294967295);
if ($t285) { break 1; }
$t286 = $l6 + 432; if ($t286 + 4 > $__hbN) __oob($t286);
$l4 = unpack('V', $__hbM, $t286)[1];
$t287 = $l6 + 428; if ($t287 + 4 > $__hbN) __oob($t287);
$l7 = unpack('V', $__hbM, $t287)[1];
break 2;
} while (false);
$l4 = 1;
do {
$t288 = $l6 + 428; if ($t288 + 4 > $__hbN) __oob($t288);
$t289 = ((unpack('V', $__hbM, $t288)[1]) === 1);
if ($t289) { break 1; }
$l7 = 4;
$l4 = 0;
break 2;
} while (false);
$l7 = ($l6 + 432) & 0xFFFFFFFF;
} while (false);
$l9 = ($l3) ? $l9 : $l2;
$l3 = ($l3) ? $l2 : $l5;
do {
do {
$t290 = $l6 + 456; if ($t290 + 4 > $__hbN) __oob($t290);
$t291 = ((unpack('V', $__hbM, $t290)[1]) === 4294967295);
if ($t291) { break 1; }
$t292 = $l6 + 464; if ($t292 + 4 > $__hbN) __oob($t292);
$l2 = unpack('V', $__hbM, $t292)[1];
$t293 = $l6 + 460; if ($t293 + 4 > $__hbN) __oob($t293);
$l5 = unpack('V', $__hbM, $t293)[1];
break 2;
} while (false);
$l2 = 1;
do {
$t294 = $l6 + 460; if ($t294 + 4 > $__hbN) __oob($t294);
$t295 = ((unpack('V', $__hbM, $t294)[1]) === 1);
if ($t295) { break 1; }
$l5 = 4;
$l2 = 0;
break 2;
} while (false);
$l5 = ($l6 + 464) & 0xFFFFFFFF;
} while (false);
f1570($l9, $l3, $l7, $l4, $l5, $l2);
f1529(($l6 + 408) & 0xFFFFFFFF);
f1557(($l6 + 16) & 0xFFFFFFFF, $l10, $l0, $l1, 1094936);
$t296 = $l6 + 16; if ($t296 + 4 > $__hbN) __oob($t296);
$t297 = $l6 + 20; if ($t297 + 4 > $__hbN) __oob($t297);
$t298 = $l6 + 412; if ($t298 + 4 > $__hbN) __oob($t298);
$l10 = unpack('V', $__hbM, $t298)[1];
$t299 = $l6 + 408; if ($t299 + 4 > $__hbN) __oob($t299);
$l2 = (int)(((unpack('V', $__hbM, $t299)[1]) === 4294967295));
$t300 = $l6 + 416; if ($t300 + 4 > $__hbN) __oob($t300);
f1564(unpack('V', $__hbM, $t296)[1], unpack('V', $__hbM, $t297)[1], ($l2) ? (($l10 & 1) ? $l11 : 4) : $l10, ($l2) ? $l10 : (unpack('V', $__hbM, $t300)[1]));
} while (false);
f1473(($l6 + 456) & 0xFFFFFFFF);
f1473(($l6 + 424) & 0xFFFFFFFF);
f1473(($l6 + 408) & 0xFFFFFFFF);
} while (false);
$__hbG0 = ($l6 + 496) & 0xFFFFFFFF;
}

function f1571($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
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
$t2 = $l1 + 12; if ($t2 + 1 > $__hbN) __oob($t2);
$l5 = ord($__hbM[$t2]);
$t3 = $l5;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 5; } elseif ($t3 === 2) { break 2; } else { break 1; }
} while (false);
$t4 = ($l4 === 0);
if ($t4) { break 2; }
break 3;
} while (false);
$t5 = ($l4 === 0);
if ($t5) { break 2; }
} while (false);
f1605(($l3 + 4) & 0xFFFFFFFF, $l1, $l2);
f1561($l0, $l5, ($l3 + 4) & 0xFFFFFFFF);
break 3;
} while (false);
do {
do {
do {
$t6 = f1592($l1, $l2);
$t7 = $t6 & 255;
if ($t7 === 0) { break 2; } elseif ($t7 === 1) { break 3; } else { break 1; }
} while (false);
f1606(($l3 + 4) & 0xFFFFFFFF, $l2, $l1);
f1561($l0, $l4, ($l3 + 4) & 0xFFFFFFFF);
break 4;
} while (false);
$t8 = 0 + 1094456; if ($t8 + 8 > $__hbN) __oob($t8);
$t9 = $l0 + 8; $t10 = unpack('P', $__hbM, $t8)[1]; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$t11 = 0 + 1094448; if ($t11 + 8 > $__hbN) __oob($t11);
$t12 = $l0; $t13 = unpack('P', $__hbM, $t11)[1]; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
break 3;
} while (false);
f1606(($l3 + 4) & 0xFFFFFFFF, $l1, $l2);
f1561($l0, $l5, ($l3 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
f1604($l0, $l2);
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f1572($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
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
$t2 = $l1 + 12; if ($t2 + 1 > $__hbN) __oob($t2);
$l5 = ord($__hbM[$t2]);
$t3 = $l5;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 8; } elseif ($t3 === 2) { break 2; } else { break 1; }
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
f1605($l3, $l1, $l2);
f1561($l0, $l5, $l3);
break 5;
} while (false);
f1606($l3, $l2, $l1);
f1561($l0, (2 - $l5) & 0xFFFFFFFF, $l3);
break 4;
} while (false);
$t8 = 0 + 1094456; if ($t8 + 8 > $__hbN) __oob($t8);
$t9 = $l0 + 8; $t10 = unpack('P', $__hbM, $t8)[1]; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$t11 = 0 + 1094448; if ($t11 + 8 > $__hbN) __oob($t11);
$t12 = $l0; $t13 = unpack('P', $__hbM, $t11)[1]; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
break 3;
} while (false);
f1606($l3, $l1, $l2);
f1561($l0, $l5, $l3);
break 2;
} while (false);
f1604($l3, $l2);
$t14 = $l3; if ($t14 + 8 > $__hbN) __oob($t14);
$t15 = $l0; $t16 = unpack('P', $__hbM, $t14)[1]; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
$t17 = $l3 + 12; if ($t17 + 1 > $__hbN) __oob($t17);
$t18 = $l3 + 12; $t19 = (2 - (ord($__hbM[$t17]))) & 0xFFFFFFFF; if ($t18 + 1 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255);
$t20 = $l3 + 8; if ($t20 + 8 > $__hbN) __oob($t20);
$t21 = $l0 + 8; $t22 = unpack('P', $__hbM, $t20)[1]; if ($t21 + 8 > $__hbN) __oob($t21);
__st64($__hbM, $t21, $t22);
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f1573($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l1 + 12; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = $l2 + 12; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = f1584(ord($__hbM[$t0]), ord($__hbM[$t1]));
$l4 = $t2;
f1509(($l3 + 4) & 0xFFFFFFFF, $l1, $l2);
f1561($l0, $l4 & 255, ($l3 + 4) & 0xFFFFFFFF);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f1574($l0, $l1, $l2) {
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
$t8 = $l1 + 12; if ($t8 + 1 > $__hbN) __oob($t8);
$l5 = ord($__hbM[$t8]);
$t9 = $l5;
if ($t9 === 0) { break 2; } elseif ($t9 === 1) { break 1; } elseif ($t9 === 2) { break 3; } else { break 2; }
} while (false);
$t10 = $l2 + 8; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l0 + 8; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$t13 = $l2; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l0; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
break 5;
} while (false);
$t16 = ($l4 === 0);
if ($t16) { break 2; }
break 3;
} while (false);
$t17 = ($l4 === 0);
if ($t17) { break 2; }
} while (false);
$t18 = $l1 + 8; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l3 + 24; $t20 = unpack('V', $__hbM, $t18)[1]; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l1; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l3 + 16; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l2 + 8; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = $l3 + 40; $t26 = unpack('V', $__hbM, $t24)[1]; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l2; if ($t27 + 8 > $__hbN) __oob($t27);
$t28 = $l3 + 32; $t29 = unpack('P', $__hbM, $t27)[1]; if ($t28 + 8 > $__hbN) __oob($t28);
__st64($__hbM, $t28, $t29);
f1511(($l3 + 4) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
f1561($l0, $l5, ($l3 + 4) & 0xFFFFFFFF);
break 3;
} while (false);
do {
do {
do {
$t30 = f1592($l1, $l2);
$t31 = $t30 & 255;
if ($t31 === 0) { break 2; } elseif ($t31 === 1) { break 3; } else { break 1; }
} while (false);
$t32 = $l2 + 8; if ($t32 + 4 > $__hbN) __oob($t32);
$t33 = $l3 + 24; $t34 = unpack('V', $__hbM, $t32)[1]; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l2; if ($t35 + 8 > $__hbN) __oob($t35);
$t36 = $l3 + 16; $t37 = unpack('P', $__hbM, $t35)[1]; if ($t36 + 8 > $__hbN) __oob($t36);
__st64($__hbM, $t36, $t37);
$t38 = $l1 + 8; if ($t38 + 4 > $__hbN) __oob($t38);
$t39 = $l3 + 40; $t40 = unpack('V', $__hbM, $t38)[1]; if ($t39 + 4 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255); $__hbM[$t39 + 2] = chr(($t40 >> 16) & 255); $__hbM[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l1; if ($t41 + 8 > $__hbN) __oob($t41);
$t42 = $l3 + 32; $t43 = unpack('P', $__hbM, $t41)[1]; if ($t42 + 8 > $__hbN) __oob($t42);
__st64($__hbM, $t42, $t43);
f1556(($l3 + 4) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
f1561($l0, $l4, ($l3 + 4) & 0xFFFFFFFF);
break 4;
} while (false);
$t44 = 0 + 1094456; if ($t44 + 8 > $__hbN) __oob($t44);
$t45 = $l0 + 8; $t46 = unpack('P', $__hbM, $t44)[1]; if ($t45 + 8 > $__hbN) __oob($t45);
__st64($__hbM, $t45, $t46);
$t47 = 0 + 1094448; if ($t47 + 8 > $__hbN) __oob($t47);
$t48 = $l0; $t49 = unpack('P', $__hbM, $t47)[1]; if ($t48 + 8 > $__hbN) __oob($t48);
__st64($__hbM, $t48, $t49);
f1473($l2);
break 2;
} while (false);
$t50 = $l1 + 8; if ($t50 + 4 > $__hbN) __oob($t50);
$t51 = $l3 + 24; $t52 = unpack('V', $__hbM, $t50)[1]; if ($t51 + 4 > $__hbN) __oob($t51);
$__hbM[$t51] = chr($t52 & 255); $__hbM[$t51 + 1] = chr(($t52 >> 8) & 255); $__hbM[$t51 + 2] = chr(($t52 >> 16) & 255); $__hbM[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l1; if ($t53 + 8 > $__hbN) __oob($t53);
$t54 = $l3 + 16; $t55 = unpack('P', $__hbM, $t53)[1]; if ($t54 + 8 > $__hbN) __oob($t54);
__st64($__hbM, $t54, $t55);
$t56 = $l2 + 8; if ($t56 + 4 > $__hbN) __oob($t56);
$t57 = $l3 + 40; $t58 = unpack('V', $__hbM, $t56)[1]; if ($t57 + 4 > $__hbN) __oob($t57);
$__hbM[$t57] = chr($t58 & 255); $__hbM[$t57 + 1] = chr(($t58 >> 8) & 255); $__hbM[$t57 + 2] = chr(($t58 >> 16) & 255); $__hbM[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l2; if ($t59 + 8 > $__hbN) __oob($t59);
$t60 = $l3 + 32; $t61 = unpack('P', $__hbM, $t59)[1]; if ($t60 + 8 > $__hbN) __oob($t60);
__st64($__hbM, $t60, $t61);
f1556(($l3 + 4) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
f1561($l0, $l5, ($l3 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
f1473($l1);
} while (false);
$__hbG0 = ($l3 + 48) & 0xFFFFFFFF;
}

