<?php
namespace AstroPHP\Internal\Generated;
function f375($l0) {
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
$l1 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
$t1 = f783($l0);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 288; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l6 = unpack('P', $__astroPHP_M, $t3)[1];
f283($l0, 107);
f322(($l1 + 8) & 0xFFFFFFFF, $l0, 130, 100, ($l6 & 0xFFFFFFFF), ((__shru64($l6, 32)) & 0xFFFFFFFF));
$t4 = $l1 + 16; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l6 = unpack('P', $__astroPHP_M, $t4)[1];
$t5 = $l1 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l1 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l4 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = f787($l0);
$t8 = (($t7 & 255) === 106);
if ($t8) { break 1; }
$t9 = f785($l0);
f283($l0, 130);
$t10 = f1211($l0);
$t11 = ($t10 === 0);
if ($t11) { break 1; }
$t12 = $l0 + 548; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l5 = unpack('V', $__astroPHP_M, $t12)[1];
do {
$t13 = $l3;
if ($t13) { break 1; }
$t14 = f1203($l2, $l5);
f306(($l0 + 320) & 0xFFFFFFFF, $t14);
} while (false);
$t15 = $l0 + 544; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l0 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l1 + 16; $t17 = $l6; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l1 + 12; $t19 = $l3; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l1 + 8; $t21 = $l4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = f821($l0, $l2, $l5, ($l1 + 8) & 0xFFFFFFFF);
$l0 = $t22;
break 2;
} while (false);
$t23 = f245($l0);
$l0 = $t23;
} while (false);
$__astroPHP_G0 = ($l1 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f376($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = $l0 + 16; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = (__s32((unpack('V', $__astroPHP_M, $t0)[1])) < __s32(2147483650));
if ($t1) { break 1; }
f545(($l0 + 16) & 0xFFFFFFFF);
} while (false);
f542(($l0 + 64) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f377($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f374(($l2 + 16) & 0xFFFFFFFF, $l1);
$t0 = $l1 + 553; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l3 = ord($__astroPHP_M[$t0]);
f378(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
do {
$t1 = $l1 + 312; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ((unpack('V', $__astroPHP_M, $t1)[1]) === 0);
if ($t2) { break 1; }
$t3 = $l1 + 553; $t4 = $l3; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255);
f348($l1, ($l2 + 16) & 0xFFFFFFFF);
$l1 = 254;
break 2;
} while (false);
$t5 = $l2 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l1 = ord($__astroPHP_M[$t6]);
f376(($l2 + 16) & 0xFFFFFFFF);
} while (false);
$t7 = $l0 + 4; $t8 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0; $t10 = $l1; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255);
$__astroPHP_G0 = ($l2 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f378($l0, $l1) {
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
$t0 = f334($l1, 19);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = $l1 + 553; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l3 = ord($__astroPHP_M[$t2]);
$t3 = $l1 + 553; $t4 = $l3 | 32; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255);
f323(($l2 + 8) & 0xFFFFFFFF, $l1);
$t5 = $l2 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l5 = ord($__astroPHP_M[$t6]);
$t7 = $l1 + 553; $t8 = $l3; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255);
$t9 = $l3 & 32;
if ($t9) { break 2; }
$t10 = $l1 + 296; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = ((ord($__astroPHP_M[$t10])) !== 126);
if ($t11) { break 2; }
} while (false);
f243($l1);
$l5 = 255;
} while (false);
$t12 = $l0 + 4; $t13 = $l4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; $t15 = $l5; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f379($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 128) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f374(($l2 + 16) & 0xFFFFFFFF, $l1);
$t0 = $l1 + 553; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l3 = ord($__astroPHP_M[$t0]);
f380(($l2 + 96) & 0xFFFFFFFF, $l1);
do {
do {
$t1 = f381(($l2 + 104) & 0xFFFFFFFF, 1064780);
$t2 = ($t1 === 0);
if ($t2) { break 1; }
$l4 = 5;
$t3 = f382($l1, ($l2 + 96) & 0xFFFFFFFF);
$l5 = $t3;
break 2;
} while (false);
f250(($l2 + 8) & 0xFFFFFFFF, $l1);
$t4 = $l2 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l5 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l4 = ord($__astroPHP_M[$t5]);
} while (false);
do {
do {
$t6 = $l1 + 312; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ((unpack('V', $__astroPHP_M, $t6)[1]) === 0);
if ($t7) { break 1; }
$t8 = $l1 + 553; $t9 = $l3; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255);
f348($l1, ($l2 + 16) & 0xFFFFFFFF);
$l4 = 255;
break 2;
} while (false);
f376(($l2 + 16) & 0xFFFFFFFF);
} while (false);
$t10 = $l0 + 4; $t11 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0; $t13 = $l4; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255);
$__astroPHP_G0 = ($l2 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f380($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = (((((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF)) & 255) === 160);
if ($t1) { break 1; }
f263($l0, $l1);
break 2;
} while (false);
$t2 = $l1 + 288; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l5 = unpack('P', $__astroPHP_M, $t2)[1];
$t3 = $l1 + 304; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
f775(($l2 + 8) & 0xFFFFFFFF, $l1);
$t4 = $l1 + 299; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l4 = ord($__astroPHP_M[$t4]);
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l6 = unpack('P', $__astroPHP_M, $t5)[1];
f337($l1);
$t6 = $l0 + 28; $t7 = $l4; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
$t8 = $l0 + 24; $t9 = 4294967295; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l1 = ($l5 & 0xFFFFFFFF);
$t10 = $l0 + 20; $t11 = ((((__shru64($l5, 32)) & 0xFFFFFFFF)) - $l1) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 16; $t13 = ($l3 + $l1) & 0xFFFFFFFF; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 8; $t15 = $l6; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l0; $t17 = $l5; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f381($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l0; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = $l2; $t2 = unpack('P', $__astroPHP_M, $t0)[1]; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
__st64($__astroPHP_M, $t1, $t2);
$t3 = $l1; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$t4 = $l2 + 8; $t5 = unpack('P', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
$t6 = f693($l2, ($l2 + 8) & 0xFFFFFFFF);
$l0 = $t6;
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f382($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l0 + 544; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l3 + 16; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l0 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l0 < 32);
if ($t3) { break 1; }
$l0 = (($l0 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t4 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ($l0 < (unpack('V', $__astroPHP_M, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l3 + 16; $t7 = $l0; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
break 2;
} while (false);
$t8 = f2853($l2, 4, 32);
$l0 = $t8;
$t9 = $l0;
if ($t9) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l1 + 24; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$t11 = $l0 + 24; $t12 = unpack('P', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$t13 = $l1 + 16; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l0 + 16; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l1 + 8; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l0 + 8; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = $l1; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l0; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f383($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f374($l2, $l1);
$t0 = $l1 + 553; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l3 = ord($__astroPHP_M[$t0]);
f384(($l2 + 80) & 0xFFFFFFFF, $l1);
do {
do {
$t1 = $l1 + 312; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ((unpack('V', $__astroPHP_M, $t1)[1]) === 0);
if ($t2) { break 1; }
$t3 = $l1 + 553; $t4 = $l3; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255);
f348($l1, $l2);
$t5 = $l0; $t6 = 2; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255);
break 2;
} while (false);
$t7 = $l2 + 88; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = $l0 + 8; $t9 = unpack('P', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = $l2 + 80; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$t11 = $l0; $t12 = unpack('P', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
f376($l2);
} while (false);
$__astroPHP_G0 = ($l2 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f384($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 31);
if ($t1) { break 1; }
f864(($l2 + 8) & 0xFFFFFFFF, $l1);
$t2 = f423($l1, ($l2 + 8) & 0xFFFFFFFF);
$t3 = $l0 + 4; $t4 = $t2; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$l3 = 0;
break 2;
} while (false);
f1188(($l0 + 4) & 0xFFFFFFFF, $l1);
$l3 = 1;
} while (false);
$t5 = $l0; $t6 = $l3; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255);
do {
do {
do {
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l4 = unpack('P', $__astroPHP_M, $t7)[1];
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
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f385($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f374(($l2 + 16) & 0xFFFFFFFF, $l1);
$t0 = $l1 + 553; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l3 = ord($__astroPHP_M[$t0]);
f386(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
do {
$t1 = $l1 + 312; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ((unpack('V', $__astroPHP_M, $t1)[1]) === 0);
if ($t2) { break 1; }
$t3 = $l1 + 553; $t4 = $l3; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255);
f348($l1, ($l2 + 16) & 0xFFFFFFFF);
$l1 = 255;
break 2;
} while (false);
$t5 = $l2 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l1 = ord($__astroPHP_M[$t6]);
f376(($l2 + 16) & 0xFFFFFFFF);
} while (false);
$t7 = $l0 + 4; $t8 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0; $t10 = $l1; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255);
$__astroPHP_G0 = ($l2 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f386($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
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
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l4 = ord($__astroPHP_M[$t1]);
$t2 = ($l4 + 4294967233) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 12; } elseif ($t2 === 2) { break 12; } elseif ($t2 === 3) { break 12; } elseif ($t2 === 4) { break 3; } elseif ($t2 === 5) { break 4; } elseif ($t2 === 6) { break 12; } elseif ($t2 === 7) { break 5; } elseif ($t2 === 8) { break 6; } elseif ($t2 === 9) { break 12; } elseif ($t2 === 10) { break 7; } elseif ($t2 === 11) { break 12; } elseif ($t2 === 12) { break 12; } elseif ($t2 === 13) { break 8; } elseif ($t2 === 14) { break 12; } elseif ($t2 === 15) { break 9; } else { break 1; }
} while (false);
do {
do {
$t3 = ($l4 + 4294967243) & 0xFFFFFFFF;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 2; } else { break 11; }
} while (false);
f337($l1);
$t4 = $l1 + 548; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l5 = unpack('V', $__astroPHP_M, $t4)[1];
do {
do {
$t5 = $l1 + 544; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l6 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l6 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l7 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l7 + 16; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l4 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = ($l4 < 12);
if ($t8) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t9 = $l7; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = ($l4 < (unpack('V', $__astroPHP_M, $t9)[1]));
if ($t10) { break 1; }
$t11 = $l7 + 16; $t12 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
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
$t15 = $l1 + 548; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l5 = unpack('V', $__astroPHP_M, $t15)[1];
do {
do {
$t16 = $l1 + 544; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l6 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l6 + 8; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l7 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l7 + 16; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l4 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = ($l4 < 12);
if ($t19) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t20 = $l7; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = ($l4 < (unpack('V', $__astroPHP_M, $t20)[1]));
if ($t21) { break 1; }
$t22 = $l7 + 16; $t23 = $l4; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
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
$t26 = $l1 + 548; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l5 = unpack('V', $__astroPHP_M, $t26)[1];
do {
$t27 = $l1 + 544; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l6 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l6 + 8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l7 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l7 + 16; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l4 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = ($l4 < 12);
if ($t30) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t31 = $l7; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = ($l4 < (unpack('V', $__astroPHP_M, $t31)[1]));
if ($t32) { break 1; }
$t33 = $l7 + 16; $t34 = $l4; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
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
$t37 = $l1 + 548; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l5 = unpack('V', $__astroPHP_M, $t37)[1];
do {
do {
$t38 = $l1 + 544; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l6 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = $l6 + 8; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l7 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l7 + 16; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l4 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = ($l4 < 12);
if ($t41) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t42 = $l7; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = ($l4 < (unpack('V', $__astroPHP_M, $t42)[1]));
if ($t43) { break 1; }
$t44 = $l7 + 16; $t45 = $l4; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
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
$t48 = $l1 + 548; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l5 = unpack('V', $__astroPHP_M, $t48)[1];
do {
do {
$t49 = $l1 + 544; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l6 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = $l6 + 8; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l7 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = $l7 + 16; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l4 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = ($l4 < 12);
if ($t52) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t53 = $l7; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = ($l4 < (unpack('V', $__astroPHP_M, $t53)[1]));
if ($t54) { break 1; }
$t55 = $l7 + 16; $t56 = $l4; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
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
$t59 = $l1 + 548; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l5 = unpack('V', $__astroPHP_M, $t59)[1];
do {
do {
$t60 = $l1 + 544; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l6 = unpack('V', $__astroPHP_M, $t60)[1];
$t61 = $l6 + 8; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l7 = unpack('V', $__astroPHP_M, $t61)[1];
$t62 = $l7 + 16; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l4 = unpack('V', $__astroPHP_M, $t62)[1];
$t63 = ($l4 < 12);
if ($t63) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t64 = $l7; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = ($l4 < (unpack('V', $__astroPHP_M, $t64)[1]));
if ($t65) { break 1; }
$t66 = $l7 + 16; $t67 = $l4; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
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
$t70 = $l1 + 548; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l5 = unpack('V', $__astroPHP_M, $t70)[1];
do {
do {
$t71 = $l1 + 544; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l6 = unpack('V', $__astroPHP_M, $t71)[1];
$t72 = $l6 + 8; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l7 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = $l7 + 16; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l4 = unpack('V', $__astroPHP_M, $t73)[1];
$t74 = ($l4 < 12);
if ($t74) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t75 = $l7; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$t76 = ($l4 < (unpack('V', $__astroPHP_M, $t75)[1]));
if ($t76) { break 1; }
$t77 = $l7 + 16; $t78 = $l4; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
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
$t81 = $l1 + 548; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l5 = unpack('V', $__astroPHP_M, $t81)[1];
do {
do {
$t82 = $l1 + 544; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l6 = unpack('V', $__astroPHP_M, $t82)[1];
$t83 = $l6 + 8; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l7 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = $l7 + 16; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l4 = unpack('V', $__astroPHP_M, $t84)[1];
$t85 = ($l4 < 12);
if ($t85) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t86 = $l7; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$t87 = ($l4 < (unpack('V', $__astroPHP_M, $t86)[1]));
if ($t87) { break 1; }
$t88 = $l7 + 16; $t89 = $l4; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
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
$t92 = $l1 + 548; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$l5 = unpack('V', $__astroPHP_M, $t92)[1];
do {
$t93 = $l1 + 544; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$l8 = unpack('V', $__astroPHP_M, $t93)[1];
$t94 = $l8 + 8; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l6 = unpack('V', $__astroPHP_M, $t94)[1];
$t95 = $l6 + 16; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l4 = unpack('V', $__astroPHP_M, $t95)[1];
$t96 = ($l4 < 12);
if ($t96) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t97 = $l6; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$t98 = ($l4 < (unpack('V', $__astroPHP_M, $t97)[1]));
if ($t98) { break 1; }
$t99 = $l6 + 16; $t100 = $l4; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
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
$t103 = $l1 + 548; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$l5 = unpack('V', $__astroPHP_M, $t103)[1];
do {
do {
$t104 = $l1 + 544; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$l6 = unpack('V', $__astroPHP_M, $t104)[1];
$t105 = $l6 + 8; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$l7 = unpack('V', $__astroPHP_M, $t105)[1];
$t106 = $l7 + 16; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l4 = unpack('V', $__astroPHP_M, $t106)[1];
$t107 = ($l4 < 12);
if ($t107) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t108 = $l7; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$t109 = ($l4 < (unpack('V', $__astroPHP_M, $t108)[1]));
if ($t109) { break 1; }
$t110 = $l7 + 16; $t111 = $l4; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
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
$t115 = $l1 + 548; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$l5 = unpack('V', $__astroPHP_M, $t115)[1];
do {
do {
$t116 = $l1 + 544; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$l6 = unpack('V', $__astroPHP_M, $t116)[1];
$t117 = $l6 + 8; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$l7 = unpack('V', $__astroPHP_M, $t117)[1];
$t118 = $l7 + 16; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$l4 = unpack('V', $__astroPHP_M, $t118)[1];
$t119 = ($l4 < 12);
if ($t119) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t120 = $l7; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$t121 = ($l4 < (unpack('V', $__astroPHP_M, $t120)[1]));
if ($t121) { break 1; }
$t122 = $l7 + 16; $t123 = $l4; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$__astroPHP_M[$t122] = chr($t123 & 255); $__astroPHP_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroPHP_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroPHP_M[$t122 + 3] = chr(($t123 >> 24) & 255);
break 2;
} while (false);
$t124 = f2853($l6, 4, 12);
$l4 = $t124;
$t125 = ($l4 === 0);
if ($t125) { break 5; }
} while (false);
$l7 = 5;
} while (false);
$t126 = $l4 + 8; $t127 = 4294967295; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255); $__astroPHP_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroPHP_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroPHP_M[$t126 + 3] = chr(($t127 >> 24) & 255);
$t128 = $l4 + 4; $t129 = $l5; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$__astroPHP_M[$t128] = chr($t129 & 255); $__astroPHP_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroPHP_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroPHP_M[$t128 + 3] = chr(($t129 >> 24) & 255);
$t130 = $l4; $t131 = $l3; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$__astroPHP_M[$t130] = chr($t131 & 255); $__astroPHP_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroPHP_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroPHP_M[$t130 + 3] = chr(($t131 >> 24) & 255);
$t132 = $l1 + 296; if ($t132 < 0 || $t132 + 1 > $__astroPHP_N) __oob($t132);
$t133 = ((ord($__astroPHP_M[$t132])) !== 101);
if ($t133) { break 2; }
} while (false);
f260(($l2 + 8) & 0xFFFFFFFF, $l1);
$t134 = $l2 + 12; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$l4 = unpack('V', $__astroPHP_M, $t134)[1];
$t135 = $l2 + 8; if ($t135 < 0 || $t135 + 1 > $__astroPHP_N) __oob($t135);
$l7 = ord($__astroPHP_M[$t135]);
} while (false);
$t136 = $l0 + 4; $t137 = $l4; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$__astroPHP_M[$t136] = chr($t137 & 255); $__astroPHP_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroPHP_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroPHP_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$t138 = $l0; $t139 = $l7; if ($t138 < 0 || $t138 + 1 > $__astroPHP_N) __oob($t138);
$__astroPHP_M[$t138] = chr($t139 & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f387($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f374($l1, $l0);
$t0 = $l0 + 553; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l2 = ord($__astroPHP_M[$t0]);
f388($l0);
do {
do {
$t1 = $l0 + 312; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 553; $t4 = $l2; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255);
f348($l0, $l1);
break 2;
} while (false);
f376($l1);
} while (false);
$__astroPHP_G0 = ($l1 + 80) & 0xFFFFFFFF;
return (int)(($l3 === 0));
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f388($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l1 = ord($__astroPHP_M[$t0]);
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
$t10 = $l0 + 296; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = ((ord($__astroPHP_M[$t10])) === 17);
if ($t11) { break 2; }
} while (false);
f243($l0);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f389($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f374($l1, $l0);
$t0 = $l0 + 553; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l2 = ord($__astroPHP_M[$t0]);
f390($l0);
do {
do {
$t1 = $l0 + 312; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 553; $t4 = $l2; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255);
f348($l0, $l1);
break 2;
} while (false);
f376($l1);
} while (false);
$__astroPHP_G0 = ($l1 + 80) & 0xFFFFFFFF;
return (int)(($l3 === 0));
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f390($l0) {
\AstroPHP\Internal\Budget::enter();
try {
do {
$t0 = f1340($l0);
$t1 = $t0;
if ($t1) { break 1; }
f243($l0);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f391($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_G0;
$l5 = 0;
$l5 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
f392(($l5 + 4) & 0xFFFFFFFF, $l3, $l4);
f2780($l0, ($l5 + 4) & 0xFFFFFFFF, $l1, $l2);
$__astroPHP_G0 = ($l5 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f392($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
f122(($l3 + 8) & 0xFFFFFFFF, $l2, 1, 1);
$t0 = $l3 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l3 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l0 + 8; $t3 = 0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 4; $t5 = $l5; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = $l4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
do {
$t8 = ($l2 === 0);
if ($t8) { break 1; }
do {
$t9 = ($l2 === 0);
if ($t9) { break 1; }
__copy($__astroPHP_M, $l5, $l1, $l2);
} while (false);
$t10 = $l0 + 8; $t11 = $l2; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f393($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_G0;
$l5 = 0;
$l5 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
f392(($l5 + 4) & 0xFFFFFFFF, $l3, $l4);
f2779($l0, ($l5 + 4) & 0xFFFFFFFF, $l1, $l2);
$__astroPHP_G0 = ($l5 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f394($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l4 + 12; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
f395($l4, $l3, ($l4 + 12) & 0xFFFFFFFF);
$t2 = $l4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l4 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = f2826($l1, $l2, unpack('V', $__astroPHP_M, $t2)[1], $l3);
$l5 = $t4;
$t5 = $l0 + 4; $t6 = ($l2 - $l3) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = ($l5) ? $l1 : 0; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f395($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
do {
do {
$t0 = ($l1 >= 128);
if ($t0) { break 1; }
$l3 = 1;
break 2;
} while (false);
do {
$t1 = ($l1 >= 2048);
if ($t1) { break 1; }
$l3 = 2;
break 2;
} while (false);
$l3 = (($l1 < 65536)) ? 3 : 4;
} while (false);
f217($l1, $l2);
$t2 = $l0 + 4; $t3 = $l3; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0; $t5 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f396($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l5 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
f2982(($l5 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l4);
f238(($l5 + 4) & 0xFFFFFFFF, ($l5 + 16) & 0xFFFFFFFF);
$t0 = $l5 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l5 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l0 + 4; $t3 = unpack('V', $__astroPHP_M, $t1)[1]; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0; $t5 = $l4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f397($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l3 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
f398(($l3 + 20) & 0xFFFFFFFF, 62, $l1, $l2);
f241(($l3 + 8) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF);
$t0 = $l3 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l3 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l0 + 4; $t3 = unpack('V', $__astroPHP_M, $t1)[1]; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0; $t5 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f398($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l4 + 12; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
f395($l4, $l1, ($l4 + 12) & 0xFFFFFFFF);
$t2 = $l4 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l0 + 16; $t4 = $l3; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 12; $t6 = 0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 8; $t8 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 4; $t10 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 24; $t12 = $l5; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255);
$t13 = $l0; $t14 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4 + 12; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l0 + 20; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f399($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
do {
$t0 = ($l3 < $l1);
if ($t0) { break 1; }
$l5 = 0;
$t1 = ($l3 !== $l1);
if ($t1) { break 2; }
$t2 = f3023($l2, $l0, $l3);
$l5 = (int)(($t2 === 0));
break 2;
} while (false);
f2982(($l4 + 16) & 0xFFFFFFFF, $l0, $l1, $l2, $l3);
f238(($l4 + 4) & 0xFFFFFFFF, ($l4 + 16) & 0xFFFFFFFF);
$t3 = $l4 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
} while (false);
$__astroPHP_G0 = ($l4 + 80) & 0xFFFFFFFF;
return $l5;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f400($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
f401(($l3 + 8) & 0xFFFFFFFF, $l2, $l0, $l1);
$t0 = $l3 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
return (int)(($l1 === 1));
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f401($l0, $l1, $l2, $l3) {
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
do {
$t0 = ($l3 > 7);
if ($t0) { break 1; }
$l5 = 0;
$l6 = $l1 & 255;
$l1 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t1 = ($l3 !== $l1);
if ($t1) { break 1; }
break 5;
} while (false);
$t2 = (($l2 + $l1) & 0xFFFFFFFF); if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = ((ord($__astroPHP_M[$t2])) === $l6);
if ($t3) { break 3; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2994(($l4 + 8) & 0xFFFFFFFF, $l1, $l2, $l3);
$l5 = 0;
$t4 = $l4 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l1 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l4 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = ((unpack('V', $__astroPHP_M, $t5)[1]) !== 1);
if ($t6) { break 2; }
} while (false);
$l5 = 1;
} while (false);
$t7 = $l0 + 4; $t8 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0; $t10 = $l5; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f402($l0) {
\AstroPHP\Internal\Budget::enter();
try {
do {
$t0 = ($l0 !== 4294967295);
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t1 = f403($l0);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f403($l0) {
\AstroPHP\Internal\Budget::enter();
try {
do {
$t0 = ($l0 < 128);
if ($t0) { break 1; }
$t1 = f1245($l0);
$s0 = $t1;
return $s0;
} while (false);
$t2 = f1282($l0);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f404($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l7 = 0;
$l8 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l7 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l7 + 16; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l8 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l8 < 28);
if ($t2) { break 1; }
$l8 = (($l8 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t3 = $l7; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l8 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l7 + 16; $t6 = $l8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 28);
$l8 = $t7;
$t8 = $l8;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l8 + 24; $t10 = 4294967295; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l8 + 20; $t12 = $l6; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l8 + 16; $t14 = $l5; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l8 + 12; $t16 = $l4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l8 + 8; $t18 = $l3; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l8 + 4; $t20 = $l2; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l8; $t22 = $l1; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
return $l8;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f405($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l6 = 0;
$l7 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l6 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l6 + 16; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l7 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l7 < 36);
if ($t2) { break 1; }
$l7 = (($l7 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t3 = $l6; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l7 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l6 + 16; $t6 = $l7; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 36);
$l7 = $t7;
$t8 = $l7;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l7 + 8; $t10 = $l3; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l7 + 4; $t12 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l7; $t14 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l7 + 32; $t16 = 4294967295; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l7 + 28; $t18 = $l5; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l4; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l7 + 12; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = $l4 + 8; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l7 + 20; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
return $l7;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f406($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l5 + 16; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l6 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l6 < 16);
if ($t2) { break 1; }
$l6 = (($l6 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t3 = $l5; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l6 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l5 + 16; $t6 = $l6; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 16);
$l6 = $t7;
$t8 = $l6;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l6 + 12; $t10 = $l4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l6 + 8; $t12 = $l3; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l6 + 4; $t14 = $l2; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l6; $t16 = $l1; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
return $l6;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f407($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l7 = 0;
$l8 = 0;
do {
do {
do {
$t0 = $l6 + 8; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) !== 255);
if ($t1) { break 1; }
$l7 = 0;
break 2;
} while (false);
do {
do {
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l8 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l8 + 16; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l7 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l7 < 20);
if ($t4) { break 1; }
$l7 = (($l7 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t5 = $l8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = ($l7 < (unpack('V', $__astroPHP_M, $t5)[1]));
if ($t6) { break 1; }
$t7 = $l8 + 16; $t8 = $l7; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
break 2;
} while (false);
$t9 = f2853($l1, 4, 20);
$l7 = $t9;
$t10 = ($l7 === 0);
if ($t10) { break 3; }
} while (false);
$t11 = $l6 + 16; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = $l7 + 16; $t13 = unpack('V', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l6 + 8; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$t15 = $l7 + 8; $t16 = unpack('P', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
$t17 = $l6; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l7; $t19 = unpack('P', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
} while (false);
do {
do {
$t20 = $l1 + 8; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l8 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l8 + 16; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l6 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = ($l6 < 36);
if ($t22) { break 1; }
$l6 = (($l6 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t23 = $l8; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = ($l6 < (unpack('V', $__astroPHP_M, $t23)[1]));
if ($t24) { break 1; }
$t25 = $l8 + 16; $t26 = $l6; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
break 2;
} while (false);
$t27 = f2853($l1, 4, 36);
$l6 = $t27;
$t28 = ($l6 === 0);
if ($t28) { break 2; }
} while (false);
$t29 = $l6 + 4; $t30 = $l3; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l6; $t32 = $l2; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l6 + 32; $t34 = $l5; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255);
$t35 = $l6 + 28; $t36 = 4294967295; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l6 + 24; $t38 = $l7; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l4; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$t40 = $l6 + 8; $t41 = unpack('P', $__astroPHP_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
__st64($__astroPHP_M, $t40, $t41);
$t42 = $l4 + 8; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
$t43 = $l6 + 16; $t44 = unpack('P', $__astroPHP_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
$t45 = $l0 + 4; $t46 = $l6; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l0; $t48 = 30; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255);
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f408($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l7 = 0;
$l8 = 0;
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l7 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l7 + 16; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l8 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l8 < 24);
if ($t2) { break 1; }
$l8 = (($l8 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t3 = $l7; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l8 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l7 + 16; $t6 = $l8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l1, 4, 24);
$l8 = $t7;
$t8 = $l8;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l8 + 20; $t10 = 4294967295; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l8 + 16; $t12 = $l6; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l8 + 12; $t14 = $l5; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l8 + 8; $t16 = $l4; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
$t17 = $l8 + 4; $t18 = $l3; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l8; $t20 = $l2; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 4; $t22 = $l8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0; $t24 = 32; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

