<?php
namespace AstroPHP\Internal\Generated;
function f1226($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l4 = unpack('P', $__astroPHP_M, $t0)[1];
f283($l1, 109);
$l3 = ($l4 & 0xFFFFFFFF);
f330(($l2 + 8) & 0xFFFFFFFF, $l1, 132, 100, $l3, ((__shru64($l4, 32)) & 0xFFFFFFFF));
f283($l1, 132);
$t1 = $l0; $t2 = $l3; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0 + 24; $t4 = 4294967295; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
__st64($__astroPHP_M, $t3, $t4);
$t5 = $l1 + 548; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l0 + 4; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 8; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$t9 = $l0 + 8; $t10 = unpack('P', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
$t11 = $l2 + 16; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l0 + 16; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1227($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l5 = unpack('P', $__astroPHP_M, $t0)[1];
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
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l3 = ((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF);
$l4 = $l3 & 255;
$t2 = ($l4 + 4294967136) & 0xFFFFFFFF;
if ($t2 === 0) { break 4; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 5; } elseif ($t2 === 3) { break 5; } else { break 1; }
} while (false);
$t3 = ($l4 === 108);
if ($t3) { break 2; }
} while (false);
$t4 = (((($l3 + 107) & 0xFFFFFFFF) & 255) < 11);
if ($t4) { break 7; }
f864(($l2 + 48) & 0xFFFFFFFF, $l1);
$t5 = f423($l1, ($l2 + 48) & 0xFFFFFFFF);
$l4 = $t5;
$l1 = 0;
break 9;
} while (false);
f1093(($l2 + 32) & 0xFFFFFFFF, $l1);
$t6 = $l2 + 36; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l4 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l2 + 32; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l3 = ord($__astroPHP_M[$t7]);
$t8 = ($l3 + 4294967294) & 0xFFFFFFFF;
if ($t8 === 0) { break 3; } elseif ($t8 === 1) { break 7; } elseif ($t8 === 2) { break 7; } elseif ($t8 === 3) { break 4; } elseif ($t8 === 4) { break 5; } else { break 7; }
} while (false);
f380(($l2 + 48) & 0xFFFFFFFF, $l1);
$t9 = f382($l1, ($l2 + 48) & 0xFFFFFFFF);
$l4 = $t9;
$l1 = 1;
break 7;
} while (false);
$t10 = f1234(($l5 & 0xFFFFFFFF), ((__shru64($l5, 32)) & 0xFFFFFFFF));
f281(($l2 + 40) & 0xFFFFFFFF, $l1, $t10);
$t11 = $l2 + 44; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l4 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l2 + 40; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l1 = ord($__astroPHP_M[$t12]);
break 6;
} while (false);
$t13 = $l4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l4 + 4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = f1235(unpack('V', $__astroPHP_M, $t13)[1], unpack('V', $__astroPHP_M, $t14)[1]);
f281(($l2 + 24) & 0xFFFFFFFF, $l1, $t15);
$t16 = $l2 + 28; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l4 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l2 + 24; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$l1 = ord($__astroPHP_M[$t17]);
break 5;
} while (false);
$l1 = 2;
break 4;
} while (false);
$t18 = f2548($l4);
$t19 = ($t18 === 0);
if ($t19) { break 2; }
$l1 = 3;
break 3;
} while (false);
$t20 = f1235(($l5 & 0xFFFFFFFF), ((__shru64($l5, 32)) & 0xFFFFFFFF));
f281($l2, $l1, $t20);
$t21 = $l2 + 4; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l4 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l2; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$l1 = ord($__astroPHP_M[$t22]);
break 2;
} while (false);
$t23 = $l2 + 52; $t24 = $l4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l2 + 48; $t26 = $l3; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255);
f2577(($l2 + 16) & 0xFFFFFFFF, ($l2 + 48) & 0xFFFFFFFF);
$t27 = $l2 + 16; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l2 + 20; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = f1234(unpack('V', $__astroPHP_M, $t27)[1], unpack('V', $__astroPHP_M, $t28)[1]);
f281(($l2 + 8) & 0xFFFFFFFF, $l1, $t29);
$t30 = $l2 + 12; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l4 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l2 + 8; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$l1 = ord($__astroPHP_M[$t31]);
} while (false);
$t32 = $l0; $t33 = $l1; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
$t34 = $l0 + 4; $t35 = $l4; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1228($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l5 = unpack('P', $__astroPHP_M, $t0)[1];
f283($l0, 109);
$t1 = $l0 + 553; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l2 = ord($__astroPHP_M[$t1]);
$t2 = $l0 + 553; $t3 = $l2 & 127; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255);
f1150($l1, $l0);
$t4 = $l0 + 553; $t5 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
f283($l0, 132);
$t6 = $l0 + 548; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l3 = unpack('V', $__astroPHP_M, $t6)[1];
do {
do {
$t7 = $l0 + 544; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l4 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l4 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l2 + 16; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l0 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l0 < 44);
if ($t10) { break 1; }
$l0 = (($l0 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t11 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ($l0 < (unpack('V', $__astroPHP_M, $t11)[1]));
if ($t12) { break 1; }
$t13 = $l2 + 16; $t14 = $l0; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
break 2;
} while (false);
$t15 = f2853($l4, 4, 44);
$l0 = $t15;
$t16 = $l0;
if ($t16) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t17 = $l0 + 4; $t18 = $l3; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l5; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l1; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l0 + 8; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l1 + 8; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = $l0 + 16; $t26 = unpack('P', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$t27 = $l1 + 16; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = $l0 + 24; $t29 = unpack('P', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$t30 = $l1 + 24; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
$t31 = $l0 + 32; $t32 = unpack('P', $__astroPHP_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
$t33 = $l0 + 40; $t34 = 4294967295; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$__astroPHP_G0 = ($l1 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1229($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l5 = unpack('P', $__astroPHP_M, $t0)[1];
f290($l1, $l0, 109, 132);
$t1 = $l0 + 548; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
do {
do {
$t2 = $l0 + 544; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l3 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l4 + 16; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l0 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = ($l0 < 28);
if ($t5) { break 1; }
$l0 = (($l0 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t6 = $l4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ($l0 < (unpack('V', $__astroPHP_M, $t6)[1]));
if ($t7) { break 1; }
$t8 = $l4 + 16; $t9 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
break 2;
} while (false);
$t10 = f2853($l3, 4, 28);
$l0 = $t10;
$t11 = $l0;
if ($t11) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = $l0 + 4; $t13 = $l2; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; $t15 = $l5; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l1; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l0 + 8; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = $l1 + 8; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l0 + 16; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = $l0 + 24; $t23 = 4294967295; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1230($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
f337($l1);
$t1 = $l1 + 548; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = f963($l1);
$l4 = $t2;
$t3 = $l0 + 20; $t4 = 4294967295; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 16; $t6 = $l4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 12; $t8 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 8; $t10 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0; $t12 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1 + 548; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l0 + 4; $t15 = unpack('V', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1231($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1075297, 4, 1075301, 97);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1232($l0, $l1, $l2, $l3, $l4) {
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
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l9 = unpack('P', $__astroPHP_M, $t0)[1];
do {
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l6 = ((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF);
$t2 = f353($l6);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = (($l2 & 255) === 3);
if ($t4) { break 2; }
break 3;
} while (false);
$l7 = ($l5 + 20) & 0xFFFFFFFF;
$t5 = $l1 + 553; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l8 = ord($__astroPHP_M[$t5]);
do {
$t6 = (($l2 & 255) !== 4);
if ($t6) { break 1; }
$l8 = ((($l4) ? 2 : 0) | (($l3) ? 4 : 0)) | ($l8 & 4294967289);
} while (false);
f836($l1, $l6, $l8);
f863(($l5 + 12) & 0xFFFFFFFF, $l1, 4);
$t7 = $l0 + 20; $t8 = 4294967295; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l5 + 12; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l0; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l7; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l7 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l0 + 16; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
break 3;
} while (false);
do {
$t18 = (($l6 & 255) !== 110);
if ($t18) { break 1; }
$t19 = f1374(($l9 & 0xFFFFFFFF), ((__shru64($l9, 32)) & 0xFFFFFFFF));
f306(($l1 + 320) & 0xFFFFFFFF, $t19);
break 2;
} while (false);
$t20 = f892($l6);
$t21 = ($t20 === 0);
if ($t21) { break 1; }
f781($l1, 4);
} while (false);
$t22 = $l0 + 8; $t23 = 0; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l5 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1233($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l8 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l8;
$l9 = 0;
$t0 = $l0 + 553; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l10 = ord($__astroPHP_M[$t0]);
$t1 = $l0 + 553; $t2 = ((($l3) ? 5 : 1) | (($l4) ? 2 : 0)) | ($l10 & 248); if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255);
f977(($l8 + 8) & 0xFFFFFFFF, $l0);
$t3 = $l8 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l11 = unpack('V', $__astroPHP_M, $t3)[1];
f980(($l8 + 16) & 0xFFFFFFFF, $l0, $l5, $l6);
$t4 = $l8 + 44; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l12 = unpack('V', $__astroPHP_M, $t4)[1];
$l13 = 0;
do {
$t5 = $l0 + 552; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = ((ord($__astroPHP_M[$t5])) !== 1);
if ($t6) { break 1; }
$t7 = f982($l0);
$l13 = $t7;
} while (false);
do {
do {
$t8 = (($l5 & 255) === 4);
if ($t8) { break 1; }
$t9 = $l0 + 296; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = (((ord($__astroPHP_M[$t9])) & 255) !== 109);
if ($t10) { break 2; }
} while (false);
$t11 = f974($l0);
$l9 = $t11;
} while (false);
$t12 = $l0 + 553; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = $l0 + 553; $t14 = ((ord($__astroPHP_M[$t12])) & 248) | ($l10 & 7); if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
$l5 = $l5 & 255;
$l14 = 2;
do {
do {
do {
do {
do {
do {
$t15 = $l9;
if ($t15) { break 1; }
$t16 = $l0 + 552; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = ((((int)(($l5 !== 2))) & (ord($__astroPHP_M[$t16]))) === 0);
if ($t17) { break 2; }
} while (false);
$l6 = 1;
do {
$l5 = (1 << ($l5 & 31)) & 0xFFFFFFFF;
$t18 = $l5 & 23;
if ($t18) { break 1; }
$t19 = (($l5 & 40) === 0);
if ($t19) { break 3; }
$l6 = 0;
$t20 = $l9;
if ($t20) { break 4; }
break 3;
} while (false);
$t21 = $l9;
if ($t21) { break 3; }
$l14 = 3;
break 2;
} while (false);
$t22 = $l0 + 548; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = f1373($l1, unpack('V', $__astroPHP_M, $t22)[1]);
$t24 = f266($l0, $t23);
$l0 = $t24;
break 3;
} while (false);
f807($l0);
$l6 = $l14;
} while (false);
$t25 = $l7 + 16; if ($t25 < 0 || $t25 + 2 > $__astroPHP_N) __oob($t25);
$l14 = (ord($__astroPHP_M[$t25]) | (ord($__astroPHP_M[$t25 + 1]) << 8));
do {
$t26 = (($l10 & 64) === 0);
if ($t26) { break 1; }
$t27 = ($l9 === 0);
if ($t27) { break 1; }
$t28 = (($l14 & 1) === 0);
if ($t28) { break 1; }
$t29 = $l9; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
f2786($l8, unpack('V', $__astroPHP_M, $t29)[1]);
$t30 = $l8; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = $l8 + 4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = f1016(unpack('V', $__astroPHP_M, $t30)[1], unpack('V', $__astroPHP_M, $t31)[1]);
f306(($l0 + 320) & 0xFFFFFFFF, $t32);
} while (false);
f483($l0, $l7, 257, 1);
$t33 = $l0 + 548; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l7 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = $l0 + 544; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l10 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = f1200(($l8 + 16) & 0xFFFFFFFF, $l10);
$l15 = $t35;
do {
do {
$t36 = $l10 + 8; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l5 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l5 + 16; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l0 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = ($l0 < 72);
if ($t38) { break 1; }
$l0 = (($l0 + 4294967224) & 0xFFFFFFFF) & 4294967292;
$t39 = $l5; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = ($l0 < (unpack('V', $__astroPHP_M, $t39)[1]));
if ($t40) { break 1; }
$t41 = $l5 + 16; $t42 = $l0; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
break 2;
} while (false);
$t43 = f2853($l10, 4, 72);
$l0 = $t43;
$t44 = ($l0 === 0);
if ($t44) { break 3; }
} while (false);
$t45 = $l0 + 4; $t46 = $l7; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l0; $t48 = $l1; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l0 + 68; $t50 = 0; if ($t49 < 0 || $t49 + 2 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255);
$t51 = $l0 + 66; $t52 = $l3; if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255);
$t53 = $l0 + 65; $t54 = $l4; if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255);
$t55 = $l0 + 64; $t56 = $l6; if ($t55 < 0 || $t55 + 1 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255);
$t57 = $l0 + 56; $t58 = 4294967295; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
__st64($__astroPHP_M, $t57, $t58);
$t59 = $l0 + 52; $t60 = $l9; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l0 + 48; $t62 = $l13; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l0 + 44; $t64 = $l12; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l0 + 40; $t66 = $l15; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l0 + 36; $t68 = $l11; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l2; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
$t70 = $l0 + 8; $t71 = unpack('P', $__astroPHP_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
__st64($__astroPHP_M, $t70, $t71);
$t72 = $l2 + 8; if ($t72 < 0 || $t72 + 8 > $__astroPHP_N) __oob($t72);
$t73 = $l0 + 16; $t74 = unpack('P', $__astroPHP_M, $t72)[1]; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
__st64($__astroPHP_M, $t73, $t74);
$t75 = $l2 + 16; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
$t76 = $l0 + 24; $t77 = unpack('P', $__astroPHP_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
__st64($__astroPHP_M, $t76, $t77);
$t78 = $l2 + 24; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$t79 = $l0 + 32; $t80 = unpack('V', $__astroPHP_M, $t78)[1]; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l0 + 67; $t82 = $l14 & 1; if ($t81 < 0 || $t81 + 1 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255);
} while (false);
$__astroPHP_G0 = ($l8 + 48) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1234($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1078890, 4, 1078894, 49);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1235($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1077700, 4, 1077704, 42);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1236($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = (((((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF)) & 255) === 31);
if ($t1) { break 1; }
f864(($l3 + 8) & 0xFFFFFFFF, $l1);
$t2 = $l1 + 544; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l3 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l3 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = f410(unpack('V', $__astroPHP_M, $t2)[1], unpack('V', $__astroPHP_M, $t3)[1], unpack('V', $__astroPHP_M, $t4)[1], ($l3 + 16) & 0xFFFFFFFF);
$l4 = $t5;
$l5 = 1;
$t6 = $l1 + 296; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = ((ord($__astroPHP_M[$t6])) !== 101);
if ($t7) { break 2; }
f1171($l3, $l1, $l2, 0, $l4);
$t8 = $l3 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l4 = unpack('V', $__astroPHP_M, $t8)[1];
do {
do {
$t9 = $l3; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = ord($__astroPHP_M[$t9]);
if ($t10 === 0) { break 4; } elseif ($t10 === 1) { break 1; } elseif ($t10 === 2) { break 2; } else { break 4; }
} while (false);
$l5 = 2;
break 3;
} while (false);
f2957(1066069, 177, 1066160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t11 = $l1 + 288; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$l6 = unpack('P', $__astroPHP_M, $t11)[1];
$l4 = ($l6 & 0xFFFFFFFF);
$l2 = ((__shru64($l6, 32)) & 0xFFFFFFFF);
$t12 = f893($l4, $l2, 1066176, 4);
f306(($l1 + 320) & 0xFFFFFFFF, $t12);
f337($l1);
$l5 = 1;
$t13 = $l1 + 544; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = f412(unpack('V', $__astroPHP_M, $t13)[1], $l4, $l2, 1066176, 4);
$l4 = $t14;
} while (false);
$t15 = $l0 + 4; $t16 = $l4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; $t18 = $l5; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1237($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
f380(($l3 + 16) & 0xFFFFFFFF, $l0);
$l4 = 1;
$t0 = $l3 + 12; $t1 = 1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255);
do {
do {
$t2 = $l0 + 296; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = ((ord($__astroPHP_M[$t2])) === 109);
if ($t3) { break 1; }
f807($l0);
$l4 = 2;
$l5 = 0;
break 2;
} while (false);
$t4 = f1228($l0);
$l5 = $t4;
} while (false);
f483($l0, $l2, 1, 1);
$t5 = $l0 + 544; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l0 + 548; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l2 + 16; if ($t7 < 0 || $t7 + 2 > $__astroPHP_N) __oob($t7);
$t8 = f826(unpack('V', $__astroPHP_M, $t5)[1], $l1, unpack('V', $__astroPHP_M, $t6)[1], ($l3 + 12) & 0xFFFFFFFF, $l4, $l5, 0, ((ord($__astroPHP_M[$t7]) | (ord($__astroPHP_M[$t7 + 1]) << 8))) & 1);
$l0 = $t8;
$__astroPHP_G0 = ($l3 + 48) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1238($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
f891(($l4 + 12) & 0xFFFFFFFF, $l0);
$l5 = 0;
$t0 = $l4 + 8; $t1 = 0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255);
do {
do {
$t2 = f334($l0, 101);
$t3 = $t2;
if ($t3) { break 1; }
$l5 = 1;
$t4 = f1228($l0);
$l6 = $t4;
break 2;
} while (false);
$t5 = $l0 + 288; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l6 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l4 + 60; $t7 = 0; if ($t6 < 0 || $t6 + 2 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255);
$t8 = $l4 + 44; $t9 = 0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = f1238($l0, $l6, $l2, ($l4 + 44) & 0xFFFFFFFF);
$l6 = $t10;
} while (false);
f483($l0, $l3, 1, 1);
$t11 = $l0 + 544; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = $l0 + 548; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l3 + 16; if ($t13 < 0 || $t13 + 2 > $__astroPHP_N) __oob($t13);
$t14 = f826(unpack('V', $__astroPHP_M, $t11)[1], $l1, unpack('V', $__astroPHP_M, $t12)[1], ($l4 + 8) & 0xFFFFFFFF, $l5, $l6, $l2, ((ord($__astroPHP_M[$t13]) | (ord($__astroPHP_M[$t13 + 1]) << 8))) & 1);
$l0 = $t14;
$__astroPHP_G0 = ($l4 + 64) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1239($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1071458, 4, 1071462, 54);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1240($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1069438, 4, 1069442, 87);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1241($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1079628, 4, 1079632, 52);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1079684, 53);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1242($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l2 === (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
do {
do {
do {
do {
do {
$t3 = $l2; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l3 = __s8_32(ord($__astroPHP_M[$t3]));
$t4 = (__s32($l3) > __s32(4294967295));
if ($t4) { break 1; }
$t5 = f529(($l0 + 48) & 0xFFFFFFFF);
$l2 = $t5;
$t6 = ($l2 === 4294967295);
if ($t6) { break 7; }
$t7 = f1247($l2);
$l3 = $t7;
$t8 = $l0 + 56; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l3 === 0);
if ($t9) { break 2; }
$t10 = f514($l0);
f1246(($l1 + 8) & 0xFFFFFFFF, $l0, $l2);
break 4;
} while (false);
$t11 = ($l3 === 92);
if ($t11) { break 2; }
} while (false);
$t12 = $l0 + 48; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l3 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = f514($l0);
$t14 = $l0 + 56; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l0 + 48; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = f570($t13, ($l2 - $l3) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t14)[1]) - (unpack('V', $__astroPHP_M, $t15)[1])) & 0xFFFFFFFF);
f306(($l0 + 152) & 0xFFFFFFFF, $t16);
$t17 = $l0 + 52; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l0 + 56; $t19 = unpack('V', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$l0 = 0;
break 3;
} while (false);
$t20 = f525($l0);
} while (false);
$l0 = 166;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
f2988(1066196);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2988(1066212);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1243($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$l5 = ($l1 + 48) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t0 = f514($l1);
f1244($l1, $l2, $l3 & 1);
$t1 = $l1 + 56; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t2 = f529($l5);
$l6 = $t2;
$t3 = f402($l6);
$t4 = $t3;
if ($t4) { break 1; }
f512(($l4 + 8) & 0xFFFFFFFF, $l5, $l3);
$t5 = $l4 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l7 = unpack('V', $__astroPHP_M, $t5)[1];
do {
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l2 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l8 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l4 + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l3 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ((((unpack('V', $__astroPHP_M, $t6)[1]) - $l8) & 0xFFFFFFFF) >= $l3);
if ($t9) { break 1; }
f2851($l2, $l3);
$t10 = $l2 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l8 = unpack('V', $__astroPHP_M, $t10)[1];
} while (false);
do {
$t11 = ($l3 === 0);
if ($t11) { break 1; }
__copy($__astroPHP_M, $l8, $l7, $l3);
} while (false);
$t12 = $l2 + 4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l8 = ((unpack('V', $__astroPHP_M, $t12)[1]) + $l3) & 0xFFFFFFFF;
$t13 = $l2 + 4; $t14 = $l8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$l3 = 0;
$t15 = ($l6 === 92);
if ($t15) { continue 3; }
$t16 = $l2; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l5 = unpack('V', $__astroPHP_M, $t16)[1];
$l6 = ($l8 - $l5) & 0xFFFFFFFF;
f534($l1, $l5, $l6);
$t17 = $l0 + 4; $t18 = $l6; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l5; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
return;
} while (false);
$t21 = f514($l1);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1244($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 48; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = ($l4 - (unpack('V', $__astroPHP_M, $t1)[1])) & 0xFFFFFFFF;
do {
do {
do {
$t2 = $l0 + 52; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ($l4 === (unpack('V', $__astroPHP_M, $t2)[1]));
if ($t3) { break 1; }
$t4 = $l4; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((ord($__astroPHP_M[$t4])) === 117);
if ($t5) { break 2; }
} while (false);
$t6 = f758(($l0 + 48) & 0xFFFFFFFF);
$t7 = $l0 + 56; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l0 + 48; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = f1298($l5, ((unpack('V', $__astroPHP_M, $t7)[1]) - (unpack('V', $__astroPHP_M, $t8)[1])) & 0xFFFFFFFF);
f306(($l0 + 152) & 0xFFFFFFFF, $t9);
break 2;
} while (false);
$t10 = f514($l0);
do {
do {
do {
$t11 = $l0 + 56; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l4 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l0 + 52; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = ($l4 === (unpack('V', $__astroPHP_M, $t12)[1]));
if ($t13) { break 1; }
$t14 = $l4; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = ((ord($__astroPHP_M[$t14])) === 123);
if ($t15) { break 2; }
} while (false);
f1287(($l3 + 24) & 0xFFFFFFFF, $l0);
$t16 = $l3 + 28; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l4 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l3 + 24; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l6 = unpack('V', $__astroPHP_M, $t17)[1];
break 2;
} while (false);
$t18 = f514($l0);
f1290(($l3 + 32) & 0xFFFFFFFF, $l0);
$t19 = $l3 + 36; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l4 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l3 + 32; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l6 = unpack('V', $__astroPHP_M, $t20)[1];
} while (false);
do {
do {
do {
$t21 = ($l6 + 1) & 0xFFFFFFFF;
if ($t21 === 0) { break 1; } elseif ($t21 === 1) { break 3; } elseif ($t21 === 2) { break 2; } elseif ($t21 === 3) { break 2; } else { break 1; }
} while (false);
$t22 = $l0 + 56; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = $l0 + 48; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = f1298($l5, ((unpack('V', $__astroPHP_M, $t22)[1]) - (unpack('V', $__astroPHP_M, $t23)[1])) & 0xFFFFFFFF);
f306(($l0 + 152) & 0xFFFFFFFF, $t24);
break 3;
} while (false);
$t25 = $l0 + 56; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = $l0 + 48; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = f1298($l5, ((unpack('V', $__astroPHP_M, $t25)[1]) - (unpack('V', $__astroPHP_M, $t26)[1])) & 0xFFFFFFFF);
f306(($l0 + 152) & 0xFFFFFFFF, $t27);
break 2;
} while (false);
do {
do {
do {
$t28 = $l2;
if ($t28) { break 1; }
$t29 = f403($l4);
$t30 = $t29;
if ($t30) { break 2; }
break 3;
} while (false);
$t31 = f1281($l4);
$t32 = ($t31 === 0);
if ($t32) { break 2; }
} while (false);
do {
$t33 = ($l4 < 128);
if ($t33) { break 1; }
$t34 = $l3 + 44; $t35 = 0; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
f395(($l3 + 8) & 0xFFFFFFFF, $l4, ($l3 + 44) & 0xFFFFFFFF);
$t36 = $l3 + 8; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l6 = unpack('V', $__astroPHP_M, $t36)[1];
do {
$t37 = $l1 + 8; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l1 + 4; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l4 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = $l3 + 12; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l0 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = ((((unpack('V', $__astroPHP_M, $t37)[1]) - $l4) & 0xFFFFFFFF) >= $l0);
if ($t40) { break 1; }
f2851($l1, $l0);
$t41 = $l1 + 4; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l4 = unpack('V', $__astroPHP_M, $t41)[1];
} while (false);
do {
$t42 = ($l0 === 0);
if ($t42) { break 1; }
__copy($__astroPHP_M, $l4, $l6, $l0);
} while (false);
$t43 = $l1 + 4; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = $l1 + 4; $t45 = ((unpack('V', $__astroPHP_M, $t43)[1]) + $l0) & 0xFFFFFFFF; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
break 3;
} while (false);
do {
$t46 = $l1 + 4; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l0 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = $l1 + 8; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = ($l0 !== (unpack('V', $__astroPHP_M, $t47)[1]));
if ($t48) { break 1; }
f2856($l1);
$t49 = $l1 + 4; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l0 = unpack('V', $__astroPHP_M, $t49)[1];
} while (false);
$t50 = $l0; $t51 = $l4; if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255);
$t52 = $l1 + 4; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = $l1 + 4; $t54 = ((unpack('V', $__astroPHP_M, $t52)[1]) + 1) & 0xFFFFFFFF; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
break 2;
} while (false);
f759(($l3 + 16) & 0xFFFFFFFF, $l0);
$t55 = $l3 + 16; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = $l3 + 20; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = f570($l4, unpack('V', $__astroPHP_M, $t55)[1], unpack('V', $__astroPHP_M, $t56)[1]);
f306(($l0 + 152) & 0xFFFFFFFF, $t57);
} while (false);
$__astroPHP_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1245($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = ((($l0 > 918015)) ? 1060908 : ((($l0 >> (9 & 31)) + 1115648) & 0xFFFFFFFF)); if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = (((((ord($__astroPHP_M[$t0])) << (5 & 31)) & 0xFFFFFFFF) + (($l0 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1117632; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
return (((int)((($l0 & 2097150) === 8204))) | ((ord($__astroPHP_M[$t1])) >> (($l0 & 7) & 31))) & 1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1246($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l3 + 28; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$l4 = ($l1 + 48) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t2 = f529($l4);
$l5 = $t2;
$t3 = ($l5 === 4294967295);
if ($t3) { break 1; }
$t4 = f403($l5);
$t5 = $t4;
if ($t5) { break 2; }
$t6 = ($l5 !== 92);
if ($t6) { break 1; }
f524(($l3 + 16) & 0xFFFFFFFF, $l1, ($l3 + 28) & 0xFFFFFFFF);
$t7 = $l3 + 20; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l3 + 16; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l4 = unpack('V', $__astroPHP_M, $t8)[1];
break 4;
} while (false);
f512(($l3 + 8) & 0xFFFFFFFF, $l4, $l2);
$t9 = $l3 + 12; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l5 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l3 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l4 = unpack('V', $__astroPHP_M, $t10)[1];
break 3;
} while (false);
$t11 = f514($l1);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = $l0; $t13 = $l4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 4; $t15 = $l5; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1247($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = ((($l0 > 261631)) ? 1060908 : ((($l0 >> (9 & 31)) + 1115008) & 0xFFFFFFFF)); if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = (((((ord($__astroPHP_M[$t0])) << (5 & 31)) & 0xFFFFFFFF) + (($l0 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1117632; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
return ((ord($__astroPHP_M[$t1])) >> (($l0 & 7) & 31)) & 1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1248($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l2 + 8; $t1 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
do {
do {
do {
$t2 = ($l1 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l0; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l4 = ($l3 - (unpack('V', $__astroPHP_M, $t4)[1])) & 0xFFFFFFFF;
$t5 = $l2 + 12; $t6 = $l4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = ($l1 > $l4);
if ($t7) { break 2; }
$l1 = ($l3 - $l1) & 0xFFFFFFFF;
$t8 = $l1; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = (__s32((__s8_32(ord($__astroPHP_M[$t8])))) >= __s32(4294967232));
if ($t9) { break 3; }
f2957(1067128, 87, 1067172);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2957(1067060, 67, 1067096);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l2 + 28; $t11 = 7; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l2 + 20; $t13 = 7; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l2 + 24; $t15 = ($l2 + 12) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l2 + 16; $t17 = ($l2 + 8) & 0xFFFFFFFF; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
f2957(1059076, ($l2 + 16) & 0xFFFFFFFF, 1067112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t18 = $l0 + 8; $t19 = $l1; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1249($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
do {
$t0 = $l0 + 24; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l1 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ((unpack('V', $__astroPHP_M, $t0)[1]) >= $l1);
if ($t2) { break 1; }
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = ((((unpack('V', $__astroPHP_M, $t3)[1]) + (($l1 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967294) & 0xFFFFFFFF;
$t4 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = $l2; $t6 = (ord($__astroPHP_M[$t4])) | 2; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255);
$t7 = $l0 + 28; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = ((ord($__astroPHP_M[$t7])) === 1);
if ($t8) { break 1; }
$t9 = $l0 + 24; $t10 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
} while (false);
$t11 = $l0 + 28; $t12 = 257; if ($t11 < 0 || $t11 + 2 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1250($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = $l0 + 212; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = f2791(unpack('V', $__astroPHP_M, $t0)[1]);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 64; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l0 + 164) & 0xFFFFFFFF;
$l0 = unpack('V', $__astroPHP_M, $t3)[1];
$t5 = f1251($l0, ($l1 + $l0) & 0xFFFFFFFF);
f306($t4, $t5);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1251($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1073065, 40);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1252($l0) {
\AstroPHP\Internal\Budget::enter();
try {
f1278($l0);
$t0 = f1274($l0);
$t1 = f1273($l0, 150);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1253($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
$t0 = f621($l1);
$l2 = $t0;
$t1 = $l2 & 1;
if ($t1) { break 1; }
$t2 = $l0; $t3 = 4294967295; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
return;
} while (false);
do {
$t4 = (($l2 & 8421376) === 0);
if ($t4) { break 1; }
f1264($l0, $l1);
return;
} while (false);
$l2 = $l2 & 16777215;
$t5 = $l0 + 4; $t6 = $l2 >> (16 & 31); if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = ($l2 >> (8 & 31)) & 127; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l1 + 8; $t11 = ((unpack('V', $__astroPHP_M, $t9)[1]) + 2) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1254($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = 130;
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l2 === $l3);
if ($t2) { break 1; }
do {
do {
$t3 = $l2; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) === 62);
if ($t4) { break 1; }
$t5 = $l2; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = ((ord($__astroPHP_M[$t5])) !== 61);
if ($t6) { break 3; }
$l1 = 106;
$l3 = 1;
break 2;
} while (false);
$l4 = ($l2 + 1) & 0xFFFFFFFF;
$t7 = $l0 + 56; $t8 = $l4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l1 = 137;
$t9 = ($l4 === $l3);
if ($t9) { break 2; }
do {
$t10 = $l4; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = ((ord($__astroPHP_M[$t10])) === 62);
if ($t11) { break 1; }
$t12 = $l4; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = ((ord($__astroPHP_M[$t12])) !== 61);
if ($t13) { break 3; }
$l1 = 140;
$l3 = 2;
break 2;
} while (false);
$l4 = ($l2 + 2) & 0xFFFFFFFF;
$t14 = $l0 + 56; $t15 = $l4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$l1 = 138;
$t16 = ($l4 === $l3);
if ($t16) { break 2; }
$t17 = $l4; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$t18 = ((ord($__astroPHP_M[$t17])) !== 61);
if ($t18) { break 2; }
$l1 = 139;
$l3 = 3;
} while (false);
$t19 = $l0 + 56; $t20 = ($l2 + $l3) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1255($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = ((unpack('V', $__astroPHP_M, $t0)[1]) + 1) & 0xFFFFFFFF;
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
f1256(($l2 + 8) & 0xFFFFFFFF, $l1, $l3, ($l4 - $l3) & 0xFFFFFFFF);
do {
do {
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) !== 1);
if ($t3) { break 1; }
$t4 = $l2 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l0 + 56; $t6 = ((($l3 + (unpack('V', $__astroPHP_M, $t4)[1])) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$l0 = 160;
break 2;
} while (false);
$t7 = $l0 + 56; $t8 = $l4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 64; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l0 + 48; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = f515(unpack('V', $__astroPHP_M, $t9)[1], ($l4 - (unpack('V', $__astroPHP_M, $t10)[1])) & 0xFFFFFFFF);
f306(($l0 + 152) & 0xFFFFFFFF, $t11);
$l0 = 0;
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1256($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l4 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
f1407(($l4 + 8) & 0xFFFFFFFF, $l1, $l2, ($l2 + $l3) & 0xFFFFFFFF);
$l3 = 1;
do {
do {
$t0 = $l4 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = (unpack('V', $__astroPHP_M, $t0)[1]) & 1;
if ($t1) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t2 = $l4 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = f1468(unpack('V', $__astroPHP_M, $t2)[1], $l2);
$l2 = $t3;
} while (false);
$t4 = $l0 + 4; $t5 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = $l3; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1257($l0) {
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
$l8 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
do {
do {
do {
do {
$t0 = $l0 + 212; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = f2792(unpack('V', $__astroPHP_M, $t0)[1]);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = $l0 + 56; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l0 + 52; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = ($l2 === $l3);
if ($t5) { break 2; }
$t6 = $l2; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l4 = ord($__astroPHP_M[$t6]);
$t7 = ($l4 === 60);
if ($t7) { break 4; }
$t8 = ($l4 === 123);
if ($t8) { break 3; }
$t9 = $l0 + 60; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l5 = unpack('V', $__astroPHP_M, $t9)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
$t10 = ($l5 >= $l2);
if ($t10) { break 1; }
$l4 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = ($l2 + $l4) & 0xFFFFFFFF;
$t11 = ($l6 === $l3);
if ($t11) { break 2; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t12 = $l6; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l6 = ord($__astroPHP_M[$t12]);
$t13 = $l6 + 1081152; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = ((ord($__astroPHP_M[$t13])) === 0);
if ($t14) { continue 1; }
break;
}
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
break 3;
} while (false);
$t15 = $l0 + 56; $t16 = $l3; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
break 6;
} while (false);
$l7 = ($l2 + 32) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t17 = ($l4 === 32);
if ($t17) { break 3; }
$l6 = ($l2 + $l4) & 0xFFFFFFFF;
$l8 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = $l8;
$t18 = $l6; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l6 = ord($__astroPHP_M[$t18]);
$t19 = $l6 + 1081152; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$t20 = ((ord($__astroPHP_M[$t19])) === 0);
if ($t20) { continue 1; }
break;
}
$l4 = ($l8 + 4294967295) & 0xFFFFFFFF;
} while (false);
$t21 = $l0 + 56; $t22 = ($l2 + $l4) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l1 + 15; $t24 = $l6; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255);
$l4 = 167;
$t25 = ($l6 === 60);
if ($t25) { break 7; }
$t26 = ($l6 === 123);
if ($t26) { break 7; }
$t27 = f526($l0, ($l1 + 15) & 0xFFFFFFFF);
break 4;
} while (false);
$l2 = $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t28 = f1258($l0);
$l4 = $t28;
break 4;
} while (false);
$l4 = 0;
break 3;
} while (false);
$t29 = f514($l0);
$l4 = 109;
break 2;
} while (false);
$t30 = f514($l0);
$l4 = 107;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l4;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

