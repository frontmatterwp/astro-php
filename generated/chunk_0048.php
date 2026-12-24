<?php
namespace AstroPHP\Internal\Generated;
function f1348($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l6 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
$t0 = $l6 + 16; $t1 = $l5; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 12; $t3 = $l4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l6 + 72; $t5 = 14; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l6 + 68; $t7 = ($l6 + 12) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
f743(($l6 + 20) & 0xFFFFFFFF, 1060529, ($l6 + 68) & 0xFFFFFFFF);
$t8 = f2632(($l6 + 20) & 0xFFFFFFFF);
$l5 = $t8;
$t9 = $l6 + 24; $t10 = 14; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l6 + 20; $t12 = ($l6 + 12) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
f743(($l6 + 68) & 0xFFFFFFFF, 1059175, ($l6 + 20) & 0xFFFFFFFF);
f2780(($l6 + 20) & 0xFFFFFFFF, ($l6 + 68) & 0xFFFFFFFF, $l2, $l3);
f393(($l6 + 44) & 0xFFFFFFFF, $l0, $l1, 1068721, 11);
$t13 = f440($l5, ($l6 + 20) & 0xFFFFFFFF);
$l5 = $t13;
$__astroPHP_G0 = ($l6 + 80) & 0xFFFFFFFF;
return $l5;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1349($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l2 = ord($__astroPHP_M[$t0]);
do {
do {
do {
do {
do {
do {
do {
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ord($__astroPHP_M[$t1]);
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 5; } else { break 1; }
} while (false);
$t3 = (($l2 & 255) === 0);
if ($t3) { break 5; }
break 7;
} while (false);
$t4 = (($l2 & 255) !== 1);
if ($t4) { break 6; }
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = f1352(((unpack('V', $__astroPHP_M, $t5)[1]) + 8) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t6)[1]) + 8) & 0xFFFFFFFF);
$s0 = $t7;
return $s0;
} while (false);
$l3 = 0;
$t8 = (($l2 & 255) !== 2);
if ($t8) { break 4; }
$t9 = $l0 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l0 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l1 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l1 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = f381(($l0 + 16) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t12 = ($t11 === 0);
if ($t12) { break 4; }
$t13 = f381(($l0 + 36) & 0xFFFFFFFF, ($l1 + 36) & 0xFFFFFFFF);
$s0 = $t13;
return $s0;
} while (false);
$t14 = (($l2 & 255) !== 3);
if ($t14) { break 4; }
$t15 = $l0 + 4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l1 + 4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = f1353(unpack('V', $__astroPHP_M, $t15)[1], unpack('V', $__astroPHP_M, $t16)[1]);
$s0 = $t17;
return $s0;
} while (false);
$s0 = (int)((($l2 & 255) === 4));
return $s0;
} while (false);
$t18 = $l0 + 4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l1 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = f381(((unpack('V', $__astroPHP_M, $t18)[1]) + 8) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t19)[1]) + 8) & 0xFFFFFFFF);
$l3 = $t20;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
return 0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1350($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
f780($l0, 130);
$t0 = $l3 + 16; $t1 = 4294967295; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 8; $t3 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 548; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l4 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l3 + 12; $t6 = $l4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
f1347(($l3 + 20) & 0xFFFFFFFF, $l0, $l2);
$t7 = $l3 + 40; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l2 = unpack('V', $__astroPHP_M, $t7)[1];
do {
do {
$t8 = $l3 + 36; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ((unpack('V', $__astroPHP_M, $t8)[1]) !== 1);
if ($t9) { break 1; }
$t10 = $l3 + 44; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$t11 = $l3 + 56; $t12 = unpack('P', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
break 2;
} while (false);
f2577($l3, ($l2 + 8) & 0xFFFFFFFF);
$t13 = $l3; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l3 + 4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = f1351($l1, $l4, unpack('V', $__astroPHP_M, $t13)[1], unpack('V', $__astroPHP_M, $t14)[1]);
f306(($l0 + 320) & 0xFFFFFFFF, $t15);
$t16 = $l3 + 60; $t17 = 4294967295; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l2 + 4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l3 + 56; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l2; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l2 = unpack('V', $__astroPHP_M, $t21)[1];
} while (false);
$t22 = $l3 + 52; $t23 = $l2; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l0 + 544; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = $l0 + 548; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = f812(unpack('V', $__astroPHP_M, $t24)[1], $l1, unpack('V', $__astroPHP_M, $t25)[1], ($l3 + 8) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF, ($l3 + 52) & 0xFFFFFFFF);
$l0 = $t26;
$__astroPHP_G0 = ($l3 + 64) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1351($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = f447(1071864, 52);
$l5 = $t0;
f391($l4, $l2, $l3, 1071916, 14);
f393(($l4 + 24) & 0xFFFFFFFF, $l0, $l1, 1068721, 11);
$t1 = f440($l5, $l4);
$l3 = $t1;
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1352($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l3 = 0;
do {
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l4 !== (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l1 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t3)[1]) !== (unpack('V', $__astroPHP_M, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l2 + 4; $t7 = $l4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l2; $t10 = unpack('V', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 12; $t12 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l2 + 8; $t15 = unpack('V', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = f693($l2, ($l2 + 8) & 0xFFFFFFFF);
$l3 = $t16;
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1353($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = 0;
$t0 = f1363(($l0 + 24) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t1 = $t0;
if ($t1) { break 2; }
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l3 = ord($__astroPHP_M[$t2]);
do {
do {
do {
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ord($__astroPHP_M[$t3]);
if ($t4 === 0) { break 2; } elseif ($t4 === 1) { break 3; } elseif ($t4 === 2) { break 1; } else { break 2; }
} while (false);
$s0 = (int)((($l3 & 255) === 2));
return $s0;
} while (false);
$t5 = $l3 & 255;
if ($t5) { break 3; }
$t6 = $l0 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l1 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = f1352(((unpack('V', $__astroPHP_M, $t6)[1]) + 8) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t7)[1]) + 8) & 0xFFFFFFFF);
$l2 = $t8;
break 3;
} while (false);
$t9 = (($l3 & 255) !== 1);
if ($t9) { break 2; }
$t10 = $l1 + 12; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l1 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l0 + 12; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l0 = unpack('V', $__astroPHP_M, $t11)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1354($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l6 = unpack('P', $__astroPHP_M, $t0)[1];
f1355(($l1 + 8) & 0xFFFFFFFF, $l0);
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l3 = ord($__astroPHP_M[$t2]);
do {
do {
$t3 = $l0 + 296; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) === 103);
if ($t4) { break 1; }
$l4 = 255;
$l5 = 0;
break 2;
} while (false);
f798($l0, 103);
f1356($l1, $l0);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l5 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l1; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l4 = ord($__astroPHP_M[$t6]);
} while (false);
$t7 = $l0 + 544; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l0 + 548; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = f814(unpack('V', $__astroPHP_M, $t7)[1], ($l6 & 0xFFFFFFFF), unpack('V', $__astroPHP_M, $t8)[1], $l3 & 1, $l2, $l4, $l5);
$l0 = $t9;
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1355($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l4 = unpack('P', $__astroPHP_M, $t0)[1];
f1360(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
do {
$t1 = f334($l1, 99);
$l3 = $t1;
$t2 = $l3;
if ($t2) { break 1; }
$t3 = f425($l1, ($l2 + 8) & 0xFFFFFFFF);
$l1 = $t3;
break 2;
} while (false);
f1360(($l2 + 28) & 0xFFFFFFFF, $l1);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l1 + 548; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = f823(unpack('V', $__astroPHP_M, $t4)[1], ($l4 & 0xFFFFFFFF), unpack('V', $__astroPHP_M, $t5)[1], ($l2 + 8) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF);
$l1 = $t6;
} while (false);
$t7 = $l0 + 4; $t8 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0; $t10 = $l3; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1356($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l3 = (((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF)) & 255;
$t1 = ($l3 + 4294967189) & 0xFFFFFFFF;
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 4; } else { break 1; }
} while (false);
$t2 = ($l3 === 160);
if ($t2) { break 4; }
} while (false);
f262(($l2 + 8) & 0xFFFFFFFF, $l1);
$t3 = $l2 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l4 = ord($__astroPHP_M[$t4]);
break 7;
} while (false);
f890(($l2 + 24) & 0xFFFFFFFF, $l1);
$t5 = $l2 + 28; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l2 + 24; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = ((ord($__astroPHP_M[$t6])) + 4294967264) & 0xFFFFFFFF;
if ($t7 === 0) { break 4; } elseif ($t7 === 1) { break 5; } else { break 3; }
} while (false);
$t8 = $l1 + 288; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l5 = unpack('P', $__astroPHP_M, $t8)[1];
f337($l1);
$l4 = 1;
$t9 = f1365($l1, ($l5 & 0xFFFFFFFF), 0);
$l3 = $t9;
break 5;
} while (false);
f380(($l2 + 32) & 0xFFFFFFFF, $l1);
$t10 = f382($l1, ($l2 + 32) & 0xFFFFFFFF);
$l3 = $t10;
$l4 = 0;
break 4;
} while (false);
f262(($l2 + 16) & 0xFFFFFFFF, $l1);
$t11 = $l2 + 20; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l3 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l2 + 16; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l4 = ord($__astroPHP_M[$t12]);
break 3;
} while (false);
$l4 = 2;
break 2;
} while (false);
$l4 = 3;
} while (false);
$t13 = $l0; $t14 = $l4; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
$t15 = $l0 + 4; $t16 = $l3; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1357($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l2 + 8; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l2 + 12; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l3 = ord($__astroPHP_M[$t7]);
$t8 = ($l3 === 0);
if ($t8) { break 2; }
$t9 = ($l3 === 107);
if ($t9) { break 2; }
$t10 = ($l3 === 130);
if ($t10) { break 2; }
$t11 = ($l3 === 141);
if ($t11) { break 2; }
$t12 = $l1 + 312; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = unpack('V', $__astroPHP_M, $t12)[1];
if ($t13) { break 2; }
do {
do {
$t14 = ($l3 !== 109);
if ($t14) { break 1; }
f764(($l2 + 16) & 0xFFFFFFFF, $l1);
do {
$t15 = $l2 + 24; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = ((ord($__astroPHP_M[$t15])) === 132);
if ($t16) { break 1; }
$t17 = f1358($l1);
$l4 = $t17;
break 3;
} while (false);
f337($l1);
f337($l1);
continue 3;
} while (false);
$t18 = f1354($l1);
$l4 = $t18;
} while (false);
f286($l2, (int)(($l3 === 109)), $l4);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = $l2 + 8; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l0 + 8; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = $l2; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l0; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1358($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l7 = unpack('P', $__astroPHP_M, $t0)[1];
f337($l0);
f283($l0, 102);
f830(($l1 + 8) & 0xFFFFFFFF, $l0);
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l3 = ord($__astroPHP_M[$t2]);
f283($l0, 132);
$t3 = $l0 + 548; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
do {
do {
$t4 = $l0 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l5 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l5 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l6 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l6 + 16; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l0 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l0 < 20);
if ($t7) { break 1; }
$l0 = (($l0 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t8 = $l6; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ($l0 < (unpack('V', $__astroPHP_M, $t8)[1]));
if ($t9) { break 1; }
$t10 = $l6 + 16; $t11 = $l0; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
break 2;
} while (false);
$t12 = f2853($l5, 4, 20);
$l0 = $t12;
$t13 = $l0;
if ($t13) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t14 = $l0 + 16; $t15 = 4294967295; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0 + 8; $t17 = $l3; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255);
$t18 = $l0 + 4; $t19 = $l4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l0; $t21 = $l7; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0 + 12; $t23 = $l2; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1359($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
f337($l1);
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l4 = ((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF);
$l5 = $l4 & 255;
$t2 = ($l5 === 130);
if ($t2) { break 1; }
$t3 = $l1 + 288; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l6 = unpack('P', $__astroPHP_M, $t3)[1];
do {
$t4 = ($l5 === 166);
if ($t4) { break 1; }
$t5 = (((($l4 + 107) & 0xFFFFFFFF) & 255) < 12);
if ($t5) { break 1; }
$t6 = (((($l4 + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t6) { break 1; }
f250(($l2 + 16) & 0xFFFFFFFF, $l1);
$t7 = $l2 + 20; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l1 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l2 + 16; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l5 = ord($__astroPHP_M[$t8]);
break 3;
} while (false);
$t9 = $l1 + 304; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l5 = ($l6 & 0xFFFFFFFF);
$t10 = $l2 + 24; $t11 = ((unpack('V', $__astroPHP_M, $t9)[1]) + $l5) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l2 + 28; $t13 = ((((__shru64($l6, 32)) & 0xFFFFFFFF)) - $l5) & 0xFFFFFFFF; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
do {
$t14 = f693(($l2 + 24) & 0xFFFFFFFF, 1068060);
$t15 = $t14;
if ($t15) { break 1; }
$l5 = 32;
$t16 = f755($l1, $l3, 0);
$l1 = $t16;
break 3;
} while (false);
f1393(($l2 + 8) & 0xFFFFFFFF, $l1, $l3, 0);
$l5 = 32;
$t17 = $l2 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l1 = unpack('V', $__astroPHP_M, $t17)[1];
break 2;
} while (false);
$l5 = 33;
$t18 = f751($l1, $l3, 0);
$l1 = $t18;
} while (false);
$t19 = $l0; $t20 = $l5; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
$t21 = $l0 + 4; $t22 = $l1; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1360($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = (((((((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF)) + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t1) { break 1; }
$t2 = $l1 + 288; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l5 = unpack('P', $__astroPHP_M, $t2)[1];
f799($l1);
f337($l1);
$l3 = ($l5 & 0xFFFFFFFF);
$t3 = $l1 + 548; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l1 + 304; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l1 + 308; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
f2784(($l2 + 8) & 0xFFFFFFFF, $l3, $l4, unpack('V', $__astroPHP_M, $t4)[1], unpack('V', $__astroPHP_M, $t5)[1]);
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l5 = unpack('P', $__astroPHP_M, $t6)[1];
$t7 = $l0 + 16; $t8 = 4294967295; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 8; $t10 = $l5; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
$t11 = $l0 + 4; $t12 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l3; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
break 2;
} while (false);
f261($l0, $l1);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1361($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
f1360(($l2 + 28) & 0xFFFFFFFF, $l1);
do {
do {
do {
do {
do {
do {
$t1 = f334($l1, 99);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = $l1 + 296; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) === 101);
if ($t4) { break 2; }
$t5 = $l1 + 312; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = unpack('V', $__astroPHP_M, $t5)[1];
if ($t6) { break 3; }
$t7 = $l2 + 40; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l3 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l2 + 12; $t9 = $l3; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 36; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l4 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l2 + 8; $t12 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = ($l3 === 0);
if ($t13) { break 4; }
do {
$t14 = $l4; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = (((((ord($__astroPHP_M[$t14])) + 4294967199) & 0xFFFFFFFF) & 255) < 26);
if ($t15) { break 1; }
$t16 = f400($l4, $l3, 45);
$t17 = ($t16 === 0);
if ($t17) { break 6; }
} while (false);
do {
$t18 = f693(($l2 + 8) & 0xFFFFFFFF, 1067844);
$t19 = $t18;
if ($t19) { break 1; }
$l5 = 0;
$t20 = f425($l1, ($l2 + 28) & 0xFFFFFFFF);
$l1 = $t20;
break 7;
} while (false);
$l5 = 4;
$t21 = $l1 + 544; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = $l2 + 28; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = $l2 + 32; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = f819(unpack('V', $__astroPHP_M, $t21)[1], unpack('V', $__astroPHP_M, $t22)[1], unpack('V', $__astroPHP_M, $t23)[1]);
$l1 = $t24;
break 6;
} while (false);
f1360(($l2 + 8) & 0xFFFFFFFF, $l1);
$t25 = $l1 + 544; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = $l1 + 548; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = f823(unpack('V', $__astroPHP_M, $t25)[1], $l3, unpack('V', $__astroPHP_M, $t26)[1], ($l2 + 28) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF);
$l1 = $t27;
$l5 = 2;
break 5;
} while (false);
$l5 = 3;
$t28 = f1362($l1, $l3, ($l2 + 28) & 0xFFFFFFFF);
$l1 = $t28;
break 4;
} while (false);
$t29 = $l1 + 544; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
f2596($l2, unpack('V', $__astroPHP_M, $t29)[1]);
$t30 = $l2 + 4; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l1 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l2; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$l5 = ord($__astroPHP_M[$t31]);
break 3;
} while (false);
f2967(0, 0, 1067828);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 1;
$t32 = $l1 + 544; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l2 + 28; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = $l2 + 32; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = f412(unpack('V', $__astroPHP_M, $t32)[1], unpack('V', $__astroPHP_M, $t33)[1], unpack('V', $__astroPHP_M, $t34)[1], $l4, $l3);
$l1 = $t35;
} while (false);
$t36 = $l0; $t37 = $l5; if ($t36 < 0 || $t36 + 1 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255);
$t38 = $l0 + 4; $t39 = $l1; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1362($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l2 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l0 + 544; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l6 = unpack('V', $__astroPHP_M, $t2)[1];
do {
do {
$t3 = f381(($l2 + 8) & 0xFFFFFFFF, 1067844);
$t4 = $t3;
if ($t4) { break 1; }
$l7 = 0;
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l2 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = f412($l6, $l5, $l4, unpack('V', $__astroPHP_M, $t5)[1], unpack('V', $__astroPHP_M, $t6)[1]);
$l5 = $t7;
break 2;
} while (false);
$l7 = 2;
$t8 = f819($l6, $l5, $l4);
$l5 = $t8;
} while (false);
$l2 = 0;
$l4 = 0;
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t9 = f334($l0, 101);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = $l0 + 312; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ((unpack('V', $__astroPHP_M, $t11)[1]) === 0);
if ($t12) { break 2; }
} while (false);
$t13 = ($l2 === 0);
if ($t13) { break 3; }
$t14 = $l3 + 20; $t15 = $l8; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l3 + 16; $t17 = $l2; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l3 + 8; $t19 = $l9; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = $l0 + 544; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l0 + 548; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = f825(unpack('V', $__astroPHP_M, $t20)[1], $l1, unpack('V', $__astroPHP_M, $t21)[1], $l7, $l5, ($l3 + 8) & 0xFFFFFFFF);
$l0 = $t22;
break 5;
} while (false);
do {
$t23 = ($l2 === 0);
if ($t23) { break 1; }
$t24 = $l3 + 20; $t25 = $l8; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l3 + 16; $t27 = $l2; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l3 + 8; $t29 = $l9; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$t30 = $l0 + 544; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = f825(unpack('V', $__astroPHP_M, $t30)[1], $l1, $l4, $l7, $l5, ($l3 + 8) & 0xFFFFFFFF);
$l5 = $t31;
$l7 = 1;
} while (false);
f1360(($l3 + 8) & 0xFFFFFFFF, $l0);
$t32 = $l3 + 16; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l2 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l3 + 20; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = f400($l2, unpack('V', $__astroPHP_M, $t33)[1], 45);
$t35 = $t34;
if ($t35) { break 3; }
$t36 = $l0 + 548; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l4 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l3 + 20; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$l8 = unpack('P', $__astroPHP_M, $t37)[1];
$t38 = $l3 + 8; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$l9 = unpack('P', $__astroPHP_M, $t38)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t39 = f246($l0);
$l0 = $t39;
break 2;
} while (false);
$t40 = $l3 + 8; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = $l3 + 12; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = f1366(unpack('V', $__astroPHP_M, $t40)[1], unpack('V', $__astroPHP_M, $t41)[1]);
$t43 = f270($l0, $t42);
$l0 = $t43;
} while (false);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1363($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f381($l0, $l1);
return $t0 ^ 1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1364($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 130);
if ($t1) { break 1; }
f1361(($l4 + 8) & 0xFFFFFFFF, $l1);
$t2 = $l4 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l4 + 8; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l6 = ord($__astroPHP_M[$t3]);
do {
do {
$t4 = $l3;
if ($t4) { break 1; }
f283($l1, 130);
break 2;
} while (false);
f780($l1, 130);
} while (false);
$t5 = $l1 + 544; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 548; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = f756(unpack('V', $__astroPHP_M, $t5)[1], $l2, unpack('V', $__astroPHP_M, $t6)[1], $l6, $l5);
$t8 = $l0 + 4; $t9 = $t7; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l1 = 0;
break 2;
} while (false);
do {
do {
$t10 = $l3;
if ($t10) { break 1; }
f283($l1, 130);
break 2;
} while (false);
f780($l1, 130);
} while (false);
$t11 = $l0 + 12; $t12 = 4294967295; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 4; $t14 = $l2; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l1 + 548; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l0 + 8; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$l1 = 1;
} while (false);
$t18 = $l0; $t19 = $l1; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1365($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 132);
if ($t1) { break 1; }
f830(($l3 + 8) & 0xFFFFFFFF, $l0);
$t2 = $l3 + 8; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = $l3 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
f1367(($l3 + 16) & 0xFFFFFFFF, ord($__astroPHP_M[$t2]), unpack('V', $__astroPHP_M, $t3)[1]);
do {
$t4 = $l2;
if ($t4) { break 1; }
f283($l0, 132);
break 3;
} while (false);
f780($l0, 132);
break 2;
} while (false);
do {
do {
$t5 = $l2;
if ($t5) { break 1; }
f283($l0, 132);
$t6 = $l0 + 548; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l2 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = f1368($l1, $l2);
f306(($l0 + 320) & 0xFFFFFFFF, $t7);
break 2;
} while (false);
f780($l0, 132);
$t8 = $l0 + 548; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
} while (false);
$t9 = $l3 + 16; $t10 = 64; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255);
$t11 = $l3 + 20; $t12 = ($l1 + 1) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l3 + 28; $t14 = 4294967295; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3 + 24; $t16 = ($l2 + 4294967295) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
} while (false);
$t17 = $l0 + 544; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l0 + 548; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = f821(unpack('V', $__astroPHP_M, $t17)[1], $l1, unpack('V', $__astroPHP_M, $t18)[1], ($l3 + 16) & 0xFFFFFFFF);
$l0 = $t19;
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1366($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1076766, 41);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1076807, 37);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1367($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0; $t1 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255);
$t2 = $l0 + 4; $t3 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1368($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1077746, 5, 1077751, 62);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1369($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
f1321($l0, $l2);
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
do {
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$l4 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
$t2 = ($l4 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t3)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l1, $l4);
} while (false);
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = unpack('V', $__astroPHP_M, $t4)[1];
} while (false);
$t5 = $l0 + 8; $t6 = ($l3 + $l2) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1370() {
\AstroPHP\Internal\Budget::enter();
try {
$l0 = 0;
do {
$t0 = f1371();
$l0 = $t0;
$t1 = $l0;
if ($t1) { break 1; }
f2941(4, 88);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1371() {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f1307(88);
return $t0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1372($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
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
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$l2 = ($l4 << (1 & 31)) & 0xFFFFFFFF;
$l2 = (($l2 > $l1)) ? $l2 : $l1;
$t2 = ($l2 > 44739242);
if ($t2) { break 1; }
$l3 = __mul32($l2, 48);
do {
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = f2664(unpack('V', $__astroPHP_M, $t4)[1], unpack('V', $__astroPHP_M, $t5)[1], 4, __mul32($l4, 48), 4, $l3);
$l1 = $t6;
break 2;
} while (false);
do {
$t7 = $l0 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l5 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l4 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l4 + 16; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l1 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l3 > $l1);
if ($t10) { break 1; }
$l1 = (($l1 - $l3) & 0xFFFFFFFF) & 4294967292;
$t11 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ($l1 < (unpack('V', $__astroPHP_M, $t11)[1]));
if ($t12) { break 1; }
$t13 = $l4 + 16; $t14 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
break 2;
} while (false);
$t15 = f2853($l5, 4, $l3);
$l1 = $t15;
$t16 = ($l1 === 0);
if ($t16) { break 3; }
} while (false);
$t17 = $l0 + 8; $t18 = $l2; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$l3 = 2;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1373($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1071105, 22);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1071127, 27);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1374($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1071154, 22);
$t1 = f2633($t0, 1071176, 65);
$t2 = f2628($t1, $l0, $l1);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1375($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1069772, 57);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1069829, 97);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1376($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l5 = ($__astroPHP_G0 - 128) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$l6 = 0;
$t0 = $l5 + 40; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 32; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l5 + 44; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$l7 = ($l1 + 320) & 0xFFFFFFFF;
$l8 = 4;
$l9 = 0;
$l10 = 1;
$l11 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l12 = ((unpack('P', $__astroPHP_M, $t7)[1]) & 0xFFFFFFFF);
$l13 = $l12 & 255;
$t8 = ($l13 < 2);
if ($t8) { break 1; }
$t9 = ($l13 === 133);
if ($t9) { break 1; }
$t10 = $l1 + 312; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = unpack('V', $__astroPHP_M, $t10)[1];
if ($t11) { break 1; }
$t12 = $l1 + 288; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$l15 = unpack('P', $__astroPHP_M, $t12)[1];
do {
do {
$t13 = (($l10 & 1) === 0);
if ($t13) { break 1; }
$l10 = ($l15 & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
$t14 = ($l13 !== 100);
if ($t14) { break 1; }
f337($l1);
$t15 = $l1 + 296; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = ((ord($__astroPHP_M[$t15])) === 133);
if ($t16) { break 2; }
$t17 = $l1 + 288; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l10 = unpack('V', $__astroPHP_M, $t17)[1];
break 3;
} while (false);
f295(($l5 + 24) & 0xFFFFFFFF, $l12);
$t18 = $l5 + 24; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l5 + 28; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = f296(1066800, 1, 1066748, 1, unpack('V', $__astroPHP_M, $t18)[1], unpack('V', $__astroPHP_M, $t19)[1], ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF), $l3, $l4);
f267($l1, $t20);
break 3;
} while (false);
$t21 = ($l6 === 0);
if ($t21) { break 2; }
$t22 = $l1 + 553; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = (ord($__astroPHP_M[$t22])) & 64;
if ($t23) { break 2; }
$t24 = f338(($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
f306($l7, $t24);
break 2;
} while (false);
$t25 = ($l11 === 0);
if ($t25) { break 2; }
$t26 = $l6 + 28; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l13 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = $l6 + 24; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l9 = unpack('V', $__astroPHP_M, $t27)[1];
do {
$t28 = $l6 + 44; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l6 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = ($l6 === 0);
if ($t29) { break 1; }
$t30 = $l6; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = $l6 + 4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
f2787(($l5 + 16) & 0xFFFFFFFF, $l9, $l13, unpack('V', $__astroPHP_M, $t30)[1], unpack('V', $__astroPHP_M, $t31)[1]);
$t32 = $l5 + 20; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l13 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l5 + 16; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l9 = unpack('V', $__astroPHP_M, $t33)[1];
} while (false);
$t34 = f1379($l9, $l13);
f267($l1, $t34);
} while (false);
$t35 = $l5 + 40; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$t36 = $l0 + 8; $t37 = unpack('P', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
$t38 = $l5 + 32; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$t39 = $l0; $t40 = unpack('P', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$t41 = $l0 + 16; $t42 = $l11; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 128) & 0xFFFFFFFF;
return;
} while (false);
f838(($l5 + 48) & 0xFFFFFFFF, $l1);
do {
do {
do {
do {
$t43 = $l1 + 296; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$t44 = ((ord($__astroPHP_M[$t43])) === 102);
if ($t44) { break 1; }
$t45 = $l5 + 56; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$t46 = $l5 + 120; $t47 = unpack('P', $__astroPHP_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
__st64($__astroPHP_M, $t46, $t47);
$t48 = $l5 + 48; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
$t49 = $l5 + 112; $t50 = unpack('P', $__astroPHP_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
__st64($__astroPHP_M, $t49, $t50);
f1380(($l5 + 64) & 0xFFFFFFFF, $l1, $l2, $l10, ($l5 + 112) & 0xFFFFFFFF);
do {
$t51 = $l5 + 40; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = ($l9 !== (unpack('V', $__astroPHP_M, $t51)[1]));
if ($t52) { break 1; }
$t53 = f1372(($l5 + 32) & 0xFFFFFFFF, $l9, 1);
$t54 = (($t53 & 255) !== 2);
if ($t54) { break 3; }
$t55 = $l5 + 32; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l8 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = $l5 + 36; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l9 = unpack('V', $__astroPHP_M, $t56)[1];
} while (false);
__copy($__astroPHP_M, ($l8 + (__mul32($l9, 48))) & 0xFFFFFFFF, ($l5 + 64) & 0xFFFFFFFF, 48);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$t57 = $l5 + 36; $t58 = $l9; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$l11 = 0;
break 4;
} while (false);
f1108(($l5 + 64) & 0xFFFFFFFF, $l1);
$l11 = 0;
do {
$t59 = $l1 + 552; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$t60 = ((ord($__astroPHP_M[$t59])) === 0);
if ($t60) { break 1; }
$t61 = f963($l1);
$l11 = $t61;
$t62 = (($l2 & 255) > 1);
if ($t62) { break 1; }
$t63 = $l1 + 552; if ($t63 < 0 || $t63 + 1 > $__astroPHP_N) __oob($t63);
$t64 = (ord($__astroPHP_M[$t63])) & 1;
if ($t64) { break 3; }
} while (false);
f2604(($l5 + 8) & 0xFFFFFFFF, ($l5 + 48) & 0xFFFFFFFF);
$t65 = $l5 + 12; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l13 = __mul32((unpack('V', $__astroPHP_M, $t65)[1]), 20);
$t66 = $l5 + 8; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l6 = unpack('V', $__astroPHP_M, $t66)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$t67 = ($l13 === 0);
if ($t67) { break 3; }
$t68 = $l6; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$t69 = $l6 + 4; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = f1023(unpack('V', $__astroPHP_M, $t68)[1], unpack('V', $__astroPHP_M, $t69)[1]);
f306($l7, $t70);
$l13 = ($l13 + 4294967276) & 0xFFFFFFFF;
$l6 = ($l6 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t71 = $l1 + 548; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l14 = unpack('V', $__astroPHP_M, $t71)[1];
$t72 = $l1 + 544; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l12 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = $l5 + 56; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
$t74 = $l5 + 120; $t75 = unpack('P', $__astroPHP_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
__st64($__astroPHP_M, $t74, $t75);
$t76 = $l5 + 48; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
$t77 = $l5 + 112; $t78 = unpack('P', $__astroPHP_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
__st64($__astroPHP_M, $t77, $t78);
do {
do {
do {
$t79 = $l12 + 8; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l13 = unpack('V', $__astroPHP_M, $t79)[1];
$t80 = $l13 + 16; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l6 = unpack('V', $__astroPHP_M, $t80)[1];
$t81 = ($l6 < 52);
if ($t81) { break 1; }
$l6 = (($l6 + 4294967244) & 0xFFFFFFFF) & 4294967292;
$t82 = $l13; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$t83 = ($l6 < (unpack('V', $__astroPHP_M, $t82)[1]));
if ($t83) { break 1; }
$t84 = $l13 + 16; $t85 = $l6; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
break 2;
} while (false);
$t86 = f2853($l12, 4, 52);
$l6 = $t86;
$t87 = ($l6 === 0);
if ($t87) { break 2; }
} while (false);
$t88 = $l6 + 4; $t89 = $l14; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l6; $t91 = $l10; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l5 + 112; if ($t92 < 0 || $t92 + 8 > $__astroPHP_N) __oob($t92);
$t93 = $l6 + 8; $t94 = unpack('P', $__astroPHP_M, $t92)[1]; if ($t93 < 0 || $t93 + 8 > $__astroPHP_N) __oob($t93);
__st64($__astroPHP_M, $t93, $t94);
$t95 = $l5 + 120; if ($t95 < 0 || $t95 + 8 > $__astroPHP_N) __oob($t95);
$t96 = $l6 + 16; $t97 = unpack('P', $__astroPHP_M, $t95)[1]; if ($t96 < 0 || $t96 + 8 > $__astroPHP_N) __oob($t96);
__st64($__astroPHP_M, $t96, $t97);
$t98 = $l5 + 64; if ($t98 < 0 || $t98 + 8 > $__astroPHP_N) __oob($t98);
$t99 = $l6 + 24; $t100 = unpack('P', $__astroPHP_M, $t98)[1]; if ($t99 < 0 || $t99 + 8 > $__astroPHP_N) __oob($t99);
__st64($__astroPHP_M, $t99, $t100);
$t101 = $l5 + 72; if ($t101 < 0 || $t101 + 8 > $__astroPHP_N) __oob($t101);
$t102 = $l6 + 32; $t103 = unpack('P', $__astroPHP_M, $t101)[1]; if ($t102 < 0 || $t102 + 8 > $__astroPHP_N) __oob($t102);
__st64($__astroPHP_M, $t102, $t103);
$t104 = $l5 + 80; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$t105 = $l6 + 40; $t106 = unpack('V', $__astroPHP_M, $t104)[1]; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255); $__astroPHP_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroPHP_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroPHP_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$t107 = $l6 + 48; $t108 = 4294967295; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$__astroPHP_M[$t107] = chr($t108 & 255); $__astroPHP_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroPHP_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroPHP_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$t109 = $l6 + 44; $t110 = $l11; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$__astroPHP_M[$t109] = chr($t110 & 255); $__astroPHP_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroPHP_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroPHP_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$l11 = $l6;
break 2;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1377($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1074058, 71);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1378($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1075866, 66);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1379($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1070873, 49);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

