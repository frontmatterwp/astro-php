<?php
namespace AstroPHP\Internal\Generated;
function f958($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1076844, 48);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1074844, 45);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f959($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1078296, 44);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1074844, 45);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f960($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1074804, 40);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1074844, 45);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f961($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) + 4294967188) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } else { break 1; }
} while (false);
f1104(($l2 + 8) & 0xFFFFFFFF, $l1);
$l1 = 0;
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
break 3;
} while (false);
f1105(($l2 + 16) & 0xFFFFFFFF, $l1);
$l1 = 2;
$t3 = $l2 + 20; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
break 2;
} while (false);
f1106(($l2 + 24) & 0xFFFFFFFF, $l1);
$t4 = $l2 + 28; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l2 + 24; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l1 = ord($__astroPHP_M[$t5]);
} while (false);
$t6 = $l0; $t7 = $l1; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
$t8 = $l0 + 4; $t9 = $l3; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f962($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1076357, 40);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1076397, 14);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f963($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$l2 = 0;
do {
$t0 = $l0 + 552; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) !== 1);
if ($t1) { break 1; }
$t2 = $l0 + 296; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$t3 = (((((unpack('P', $__astroPHP_M, $t2)[1]) & 0xFFFFFFFF)) & 255) !== 99);
if ($t3) { break 1; }
$t4 = $l0 + 288; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l3 = unpack('P', $__astroPHP_M, $t4)[1];
f337($l0);
f323(($l1 + 8) & 0xFFFFFFFF, $l0);
$t5 = $l0 + 544; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l0 + 548; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = $l1 + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = f756(unpack('V', $__astroPHP_M, $t5)[1], ($l3 & 0xFFFFFFFF), unpack('V', $__astroPHP_M, $t6)[1], ord($__astroPHP_M[$t7]), unpack('V', $__astroPHP_M, $t8)[1]);
$l2 = $t9;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f964($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1078943, 4, 1078947, 49);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f965($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1078801, 4, 1078805, 81);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f966($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1075068, 4, 1075072, 79);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f967($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$t0 = $l5 + 56; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 48; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l0 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l5 + 60; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
while (true) {
\AstroPHP\Internal\Budget::tick();
f955(($l5 + 12) & 0xFFFFFFFF, $l0, $l3, $l2);
f717(($l5 + 48) & 0xFFFFFFFF, ($l5 + 12) & 0xFFFFFFFF);
$t7 = f334($l0, 100);
$t8 = $t7;
if ($t8) { continue 1; }
break;
}
do {
$t9 = ($l3 === 0);
if ($t9) { break 1; }
f807($l0);
} while (false);
$t10 = $l0 + 548; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l6 = unpack('V', $__astroPHP_M, $t10)[1];
do {
do {
do {
$t11 = $l0 + 544; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l7 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l7 + 8; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l3 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l3 + 16; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l0 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = ($l0 < 32);
if ($t14) { break 1; }
$l0 = (($l0 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t15 = $l3; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ($l0 < (unpack('V', $__astroPHP_M, $t15)[1]));
if ($t16) { break 1; }
$t17 = $l3 + 16; $t18 = $l0; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
break 2;
} while (false);
$t19 = f2853($l7, 4, 32);
$l0 = $t19;
$t20 = ($l0 === 0);
if ($t20) { break 2; }
} while (false);
$t21 = $l0 + 4; $t22 = $l6; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0; $t24 = $l1; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l5 + 48; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$t26 = $l0 + 8; $t27 = unpack('P', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$t28 = $l5 + 56; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$t29 = $l0 + 16; $t30 = unpack('P', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
$t31 = $l0 + 29; $t32 = $l4; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255);
$t33 = $l0 + 28; $t34 = $l2; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255);
$t35 = $l0 + 24; $t36 = 4294967295; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 64) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f968($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l0 = ord($__astroPHP_M[$t0]);
$t1 = ($l0 !== 10);
if ($t1) { break 1; }
$s0 = 2;
return $s0;
} while (false);
do {
do {
$t2 = ($l0 === 35);
if ($t2) { break 1; }
$t3 = ($l0 === 82);
if ($t3) { break 2; }
f2953(1063889, 40, 1065768);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$s0 = 0;
return $s0;
} while (false);
return 1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f969($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroPHP_G0 - 144) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
f346(($l3 + 64) & 0xFFFFFFFF, $l1);
f337($l1);
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l5 = ord($__astroPHP_M[$t1]);
do {
do {
do {
do {
$t2 = $l2 & 255;
if ($t2) { break 1; }
$t3 = f970($l5);
$t4 = $t3;
if ($t4) { break 2; }
} while (false);
f348($l1, ($l3 + 64) & 0xFFFFFFFF);
do {
$t5 = f949($l5);
$t6 = $t5;
if ($t6) { break 1; }
$t7 = f927($l5);
$t8 = ($t7 === 0);
if ($t8) { break 3; }
} while (false);
f316(($l3 + 16) & 0xFFFFFFFF, $l1);
$t9 = $l3 + 16; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = $l3 + 20; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
f971(($l3 + 8) & 0xFFFFFFFF, $l1, $l4, ord($__astroPHP_M[$t9]), unpack('V', $__astroPHP_M, $t10)[1]);
$l1 = 6;
$t11 = $l3 + 12; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l5 = unpack('V', $__astroPHP_M, $t11)[1];
break 3;
} while (false);
f972($l3, $l1, $l4, 1, 0);
$t12 = $l3 + 4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l5 = unpack('V', $__astroPHP_M, $t12)[1];
f376(($l3 + 64) & 0xFFFFFFFF);
$l1 = 32;
break 2;
} while (false);
do {
do {
do {
$l6 = (($l5 & 255) + 4294967195) & 0xFFFFFFFF;
$t13 = ($l6 > 28);
if ($t13) { break 1; }
$t14 = ((1 << ($l6 & 31)) & 0xFFFFFFFF) & 268435969;
if ($t14) { break 2; }
} while (false);
do {
do {
$t15 = $l2 & 255;
if ($t15) { break 1; }
$t16 = (($l5 & 255) !== 134);
if ($t16) { break 2; }
break 4;
} while (false);
$t17 = (($l5 & 255) !== 108);
if ($t17) { break 3; }
} while (false);
f337($l1);
f972(($l3 + 40) & 0xFFFFFFFF, $l1, $l4, 1, $l2);
$l1 = 32;
$t18 = $l3 + 44; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l5 = unpack('V', $__astroPHP_M, $t18)[1];
break 3;
} while (false);
f830(($l3 + 56) & 0xFFFFFFFF, $l1);
$t19 = $l3 + 56; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$t20 = $l3 + 60; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
f971(($l3 + 48) & 0xFFFFFFFF, $l1, $l4, ord($__astroPHP_M[$t19]), unpack('V', $__astroPHP_M, $t20)[1]);
$l1 = 6;
$t21 = $l3 + 52; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l5 = unpack('V', $__astroPHP_M, $t21)[1];
break 2;
} while (false);
f896(($l3 + 32) & 0xFFFFFFFF, $l1);
$t22 = $l3 + 36; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
f971(($l3 + 24) & 0xFFFFFFFF, $l1, $l4, 7, unpack('V', $__astroPHP_M, $t22)[1]);
$l1 = 6;
$t23 = $l3 + 28; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l5 = unpack('V', $__astroPHP_M, $t23)[1];
} while (false);
$t24 = $l0 + 4; $t25 = $l5; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0; $t27 = $l1; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255);
$__astroPHP_G0 = ($l3 + 144) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f970($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$l1 = 0;
do {
$l1 = $l0 & 255;
$t0 = ((($l1 + 4294967271) & 0xFFFFFFFF) >= 2);
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
$t1 = ((($l1 + 4294967188) & 0xFFFFFFFF) < 2);
if ($t1) { break 1; }
$t2 = ($l1 === 4);
if ($t2) { break 1; }
$s0 = (int)((((($l0 + 4294967291) & 0xFFFFFFFF) & 255) < 87));
return $s0;
} while (false);
return 1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f971($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l5 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
f807($l1);
$t0 = $l1 + 544; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l1 + 548; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
f816(($l5 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t0)[1], $l2, unpack('V', $__astroPHP_M, $t1)[1], $l3, $l4);
$t2 = $l5 + 8; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l1 = ord($__astroPHP_M[$t2]);
$t3 = $l5 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l0 + 4; $t5 = unpack('V', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = $l1; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
$__astroPHP_G0 = ($l5 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f972($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = f967($l1, $l2, $l3, 1, 0);
$l3 = $t0;
do {
$t1 = (($l4 & 255) === 0);
if ($t1) { break 1; }
$t2 = $l3 + 28; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = ((ord($__astroPHP_M[$t2])) === 0);
if ($t3) { break 1; }
$t4 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l3 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = f954(unpack('V', $__astroPHP_M, $t4)[1], unpack('V', $__astroPHP_M, $t5)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t6);
} while (false);
$t7 = $l0 + 4; $t8 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0; $t10 = 32; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f973($l0, $l1, $l2, $l3) {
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
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l4 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l1 + 553; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l5 = ord($__astroPHP_M[$t0]);
$t1 = $l2 + 16; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l6 = ord($__astroPHP_M[$t1]);
$l7 = ($l5 & 4294967289) | (($l6 << (2 & 31)) & 0xFFFFFFFF);
$t2 = $l1 + 553; $t3 = $l7; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255);
$t4 = $l2 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l8 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l9 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l10 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l2 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l11 = unpack('V', $__astroPHP_M, $t7)[1];
do {
do {
do {
$t8 = $l1 + 296; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l12 = ord($__astroPHP_M[$t8]);
$t9 = ($l12 !== 109);
if ($t9) { break 1; }
$t10 = f974($l1);
$l7 = $t10;
break 2;
} while (false);
$t11 = $l1 + 553; $t12 = $l7 & 125; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255);
f942(($l4 + 16) & 0xFFFFFFFF, $l1, $l3);
$t13 = $l4 + 16; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l2 = ord($__astroPHP_M[$t13]);
$t14 = $l4 + 20; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l3 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l1 + 553; $t16 = $l7; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
$t17 = $l4 + 28; $t18 = $l3; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l4 + 24; $t20 = $l2; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
f2577(($l4 + 8) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$t21 = $l1 + 544; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = $l4 + 8; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l13 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l4 + 12; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l14 = unpack('V', $__astroPHP_M, $t23)[1];
f816($l4, unpack('V', $__astroPHP_M, $t21)[1], $l13, $l14, $l2, $l3);
$t24 = $l4 + 4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l15 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l1 + 544; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l7 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l4 + 44; $t27 = $l7; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l4 + 40; $t29 = 0; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l4 + 32; $t31 = 4; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
do {
do {
$t32 = $l7 + 8; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l3 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l3 + 16; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l2 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = ($l2 < 8);
if ($t34) { break 1; }
$l2 = (($l2 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t35 = $l3; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = ($l2 < (unpack('V', $__astroPHP_M, $t35)[1]));
if ($t36) { break 1; }
$t37 = $l3 + 16; $t38 = $l2; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
break 2;
} while (false);
$t39 = f2853($l7, 4, 8);
$l2 = $t39;
$t40 = ($l2 === 0);
if ($t40) { break 3; }
} while (false);
$t41 = $l2 + 4; $t42 = $l15; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2; $t44 = 6; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l4 + 60; $t46 = $l7; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l4 + 52; $t48 = 4294967297; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
__st64($__astroPHP_M, $t47, $t48);
$t49 = $l4 + 48; $t50 = $l2; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = f813($l7, $l13, $l14, ($l4 + 32) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
$l7 = $t51;
} while (false);
$t52 = $l1 + 553; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$t53 = $l1 + 553; $t54 = ((ord($__astroPHP_M[$t52])) & 249) | ($l5 & 6); if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255);
$t55 = $l1 + 548; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l5 = unpack('V', $__astroPHP_M, $t55)[1];
do {
do {
$t56 = $l1 + 544; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l3 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = $l3 + 8; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l2 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = $l2 + 16; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l1 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = ($l1 < 36);
if ($t59) { break 1; }
$l1 = (($l1 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t60 = $l2; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = ($l1 < (unpack('V', $__astroPHP_M, $t60)[1]));
if ($t61) { break 1; }
$t62 = $l2 + 16; $t63 = $l1; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
break 2;
} while (false);
$t64 = f2853($l3, 4, 36);
$l1 = $t64;
$t65 = ($l1 === 0);
if ($t65) { break 2; }
} while (false);
$t66 = $l1 + 34; $t67 = 0; if ($t66 < 0 || $t66 + 2 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255);
$t68 = $l1 + 33; $t69 = $l6; if ($t68 < 0 || $t68 + 1 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255);
$t70 = $l1 + 24; $t71 = 4294967295; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
__st64($__astroPHP_M, $t70, $t71);
$t72 = $l1 + 20; $t73 = $l7; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l1 + 16; $t75 = $l9; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l1 + 12; $t77 = $l10; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l1 + 8; $t79 = $l11; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l1 + 4; $t81 = $l5; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l1; $t83 = $l8; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l1 + 32; $t85 = (int)(($l12 !== 109)); if ($t84 < 0 || $t84 + 1 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255);
$t86 = $l0 + 4; $t87 = $l1; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255); $__astroPHP_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroPHP_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroPHP_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l0; $t89 = 11; if ($t88 < 0 || $t88 + 1 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255);
$__astroPHP_G0 = ($l4 + 64) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f974($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l3 = unpack('P', $__astroPHP_M, $t0)[1];
f283($l0, 109);
$t1 = $l0 + 553; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l2 = ord($__astroPHP_M[$t1]);
$t2 = $l0 + 553; $t3 = ($l2 & 119) | 8; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255);
f1150($l1, $l0);
$t4 = $l0 + 553; $t5 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
$l2 = ($l3 & 0xFFFFFFFF);
f284($l0, 132, $l2, ((__shru64($l3, 32)) & 0xFFFFFFFF));
$t6 = $l0 + 544; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l0 + 548; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = f813(unpack('V', $__astroPHP_M, $t6)[1], $l2, unpack('V', $__astroPHP_M, $t7)[1], $l1, ($l1 + 16) & 0xFFFFFFFF);
$l0 = $t8;
$__astroPHP_G0 = ($l1 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f975($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1074596, 42);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1074638, 33);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f976($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l8 = unpack('P', $__astroPHP_M, $t0)[1];
$t1 = f334($l1, 39);
$l3 = $t1;
$t2 = $l1 + 553; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l4 = ord($__astroPHP_M[$t2]);
$t3 = $l1 + 553; $t4 = (($l3) ? 4 : 0) | $l4; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255);
f977(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l5 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l5 === 0);
if ($t6) { break 1; }
$t7 = $l1 + 543; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = (((((ord($__astroPHP_M[$t7])) + 4294967291) & 0xFFFFFFFF) & 255) >= 2);
if ($t8) { break 1; }
$t9 = $l5 + 12; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = ((unpack('V', $__astroPHP_M, $t9)[1]) !== 1);
if ($t10) { break 1; }
$t11 = $l2 + 12; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l6 = ($l5 + 8) & 0xFFFFFFFF;
$t12 = ord($__astroPHP_M[$t11]);
$t13 = f978($l6, 1065784);
$t14 = $t13 + 36; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = ($t12 | ((int)(((ord($__astroPHP_M[$t14])) !== 255)))) & 1;
if ($t15) { break 1; }
$t16 = f978($l6, 1065800);
$l6 = $t16;
$t17 = $l6 + 8; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l6 + 12; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = f979(unpack('V', $__astroPHP_M, $t17)[1], unpack('V', $__astroPHP_M, $t18)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t19);
} while (false);
f980(($l2 + 16) & 0xFFFFFFFF, $l1, 4, 2);
$t20 = $l2 + 44; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l6 = unpack('V', $__astroPHP_M, $t20)[1];
do {
$t21 = $l2 + 16; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = (((unpack('V', $__astroPHP_M, $t21)[1]) & 1) === 0);
if ($t22) { break 1; }
$t23 = $l2 + 20; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l2 + 24; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = f981(unpack('V', $__astroPHP_M, $t23)[1], unpack('V', $__astroPHP_M, $t24)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t25);
} while (false);
$l7 = $l4 & 4;
$l4 = 0;
do {
$t26 = $l1 + 552; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$t27 = ((ord($__astroPHP_M[$t26])) !== 1);
if ($t27) { break 1; }
$t28 = f982($l1);
$l4 = $t28;
} while (false);
$t29 = $l1 + 553; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$t30 = $l1 + 553; $t31 = ((ord($__astroPHP_M[$t29])) & 251) | $l7; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255);
do {
$t32 = $l1 + 296; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$t33 = (((unpack('P', $__astroPHP_M, $t32)[1]) & 256) === 0);
if ($t33) { break 1; }
$t34 = $l1 + 288; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$l9 = unpack('P', $__astroPHP_M, $t34)[1];
$t35 = f975(($l9 & 0xFFFFFFFF), ((__shru64($l9, 32)) & 0xFFFFFFFF));
f306(($l1 + 320) & 0xFFFFFFFF, $t35);
} while (false);
f283($l1, 148);
$t36 = $l0 + 16; $t37 = $l3; if ($t36 < 0 || $t36 + 1 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255);
$t38 = $l0 + 8; $t39 = $l4; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0; $t41 = $l6; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l0 + 4; $t43 = $l5; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l0 + 12; $t45 = $l8; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f977($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l3 = 0;
$l4 = 0;
do {
do {
$t0 = $l1 + 552; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) !== 1);
if ($t1) { break 1; }
$l4 = 0;
$l3 = 0;
$t2 = $l1 + 296; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$t3 = (((((unpack('P', $__astroPHP_M, $t2)[1]) & 0xFFFFFFFF)) & 255) !== 107);
if ($t3) { break 1; }
$t4 = $l1 + 288; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l10 = unpack('P', $__astroPHP_M, $t4)[1];
f283($l1, 107);
$l5 = ($l10 & 0xFFFFFFFF);
f324(($l2 + 8) & 0xFFFFFFFF, $l1, 130, 100, $l5, ((__shru64($l10, 32)) & 0xFFFFFFFF));
$t5 = $l2 + 24; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l2 + 16; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l10 = unpack('P', $__astroPHP_M, $t6)[1];
$t7 = $l2 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l6 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l2 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l7 = unpack('V', $__astroPHP_M, $t8)[1];
f283($l1, 130);
$t9 = $l1 + 548; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l8 = unpack('V', $__astroPHP_M, $t9)[1];
do {
$t10 = $l6;
if ($t10) { break 1; }
$t11 = f1208($l5, $l8);
f306(($l1 + 320) & 0xFFFFFFFF, $t11);
} while (false);
do {
do {
$t12 = $l1 + 544; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l9 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l9 + 8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l1 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l1 + 16; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l3 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = ($l3 < 28);
if ($t15) { break 1; }
$l3 = (($l3 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t16 = $l1; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = ($l3 < (unpack('V', $__astroPHP_M, $t16)[1]));
if ($t17) { break 1; }
$t18 = $l1 + 16; $t19 = $l3; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
break 2;
} while (false);
$t20 = f2853($l9, 4, 28);
$l3 = $t20;
$t21 = ($l3 === 0);
if ($t21) { break 3; }
} while (false);
$t22 = $l3 + 24; $t23 = 4294967295; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l3 + 16; $t25 = $l10; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l3 + 12; $t27 = $l6; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l3 + 8; $t29 = $l7; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l3 + 4; $t31 = $l8; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l3; $t33 = $l5; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
} while (false);
$t34 = $l0 + 4; $t35 = $l4; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255);
$t36 = $l0; $t37 = $l3; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f978($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f2604(($l2 + 8) & 0xFFFFFFFF, $l0);
do {
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = unpack('V', $__astroPHP_M, $t0)[1];
if ($t1) { break 1; }
f2967(0, 0, $l1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l0 = unpack('V', $__astroPHP_M, $t2)[1];
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f979($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1075398, 4, 1075402, 110);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f980($l0, $l1, $l2, $l3) {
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
$l10 = 0;
$l4 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l10 = unpack('P', $__astroPHP_M, $t0)[1];
f283($l1, 110);
$l5 = ((__shru64($l10, 32)) & 0xFFFFFFFF);
$l6 = ($l10 & 0xFFFFFFFF);
$l7 = 0;
do {
$t1 = $l1 + 552; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) !== 1);
if ($t2) { break 1; }
$t3 = $l1 + 296; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) !== 31);
if ($t4) { break 1; }
f1230(($l4 + 4) & 0xFFFFFFFF, $l1);
f352($l1, 100);
$l7 = 1;
} while (false);
f1376(($l4 + 28) & 0xFFFFFFFF, $l1, $l2, $l6, $l5);
$t5 = $l4 + 44; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l5 = unpack('V', $__astroPHP_M, $t5)[1];
f283($l1, 133);
$t6 = $l1 + 548; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l8 = unpack('V', $__astroPHP_M, $t6)[1];
do {
do {
$t7 = $l1 + 544; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l9 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l9 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l2 + 16; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l1 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l1 < 36);
if ($t10) { break 1; }
$l1 = (($l1 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t11 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ($l1 < (unpack('V', $__astroPHP_M, $t11)[1]));
if ($t12) { break 1; }
$t13 = $l2 + 16; $t14 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
break 2;
} while (false);
$t15 = f2853($l9, 4, 36);
$l1 = $t15;
$t16 = $l1;
if ($t16) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t17 = $l1 + 4; $t18 = $l8; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l1; $t20 = $l6; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l4 + 28; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l1 + 8; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l4 + 36; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = $l1 + 16; $t26 = unpack('P', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$t27 = $l1 + 32; $t28 = $l3; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255);
$t29 = $l1 + 28; $t30 = 4294967295; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l1 + 24; $t32 = $l5; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l0; $t34 = $l7; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l4 + 4; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$t36 = $l0 + 4; $t37 = unpack('P', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
$t38 = $l4 + 12; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$t39 = $l0 + 12; $t40 = unpack('P', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$t41 = $l4 + 20; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$t42 = $l0 + 20; $t43 = unpack('P', $__astroPHP_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
$t44 = $l0 + 28; $t45 = $l1; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f981($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1076578, 4, 1076582, 49);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1076631, 76);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f982($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$l2 = 0;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = (((((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF)) & 255) !== 99);
if ($t1) { break 1; }
$t2 = $l0 + 288; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l3 = unpack('P', $__astroPHP_M, $t2)[1];
f1167(($l1 + 8) & 0xFFFFFFFF, $l0);
$t3 = $l0 + 544; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l0 + 548; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = f756(unpack('V', $__astroPHP_M, $t3)[1], ($l3 & 0xFFFFFFFF), unpack('V', $__astroPHP_M, $t4)[1], ord($__astroPHP_M[$t5]), unpack('V', $__astroPHP_M, $t6)[1]);
$l2 = $t7;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f983($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l1 = 1;
do {
do {
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l2 = ord($__astroPHP_M[$t0]);
$t1 = ($l2 + 4294967189) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 2; } else { break 1; }
} while (false);
$t2 = ($l2 !== 39);
if ($t2) { break 2; }
} while (false);
$t3 = f345($l0);
$l1 = $t3 & 255;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f984($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
f976(($l3 + 12) & 0xFFFFFFFF, $l1);
f973($l3, $l1, ($l3 + 12) & 0xFFFFFFFF, $l2);
$t0 = $l3; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l1 = ord($__astroPHP_M[$t0]);
$t1 = $l3 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l0 + 4; $t3 = unpack('V', $__astroPHP_M, $t1)[1]; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0; $t5 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f985($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$l1 = 0;
do {
do {
do {
$l1 = $l0 & 255;
$l0 = ($l1 + 4294967240) & 0xFFFFFFFF;
$t0 = ($l0 > 31);
if ($t0) { break 1; }
$t1 = ((1 << ($l0 & 31)) & 0xFFFFFFFF) & 4034921217;
if ($t1) { break 2; }
} while (false);
$l0 = 0;
do {
$t2 = ($l1 + 4294967286) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 3; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 2; } else { break 1; }
} while (false);
do {
$t3 = ($l1 + 4294967250) & 0xFFFFFFFF;
if ($t3 === 0) { break 2; } elseif ($t3 === 1) { break 3; } elseif ($t3 === 2) { break 3; } elseif ($t3 === 3) { break 2; } else { break 1; }
} while (false);
$t4 = ($l1 === 18);
if ($t4) { break 1; }
$t5 = ($l1 === 39);
if ($t5) { break 1; }
$t6 = ($l1 !== 25);
if ($t6) { break 2; }
} while (false);
$l0 = 1;
} while (false);
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f986($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroPHP_G0 - 128) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l3 + 12; $t2 = $l4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
do {
do {
do {
$l5 = ($l1 + 236) & 0xFFFFFFFF;
$t3 = f2620($l5, ($l3 + 12) & 0xFFFFFFFF);
$t4 = $t3;
if ($t4) { break 1; }
f374(($l3 + 16) & 0xFFFFFFFF, $l1);
f976(($l3 + 108) & 0xFFFFFFFF, $l1);
do {
$t5 = $l1 + 296; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = ((ord($__astroPHP_M[$t5])) < 2);
if ($t6) { break 1; }
$t7 = $l1 + 312; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = unpack('V', $__astroPHP_M, $t7)[1];
if ($t8) { break 1; }
$t9 = $l3 + 116; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l6 = unpack('V', $__astroPHP_M, $t9)[1];
f973($l3, $l1, ($l3 + 108) & 0xFFFFFFFF, $l2);
$t10 = $l3 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l7 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l2;
if ($t11) { break 3; }
$t12 = ($l6 === 0);
if ($t12) { break 3; }
$t13 = $l1 + 296; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = ((ord($__astroPHP_M[$t13])) === 99);
if ($t14) { break 3; }
f987($l5, $l4);
f348($l1, ($l3 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
f987($l5, $l4);
f348($l1, ($l3 + 16) & 0xFFFFFFFF);
} while (false);
$l1 = 255;
$l7 = 0;
break 2;
} while (false);
f376(($l3 + 16) & 0xFFFFFFFF);
$l1 = 11;
} while (false);
$t15 = $l0 + 4; $t16 = $l7; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; $t18 = $l1; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255);
$__astroPHP_G0 = ($l3 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f987($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f2691($l0, $l1);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f988($l0, $l1, $l2, $l3, $l4) {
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
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l5 = ($__astroPHP_G0 - 144) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
f337($l0);
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
f2604(($l5 + 16) & 0xFFFFFFFF, $l4);
$t1 = $l5 + 20; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ((unpack('V', $__astroPHP_M, $t1)[1]) === 0);
if ($t2) { break 1; }
$t3 = $l5 + 16; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l6 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l6 === 0);
if ($t4) { break 1; }
$t5 = $l6; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
} while (false);
$l7 = 0;
$t6 = $l0 + 296; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l6 = ord($__astroPHP_M[$t6]);
$t7 = f353($l6);
$l8 = $t7;
$l9 = 0;
do {
$t8 = ($l6 === 80);
if ($t8) { break 1; }
$l9 = 0;
$t9 = ($l8 === 0);
if ($t9) { break 1; }
f891(($l5 + 24) & 0xFFFFFFFF, $l0);
$t10 = $l5 + 32; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l9 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l5 + 24; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$l20 = unpack('P', $__astroPHP_M, $t11)[1];
} while (false);
do {
$t12 = $l0 + 552; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = ((ord($__astroPHP_M[$t12])) !== 1);
if ($t13) { break 1; }
f977(($l5 + 8) & 0xFFFFFFFF, $l0);
$t14 = $l5 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l7 = unpack('V', $__astroPHP_M, $t14)[1];
} while (false);
f989(($l5 + 56) & 0xFFFFFFFF, $l0);
$t15 = $l5 + 92; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l10 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l5 + 88; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l11 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l5 + 84; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l12 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l5 + 80; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l6 = unpack('V', $__astroPHP_M, $t18)[1];
do {
do {
do {
$t19 = $l5 + 56; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l8 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = ($l8 === 0);
if ($t20) { break 1; }
$t21 = $l5 + 96; $t22 = $l8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$l8 = ($l5 + 60) & 0xFFFFFFFF;
$t23 = $l8; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$l21 = unpack('P', $__astroPHP_M, $t23)[1];
$t24 = $l5 + 100; $t25 = $l21; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l8 + 8; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = $l5 + 108; $t28 = unpack('V', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = ($l21 & 0xFFFFFFFF);
if ($t29) { break 2; }
} while (false);
$l13 = 0;
$l14 = 255;
$l15 = 0;
break 2;
} while (false);
f722(($l5 + 112) & 0xFFFFFFFF, ($l5 + 96) & 0xFFFFFFFF, 0);
$t30 = $l5 + 128; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l15 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l5 + 124; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l13 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l5 + 120; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$l14 = ord($__astroPHP_M[$t32]);
$t33 = $l5 + 96; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l8 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = $l5 + 100; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l16 = __mul32((unpack('V', $__astroPHP_M, $t34)[1]), 24);
$l17 = ($l8 + $l16) & 0xFFFFFFFF;
$t35 = $l5 + 140; $t36 = $l17; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$l18 = ($l0 + 320) & 0xFFFFFFFF;
$l19 = ($l8 + 24) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t37 = ($l16 === 0);
if ($t37) { break 1; }
$t38 = $l8 + 8; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$t39 = ((ord($__astroPHP_M[$t38])) !== 255);
if ($t39) { break 2; }
$l17 = $l19;
} while (false);
$t40 = $l5 + 136; $t41 = $l17; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
f493(($l5 + 136) & 0xFFFFFFFF);
break 3;
} while (false);
$t42 = $l8; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = $l8 + 4; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = f990(unpack('V', $__astroPHP_M, $t42)[1], unpack('V', $__astroPHP_M, $t43)[1]);
f306($l18, $t44);
$l16 = ($l16 + 4294967272) & 0xFFFFFFFF;
$l19 = ($l19 + 24) & 0xFFFFFFFF;
$l8 = ($l8 + 24) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t45 = f991($l0);
$l16 = $t45;
f483($l0, $l3, 65, 1);
$t46 = $l0 + 544; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l17 = unpack('V', $__astroPHP_M, $t46)[1];
do {
$t47 = $l6;
if ($t47) { break 1; }
$l12 = 0;
$l6 = 4;
$l11 = 0;
$l10 = $l17;
} while (false);
$t48 = $l0 + 548; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l19 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = $l3 + 16; if ($t49 < 0 || $t49 + 2 > $__astroPHP_N) __oob($t49);
$l3 = (ord($__astroPHP_M[$t49]) | (ord($__astroPHP_M[$t49 + 1]) << 8));
do {
do {
do {
$t50 = $l17 + 8; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l8 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = $l8 + 16; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l0 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = ($l0 < 100);
if ($t52) { break 1; }
$l0 = (($l0 + 4294967196) & 0xFFFFFFFF) & 4294967292;
$t53 = $l8; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = ($l0 < (unpack('V', $__astroPHP_M, $t53)[1]));
if ($t54) { break 1; }
$t55 = $l8 + 16; $t56 = $l0; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
break 2;
} while (false);
$t57 = f2853($l17, 4, 100);
$l0 = $t57;
$t58 = ($l0 === 0);
if ($t58) { break 2; }
} while (false);
$t59 = $l0 + 4; $t60 = $l19; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l0; $t62 = $l1; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l4; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
$t64 = $l0 + 8; $t65 = unpack('P', $__astroPHP_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
__st64($__astroPHP_M, $t64, $t65);
$t66 = $l4 + 8; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
$t67 = $l0 + 16; $t68 = unpack('P', $__astroPHP_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
__st64($__astroPHP_M, $t67, $t68);
$t69 = $l0 + 32; $t70 = $l9; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l0 + 24; $t72 = $l20; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
__st64($__astroPHP_M, $t71, $t72);
$t73 = $l5 + 36; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
$t74 = $l0 + 36; $t75 = unpack('P', $__astroPHP_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
__st64($__astroPHP_M, $t74, $t75);
$t76 = $l5 + 44; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
$t77 = $l0 + 44; $t78 = unpack('P', $__astroPHP_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
__st64($__astroPHP_M, $t77, $t78);
$t79 = $l0 + 98; $t80 = $l3 & 1; if ($t79 < 0 || $t79 + 1 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255);
$t81 = $l0 + 97; $t82 = ($l3 >> (6 & 31)) & 1; if ($t81 < 0 || $t81 + 1 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255);
$t83 = $l0 + 96; $t84 = $l2; if ($t83 < 0 || $t83 + 1 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255);
$t85 = $l0 + 88; $t86 = 4294967295; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
__st64($__astroPHP_M, $t85, $t86);
$t87 = $l0 + 84; $t88 = $l16; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255); $__astroPHP_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroPHP_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroPHP_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l0 + 80; $t90 = $l10; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l0 + 76; $t92 = $l11; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l0 + 72; $t94 = $l12; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l0 + 68; $t96 = $l6; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l0 + 64; $t98 = $l15; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroPHP_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroPHP_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l0 + 60; $t100 = $l13; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l0 + 56; $t102 = $l14; if ($t101 < 0 || $t101 + 1 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255);
$t103 = $l0 + 52; $t104 = $l7; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255); $__astroPHP_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroPHP_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroPHP_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 144) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

