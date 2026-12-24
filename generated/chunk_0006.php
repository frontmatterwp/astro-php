<?php
namespace AstroValidation;
function f245($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l1;
f243($l0);
$t0 = $l0 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
f2590(($l1 + 4) & 0xFFFFFFFF, $l2);
do {
do {
$t1 = $l2 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = $l3 + 16; if ($t2 + 4 > $__hbN) __oob($t2);
$l0 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l0 < 28);
if ($t3) { break 1; }
$l0 = (($l0 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t4 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ($l0 < (unpack('V', $__hbM, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l3 + 16; $t7 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
break 2;
} while (false);
$t8 = f2853($l2, 4, 28);
$l0 = $t8;
$t9 = $l0;
if ($t9) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l1 + 28; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l0 + 24; $t12 = unpack('V', $__hbM, $t10)[1]; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1 + 20; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l0 + 16; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l1 + 12; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l0 + 8; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = $l1 + 4; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l0; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$__hbG0 = ($l1 + 32) & 0xFFFFFFFF;
return $l0;
}

function f246($l0) {
global $__hbM, $__hbN;
f243($l0);
$t0 = $l0 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = f247(unpack('V', $__hbM, $t0)[1]);
return $t1;
}

function f247($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l1;
f2597(($l1 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l3 < 40);
if ($t2) { break 1; }
$l3 = (($l3 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t3 = $l2; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l3 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l2 + 16; $t6 = $l3; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 40);
$l3 = $t7;
$t8 = $l3;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__hbM, $l3, ($l1 + 8) & 0xFFFFFFFF, 40);
$__hbG0 = ($l1 + 48) & 0xFFFFFFFF;
return $l3;
}

function f248($l0, $l1) {
global $__hbM, $__hbN;
f243($l1);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
f249($l0, unpack('V', $__hbM, $t0)[1]);
}

function f249($l0, $l1) {
global $__hbM, $__hbN;
f2586(($l0 + 4) & 0xFFFFFFFF, $l1);
$t0 = $l0; $t1 = 1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
}

function f250($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f243($l1);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
f2575(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t0)[1]);
$t1 = $l2 + 8; if ($t1 + 1 > $__hbN) __oob($t1);
$l1 = ord($__hbM[$t1]);
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 4; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0; $t6 = $l1; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f251($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f243($l1);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
f2607(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t0)[1]);
$t1 = $l2 + 8; if ($t1 + 1 > $__hbN) __oob($t1);
$l1 = ord($__hbM[$t1]);
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 4; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0; $t6 = $l1; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f252($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f243($l1);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
f2579(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t0)[1]);
$t1 = $l2 + 8; if ($t1 + 1 > $__hbN) __oob($t1);
$l1 = ord($__hbM[$t1]);
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 4; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0; $t6 = $l1; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f253($l0, $l1) {
global $__hbM, $__hbN;
f243($l1);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
f2574($l0, unpack('V', $__hbM, $t0)[1]);
}

function f254($l0, $l1) {
global $__hbM, $__hbN;
f243($l1);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
f2588($l0, unpack('V', $__hbM, $t0)[1]);
}

function f255($l0, $l1) {
global $__hbM, $__hbN;
f243($l1);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
f2583($l0, unpack('V', $__hbM, $t0)[1]);
}

function f256($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f243($l1);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
f2605(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t0)[1]);
$t1 = $l2 + 8; if ($t1 + 1 > $__hbN) __oob($t1);
$l1 = ord($__hbM[$t1]);
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 4; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0; $t6 = $l1 & 1; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f257($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f243($l1);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
f2576(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t0)[1]);
$t1 = $l2 + 8; if ($t1 + 1 > $__hbN) __oob($t1);
$l1 = ord($__hbM[$t1]);
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 4; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0; $t6 = $l1; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f258($l0, $l1) {
global $__hbM, $__hbN;
f243($l1);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
f2603($l0, unpack('V', $__hbM, $t0)[1]);
}

function f259($l0, $l1) {
global $__hbM, $__hbN;
f243($l1);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
f2602($l0, unpack('V', $__hbM, $t0)[1]);
}

function f260($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f243($l1);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
f2573(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t0)[1]);
$t1 = $l2 + 8; if ($t1 + 1 > $__hbN) __oob($t1);
$l1 = ord($__hbM[$t1]);
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 4; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0; $t6 = $l1; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f261($l0, $l1) {
global $__hbM, $__hbN;
f243($l1);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
f2600($l0, unpack('V', $__hbM, $t0)[1]);
}

function f262($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f243($l1);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
f2599(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t0)[1]);
$t1 = $l2 + 8; if ($t1 + 1 > $__hbN) __oob($t1);
$l1 = ord($__hbM[$t1]);
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 4; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0; $t6 = $l1; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f263($l0, $l1) {
global $__hbM, $__hbN;
f243($l1);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
f2592($l0, unpack('V', $__hbM, $t0)[1]);
}

function f264($l0, $l1) {
global $__hbM, $__hbN;
f243($l1);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
f2593($l0, unpack('V', $__hbM, $t0)[1]);
}

function f265($l0, $l1) {
global $__hbM, $__hbN;
f243($l1);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
f2591($l0, unpack('V', $__hbM, $t0)[1]);
}

function f266($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l2;
f267($l0, $l1);
$t0 = $l0 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
f2589(($l2 + 8) & 0xFFFFFFFF, $l3);
do {
do {
$t1 = $l3 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = unpack('V', $__hbM, $t1)[1];
$t2 = $l1 + 16; if ($t2 + 4 > $__hbN) __oob($t2);
$l0 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l0 < 72);
if ($t3) { break 1; }
$l0 = (($l0 + 4294967224) & 0xFFFFFFFF) & 4294967292;
$t4 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ($l0 < (unpack('V', $__hbM, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l1 + 16; $t7 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
break 2;
} while (false);
$t8 = f2853($l3, 4, 72);
$l0 = $t8;
$t9 = $l0;
if ($t9) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__hbM, $l0, ($l2 + 8) & 0xFFFFFFFF, 72);
$__hbG0 = ($l2 + 80) & 0xFFFFFFFF;
return $l0;
}

function f267($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l2 + 12; $t1 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
do {
do {
$t2 = $l0 + 312; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) === 0);
if ($t3) { break 1; }
f543(($l2 + 12) & 0xFFFFFFFF);
break 2;
} while (false);
$t4 = $l0 + 52; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0 + 56; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 328; if ($t7 + 4 > $__hbN) __oob($t7);
$l3 = unpack('V', $__hbM, $t7)[1];
f542(($l0 + 312) & 0xFFFFFFFF);
$t8 = $l0 + 316; $t9 = $l3; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0 + 312; $t11 = $l1; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f268($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
f267($l0, $l1);
$t0 = $l0 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
f2601(($l2 + 12) & 0xFFFFFFFF, $l3);
do {
do {
$t1 = $l3 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = unpack('V', $__hbM, $t1)[1];
$t2 = $l1 + 16; if ($t2 + 4 > $__hbN) __oob($t2);
$l0 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l0 < 36);
if ($t3) { break 1; }
$l0 = (($l0 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t4 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ($l0 < (unpack('V', $__hbM, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l1 + 16; $t7 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
break 2;
} while (false);
$t8 = f2853($l3, 4, 36);
$l0 = $t8;
$t9 = $l0;
if ($t9) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__hbM, $l0, ($l2 + 12) & 0xFFFFFFFF, 36);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
return $l0;
}

function f269($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
f267($l0, $l1);
$t0 = $l0 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
f2595(($l2 + 12) & 0xFFFFFFFF, $l3);
do {
do {
$t1 = $l3 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = unpack('V', $__hbM, $t1)[1];
$t2 = $l1 + 16; if ($t2 + 4 > $__hbN) __oob($t2);
$l0 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l0 < 36);
if ($t3) { break 1; }
$l0 = (($l0 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t4 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ($l0 < (unpack('V', $__hbM, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l1 + 16; $t7 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
break 2;
} while (false);
$t8 = f2853($l3, 4, 36);
$l0 = $t8;
$t9 = $l0;
if ($t9) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__hbM, $l0, ($l2 + 12) & 0xFFFFFFFF, 36);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
return $l0;
}

function f270($l0, $l1) {
global $__hbM, $__hbN;
f267($l0, $l1);
$t0 = $l0 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = f247(unpack('V', $__hbM, $t0)[1]);
return $t1;
}

function f271($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
f267($l1, $l2);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
f2575(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t0)[1]);
$t1 = $l3 + 8; if ($t1 + 1 > $__hbN) __oob($t1);
$l1 = ord($__hbM[$t1]);
$t2 = $l3 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 4; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0; $t6 = $l1; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f272($l0, $l1, $l2) {
global $__hbM, $__hbN;
f267($l1, $l2);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
f2584($l0, unpack('V', $__hbM, $t0)[1]);
}

function f273($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
f267($l1, $l2);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
f2607(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t0)[1]);
$t1 = $l3 + 8; if ($t1 + 1 > $__hbN) __oob($t1);
$l1 = ord($__hbM[$t1]);
$t2 = $l3 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 4; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0; $t6 = $l1; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f274($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
f267($l1, $l2);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
f2579(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t0)[1]);
$t1 = $l3 + 8; if ($t1 + 1 > $__hbN) __oob($t1);
$l1 = ord($__hbM[$t1]);
$t2 = $l3 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 4; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0; $t6 = $l1; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f275($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
f267($l1, $l2);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
f2585(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t0)[1]);
$t1 = $l3 + 8; if ($t1 + 1 > $__hbN) __oob($t1);
$l1 = ord($__hbM[$t1]);
$t2 = $l3 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 4; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0; $t6 = $l1; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f276($l0, $l1, $l2) {
global $__hbM, $__hbN;
f267($l1, $l2);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
f2582($l0, unpack('V', $__hbM, $t0)[1]);
}

function f277($l0, $l1, $l2) {
global $__hbM, $__hbN;
f267($l1, $l2);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
f2583($l0, unpack('V', $__hbM, $t0)[1]);
}

function f278($l0, $l1, $l2) {
global $__hbM, $__hbN;
f267($l1, $l2);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
f2587($l0, unpack('V', $__hbM, $t0)[1]);
}

function f279($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
f267($l1, $l2);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
f2578(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t0)[1]);
$t1 = $l3 + 8; if ($t1 + 1 > $__hbN) __oob($t1);
$l1 = ord($__hbM[$t1]);
$t2 = $l3 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 4; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0; $t6 = $l1; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f280($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
f267($l1, $l2);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
f2576(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t0)[1]);
$t1 = $l3 + 8; if ($t1 + 1 > $__hbN) __oob($t1);
$l1 = ord($__hbM[$t1]);
$t2 = $l3 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 4; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0; $t6 = $l1; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f281($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
f267($l1, $l2);
$t0 = $l1 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
f2594(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t0)[1]);
$t1 = $l3 + 8; if ($t1 + 1 > $__hbN) __oob($t1);
$l1 = ord($__hbM[$t1]);
$t2 = $l3 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 4; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0; $t6 = $l1; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f282($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l6 = unpack('P', $__hbM, $t0)[1];
f283($l1, $l2);
$t1 = $l4 + 24; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l4 + 16; $t4 = 4; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
$t5 = $l1 + 544; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l4 + 28; $t7 = unpack('V', $__hbM, $t5)[1]; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$l5 = $l3 & 255;
while (true) {
do {
do {
$t8 = $l1 + 296; if ($t8 + 1 > $__hbN) __oob($t8);
$l2 = ord($__hbM[$t8]);
$t9 = ($l5 === $l2);
if ($t9) { break 1; }
$t10 = ($l2 < 2);
if ($t10) { break 1; }
$t11 = $l1 + 312; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ((unpack('V', $__hbM, $t11)[1]) === 0);
if ($t12) { break 2; }
} while (false);
f284($l1, $l3, ($l6 & 0xFFFFFFFF), ((__shru64($l6, 32)) & 0xFFFFFFFF));
$t13 = $l4 + 24; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l0 + 8; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l4 + 16; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l0; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
} while (false);
f285(($l4 + 8) & 0xFFFFFFFF, $l1, 0);
$t19 = $l4 + 8; if ($t19 + 1 > $__hbN) __oob($t19);
$t20 = $l4 + 12; if ($t20 + 4 > $__hbN) __oob($t20);
f286(($l4 + 16) & 0xFFFFFFFF, ord($__hbM[$t19]), unpack('V', $__hbM, $t20)[1]);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f283($l0, $l1) {
global $__hbM, $__hbN;
do {
$t0 = $l0 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = (($l1 & 255) === (ord($__hbM[$t0])));
if ($t1) { break 1; }
f792($l0, $l1);
} while (false);
f297($l0, $l1);
}

function f284($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
do {
$t0 = $l0 + 296; if ($t0 + 8 > $__hbN) __oob($t0);
$l5 = ((unpack('P', $__hbM, $t0)[1]) & 0xFFFFFFFF);
$t1 = (($l1 & 255) === ($l5 & 255));
if ($t1) { break 1; }
f295(($l4 + 8) & 0xFFFFFFFF, $l1);
f295($l4, $l5);
$t2 = $l4 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l4 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l4; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l4 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 288; if ($t6 + 8 > $__hbN) __oob($t6);
$l6 = unpack('P', $__hbM, $t6)[1];
$t7 = f779(unpack('V', $__hbM, $t2)[1], unpack('V', $__hbM, $t3)[1], unpack('V', $__hbM, $t4)[1], unpack('V', $__hbM, $t5)[1], ($l6 & 0xFFFFFFFF), ((__shru64($l6, 32)) & 0xFFFFFFFF), $l2, $l3);
f267($l0, $t7);
} while (false);
f297($l0, $l1);
$__hbG0 = ($l4 + 16) & 0xFFFFFFFF;
}

function f285($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__hbG0 - 272) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l1 + 207; if ($t0 + 1 > $__hbN) __oob($t0);
$l4 = ord($__hbM[$t0]);
$t1 = $l1 + 288; if ($t1 + 8 > $__hbN) __oob($t1);
$l6 = unpack('P', $__hbM, $t1)[1];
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
$t2 = $l1 + 296; if ($t2 + 8 > $__hbN) __oob($t2);
$l7 = unpack('P', $__hbM, $t2)[1];
$l5 = (($l7 & 0xFFFFFFFF)) & 255;
$t3 = ($l5 + 4294967291) & 0xFFFFFFFF;
if ($t3 === 0) { break 24; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 43; } elseif ($t3 === 3) { break 43; } elseif ($t3 === 4) { break 3; } elseif ($t3 === 5) { break 4; } elseif ($t3 === 6) { break 5; } elseif ($t3 === 7) { break 6; } elseif ($t3 === 8) { break 43; } elseif ($t3 === 9) { break 43; } elseif ($t3 === 10) { break 7; } elseif ($t3 === 11) { break 43; } elseif ($t3 === 12) { break 25; } elseif ($t3 === 13) { break 8; } elseif ($t3 === 14) { break 43; } elseif ($t3 === 15) { break 43; } elseif ($t3 === 16) { break 9; } elseif ($t3 === 17) { break 10; } elseif ($t3 === 18) { break 11; } elseif ($t3 === 19) { break 12; } elseif ($t3 === 20) { break 43; } elseif ($t3 === 21) { break 43; } elseif ($t3 === 22) { break 43; } elseif ($t3 === 23) { break 13; } elseif ($t3 === 24) { break 43; } elseif ($t3 === 25) { break 14; } elseif ($t3 === 26) { break 43; } elseif ($t3 === 27) { break 15; } elseif ($t3 === 28) { break 16; } elseif ($t3 === 29) { break 43; } elseif ($t3 === 30) { break 17; } elseif ($t3 === 31) { break 43; } elseif ($t3 === 32) { break 18; } elseif ($t3 === 33) { break 19; } elseif ($t3 === 34) { break 20; } elseif ($t3 === 35) { break 43; } elseif ($t3 === 36) { break 43; } elseif ($t3 === 37) { break 43; } elseif ($t3 === 38) { break 43; } elseif ($t3 === 39) { break 43; } elseif ($t3 === 40) { break 43; } elseif ($t3 === 41) { break 26; } elseif ($t3 === 42) { break 43; } elseif ($t3 === 43) { break 43; } elseif ($t3 === 44) { break 27; } elseif ($t3 === 45) { break 43; } elseif ($t3 === 46) { break 43; } elseif ($t3 === 47) { break 43; } elseif ($t3 === 48) { break 43; } elseif ($t3 === 49) { break 43; } elseif ($t3 === 50) { break 43; } elseif ($t3 === 51) { break 28; } elseif ($t3 === 52) { break 43; } elseif ($t3 === 53) { break 43; } elseif ($t3 === 54) { break 43; } elseif ($t3 === 55) { break 43; } elseif ($t3 === 56) { break 29; } elseif ($t3 === 57) { break 30; } elseif ($t3 === 58) { break 43; } elseif ($t3 === 59) { break 43; } elseif ($t3 === 60) { break 31; } elseif ($t3 === 61) { break 43; } elseif ($t3 === 62) { break 43; } elseif ($t3 === 63) { break 43; } elseif ($t3 === 64) { break 43; } elseif ($t3 === 65) { break 43; } elseif ($t3 === 66) { break 43; } elseif ($t3 === 67) { break 32; } elseif ($t3 === 68) { break 43; } elseif ($t3 === 69) { break 43; } elseif ($t3 === 70) { break 33; } elseif ($t3 === 71) { break 43; } elseif ($t3 === 72) { break 34; } elseif ($t3 === 73) { break 43; } elseif ($t3 === 74) { break 43; } elseif ($t3 === 75) { break 43; } elseif ($t3 === 76) { break 35; } elseif ($t3 === 77) { break 36; } elseif ($t3 === 78) { break 43; } elseif ($t3 === 79) { break 37; } elseif ($t3 === 80) { break 38; } elseif ($t3 === 81) { break 39; } elseif ($t3 === 82) { break 40; } else { break 1; }
} while (false);
$t4 = ($l5 === 109);
if ($t4) { break 20; }
$t5 = ($l5 === 134);
if ($t5) { break 21; }
$t6 = ($l5 === 168);
if ($t6) { break 22; }
break 42;
} while (false);
f1134(($l3 + 24) & 0xFFFFFFFF, $l1);
$l2 = 1;
$t7 = $l3 + 228; $t8 = 1; if ($t7 + 1 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255);
$t9 = $l3 + 28; if ($t9 + 4 > $__hbN) __oob($t9);
$l1 = unpack('V', $__hbM, $t9)[1];
break 40;
} while (false);
$t10 = $l3 + 252; $t11 = 0; if ($t10 + 2 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255);
$t12 = $l3 + 236; $t13 = 0; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l3 + 264; $t15 = 0; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l3 + 256; $t17 = 4; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l1 + 544; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l3 + 268; $t20 = unpack('V', $__hbM, $t18)[1]; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
f1002(($l3 + 32) & 0xFFFFFFFF, $l1, ($l6 & 0xFFFFFFFF), $l2, ($l3 + 236) & 0xFFFFFFFF, ($l3 + 256) & 0xFFFFFFFF);
$l2 = 34;
$t21 = $l3 + 228; $t22 = 34; if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
$t23 = $l3 + 36; if ($t23 + 4 > $__hbN) __oob($t23);
$l1 = unpack('V', $__hbM, $t23)[1];
break 39;
} while (false);
f1135(($l3 + 40) & 0xFFFFFFFF, $l1, $l2);
$t24 = $l3 + 44; if ($t24 + 4 > $__hbN) __oob($t24);
$l1 = unpack('V', $__hbM, $t24)[1];
$t25 = $l3 + 232; $t26 = $l1; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l3 + 40; if ($t27 + 1 > $__hbN) __oob($t27);
$l2 = ord($__hbM[$t27]);
$t28 = $l3 + 228; $t29 = $l2; if ($t28 + 1 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255);
break 40;
} while (false);
f1145(($l3 + 48) & 0xFFFFFFFF, $l1);
$l2 = 2;
$t30 = $l3 + 228; $t31 = 2; if ($t30 + 1 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255);
$t32 = $l3 + 52; if ($t32 + 4 > $__hbN) __oob($t32);
$l1 = unpack('V', $__hbM, $t32)[1];
break 37;
} while (false);
f1146(($l3 + 56) & 0xFFFFFFFF, $l1);
$l2 = 3;
$t33 = $l3 + 228; $t34 = 3; if ($t33 + 1 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255);
$t35 = $l3 + 60; if ($t35 + 4 > $__hbN) __oob($t35);
$l1 = unpack('V', $__hbM, $t35)[1];
break 36;
} while (false);
f1147(($l3 + 64) & 0xFFFFFFFF, $l1);
$l2 = 4;
$t36 = $l3 + 228; $t37 = 4; if ($t36 + 1 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255);
$t38 = $l3 + 68; if ($t38 + 4 > $__hbN) __oob($t38);
$l1 = unpack('V', $__hbM, $t38)[1];
break 35;
} while (false);
$t39 = $l3 + 244; $t40 = 0; if ($t39 + 4 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255); $__hbM[$t39 + 2] = chr(($t40 >> 16) & 255); $__hbM[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l3 + 236; $t42 = 4; if ($t41 + 8 > $__hbN) __oob($t41);
__st64($__hbM, $t41, $t42);
$t43 = $l1 + 544; if ($t43 + 4 > $__hbN) __oob($t43);
$t44 = $l3 + 248; $t45 = unpack('V', $__hbM, $t43)[1]; if ($t44 + 4 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255); $__hbM[$t44 + 1] = chr(($t45 >> 8) & 255); $__hbM[$t44 + 2] = chr(($t45 >> 16) & 255); $__hbM[$t44 + 3] = chr(($t45 >> 24) & 255);
f1058(($l3 + 80) & 0xFFFFFFFF, $l1, ($l6 & 0xFFFFFFFF), ($l3 + 236) & 0xFFFFFFFF);
$t46 = $l3 + 84; if ($t46 + 4 > $__hbN) __oob($t46);
$l1 = unpack('V', $__hbM, $t46)[1];
$t47 = $l3 + 232; $t48 = $l1; if ($t47 + 4 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255); $__hbM[$t47 + 1] = chr(($t48 >> 8) & 255); $__hbM[$t47 + 2] = chr(($t48 >> 16) & 255); $__hbM[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l3 + 80; if ($t49 + 1 > $__hbN) __oob($t49);
$l2 = ord($__hbM[$t49]);
$t50 = $l3 + 228; $t51 = $l2; if ($t50 + 1 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255);
break 36;
} while (false);
f1120(($l3 + 88) & 0xFFFFFFFF, $l1);
$t52 = $l3 + 92; if ($t52 + 4 > $__hbN) __oob($t52);
$l1 = unpack('V', $__hbM, $t52)[1];
$t53 = $l3 + 232; $t54 = $l1; if ($t53 + 4 > $__hbN) __oob($t53);
$__hbM[$t53] = chr($t54 & 255); $__hbM[$t53 + 1] = chr(($t54 >> 8) & 255); $__hbM[$t53 + 2] = chr(($t54 >> 16) & 255); $__hbM[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l3 + 88; if ($t55 + 1 > $__hbN) __oob($t55);
$l2 = ord($__hbM[$t55]);
$t56 = $l3 + 228; $t57 = $l2; if ($t56 + 1 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255);
break 35;
} while (false);
f1131(($l3 + 96) & 0xFFFFFFFF, $l1, ($l6 & 0xFFFFFFFF), 0, $l2);
$l2 = 33;
$t58 = $l3 + 228; $t59 = 33; if ($t58 + 1 > $__hbN) __oob($t58);
$__hbM[$t58] = chr($t59 & 255);
$t60 = $l3 + 100; if ($t60 + 4 > $__hbN) __oob($t60);
$l1 = unpack('V', $__hbM, $t60)[1];
break 32;
} while (false);
f1119(($l3 + 104) & 0xFFFFFFFF, $l1);
$l2 = 10;
$t61 = $l3 + 228; $t62 = 10; if ($t61 + 1 > $__hbN) __oob($t61);
$__hbM[$t61] = chr($t62 & 255);
$t63 = $l3 + 108; if ($t63 + 4 > $__hbN) __oob($t63);
$l1 = unpack('V', $__hbM, $t63)[1];
break 31;
} while (false);
f1141(($l3 + 112) & 0xFFFFFFFF, $l1);
$t64 = $l3 + 116; if ($t64 + 4 > $__hbN) __oob($t64);
$l1 = unpack('V', $__hbM, $t64)[1];
$t65 = $l3 + 232; $t66 = $l1; if ($t65 + 4 > $__hbN) __oob($t65);
$__hbM[$t65] = chr($t66 & 255); $__hbM[$t65 + 1] = chr(($t66 >> 8) & 255); $__hbM[$t65 + 2] = chr(($t66 >> 16) & 255); $__hbM[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l3 + 112; if ($t67 + 1 > $__hbN) __oob($t67);
$l2 = ord($__hbM[$t67]);
$t68 = $l3 + 228; $t69 = $l2; if ($t68 + 1 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255);
break 32;
} while (false);
f1142(($l3 + 120) & 0xFFFFFFFF, $l1);
$l2 = 12;
$t70 = $l3 + 228; $t71 = 12; if ($t70 + 1 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255);
$t72 = $l3 + 124; if ($t72 + 4 > $__hbN) __oob($t72);
$l1 = unpack('V', $__hbM, $t72)[1];
break 29;
} while (false);
f1144(($l3 + 128) & 0xFFFFFFFF, $l1);
$l2 = 13;
$t73 = $l3 + 228; $t74 = 13; if ($t73 + 1 > $__hbN) __oob($t73);
$__hbM[$t73] = chr($t74 & 255);
$t75 = $l3 + 132; if ($t75 + 4 > $__hbN) __oob($t75);
$l1 = unpack('V', $__hbM, $t75)[1];
break 28;
} while (false);
f1138(($l3 + 136) & 0xFFFFFFFF, $l1);
$l2 = 14;
$t76 = $l3 + 228; $t77 = 14; if ($t76 + 1 > $__hbN) __oob($t76);
$__hbM[$t76] = chr($t77 & 255);
$t78 = $l3 + 140; if ($t78 + 4 > $__hbN) __oob($t78);
$l1 = unpack('V', $__hbM, $t78)[1];
break 27;
} while (false);
f1125(($l3 + 144) & 0xFFFFFFFF, $l1);
$l2 = 15;
$t79 = $l3 + 228; $t80 = 15; if ($t79 + 1 > $__hbN) __oob($t79);
$__hbM[$t79] = chr($t80 & 255);
$t81 = $l3 + 148; if ($t81 + 4 > $__hbN) __oob($t81);
$l1 = unpack('V', $__hbM, $t81)[1];
break 26;
} while (false);
f337($l1);
f972(($l3 + 152) & 0xFFFFFFFF, $l1, ($l6 & 0xFFFFFFFF), 0, $l2);
$l2 = 32;
$t82 = $l3 + 228; $t83 = 32; if ($t82 + 1 > $__hbN) __oob($t82);
$__hbM[$t82] = chr($t83 & 255);
$t84 = $l3 + 156; if ($t84 + 4 > $__hbN) __oob($t84);
$l1 = unpack('V', $__hbM, $t84)[1];
break 25;
} while (false);
f1140(($l3 + 160) & 0xFFFFFFFF, $l1);
$l2 = 16;
$t85 = $l3 + 228; $t86 = 16; if ($t85 + 1 > $__hbN) __oob($t85);
$__hbM[$t85] = chr($t86 & 255);
$t87 = $l3 + 164; if ($t87 + 4 > $__hbN) __oob($t87);
$l1 = unpack('V', $__hbM, $t87)[1];
break 24;
} while (false);
f1128(($l3 + 168) & 0xFFFFFFFF, $l1);
$l2 = 17;
$t88 = $l3 + 228; $t89 = 17; if ($t88 + 1 > $__hbN) __oob($t88);
$__hbM[$t88] = chr($t89 & 255);
$t90 = $l3 + 172; if ($t90 + 4 > $__hbN) __oob($t90);
$l1 = unpack('V', $__hbM, $t90)[1];
break 23;
} while (false);
f1129(($l3 + 176) & 0xFFFFFFFF, $l1, ($l6 & 0xFFFFFFFF), $l2);
$t91 = $l3 + 180; if ($t91 + 4 > $__hbN) __oob($t91);
$l1 = unpack('V', $__hbM, $t91)[1];
$t92 = $l3 + 232; $t93 = $l1; if ($t92 + 4 > $__hbN) __oob($t92);
$__hbM[$t92] = chr($t93 & 255); $__hbM[$t92 + 1] = chr(($t93 >> 8) & 255); $__hbM[$t92 + 2] = chr(($t93 >> 16) & 255); $__hbM[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l3 + 176; if ($t94 + 1 > $__hbN) __oob($t94);
$l2 = ord($__hbM[$t94]);
$t95 = $l3 + 228; $t96 = $l2; if ($t95 + 1 > $__hbN) __oob($t95);
$__hbM[$t95] = chr($t96 & 255);
break 24;
} while (false);
f1133(($l3 + 200) & 0xFFFFFFFF, $l1);
$l2 = 0;
$t97 = $l3 + 228; $t98 = 0; if ($t97 + 1 > $__hbN) __oob($t97);
$__hbM[$t97] = chr($t98 & 255);
$t99 = $l3 + 204; if ($t99 + 4 > $__hbN) __oob($t99);
$l1 = unpack('V', $__hbM, $t99)[1];
break 21;
} while (false);
f1137(($l3 + 208) & 0xFFFFFFFF, $l1);
$l2 = 5;
$t100 = $l3 + 228; $t101 = 5; if ($t100 + 1 > $__hbN) __oob($t100);
$__hbM[$t100] = chr($t101 & 255);
$t102 = $l3 + 212; if ($t102 + 4 > $__hbN) __oob($t102);
$l1 = unpack('V', $__hbM, $t102)[1];
break 20;
} while (false);
f1148(($l3 + 216) & 0xFFFFFFFF, $l1, $l2);
$t103 = $l3 + 220; if ($t103 + 4 > $__hbN) __oob($t103);
$l1 = unpack('V', $__hbM, $t103)[1];
$t104 = $l3 + 232; $t105 = $l1; if ($t104 + 4 > $__hbN) __oob($t104);
$__hbM[$t104] = chr($t105 & 255); $__hbM[$t104 + 1] = chr(($t105 >> 8) & 255); $__hbM[$t104 + 2] = chr(($t105 >> 16) & 255); $__hbM[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l3 + 216; if ($t106 + 1 > $__hbN) __oob($t106);
$l2 = ord($__hbM[$t106]);
$t107 = $l3 + 228; $t108 = $l2; if ($t107 + 1 > $__hbN) __oob($t107);
$__hbM[$t107] = chr($t108 & 255);
break 21;
} while (false);
$t109 = f359($l1);
$t110 = ($t109 === 0);
if ($t110) { break 19; }
f952(($l3 + 16) & 0xFFFFFFFF, $l1, $l2);
$l2 = 32;
$t111 = $l3 + 228; $t112 = 32; if ($t111 + 1 > $__hbN) __oob($t111);
$__hbM[$t111] = chr($t112 & 255);
$t113 = $l3 + 20; if ($t113 + 4 > $__hbN) __oob($t113);
$l1 = unpack('V', $__hbM, $t113)[1];
break 18;
} while (false);
$t114 = $l1 + 552; if ($t114 + 1 > $__hbN) __oob($t114);
$t115 = ((ord($__hbM[$t114])) === 0);
if ($t115) { break 18; }
$t116 = f369($l1);
$t117 = ($t116 === 0);
if ($t117) { break 18; }
break 16;
} while (false);
$t118 = $l1 + 552; if ($t118 + 1 > $__hbN) __oob($t118);
$t119 = ((ord($__hbM[$t118])) === 0);
if ($t119) { break 17; }
$t120 = f369($l1);
$t121 = ($t120 === 0);
if ($t121) { break 17; }
break 15;
} while (false);
$t122 = $l1 + 552; if ($t122 + 1 > $__hbN) __oob($t122);
$t123 = ((ord($__hbM[$t122])) === 0);
if ($t123) { break 16; }
$t124 = f369($l1);
$t125 = ($t124 === 0);
if ($t125) { break 16; }
break 14;
} while (false);
$t126 = $l1 + 552; if ($t126 + 1 > $__hbN) __oob($t126);
$t127 = ((ord($__hbM[$t126])) === 0);
if ($t127) { break 15; }
$t128 = f369($l1);
$t129 = ($t128 === 0);
if ($t129) { break 15; }
break 13;
} while (false);
$t130 = $l1 + 552; if ($t130 + 1 > $__hbN) __oob($t130);
$t131 = ((ord($__hbM[$t130])) === 0);
if ($t131) { break 14; }
$t132 = f369($l1);
$t133 = ($t132 === 0);
if ($t133) { break 14; }
break 12;
} while (false);
$t134 = $l1 + 552; if ($t134 + 1 > $__hbN) __oob($t134);
$t135 = ((ord($__hbM[$t134])) === 0);
if ($t135) { break 13; }
$t136 = f369($l1);
$t137 = ($t136 === 0);
if ($t137) { break 13; }
break 11;
} while (false);
$t138 = $l1 + 552; if ($t138 + 1 > $__hbN) __oob($t138);
$t139 = ((ord($__hbM[$t138])) === 0);
if ($t139) { break 12; }
$t140 = f369($l1);
$t141 = ($t140 === 0);
if ($t141) { break 12; }
break 10;
} while (false);
$t142 = $l1 + 552; if ($t142 + 1 > $__hbN) __oob($t142);
$t143 = ((ord($__hbM[$t142])) === 0);
if ($t143) { break 11; }
$t144 = f369($l1);
$t145 = ($t144 === 0);
if ($t145) { break 11; }
break 9;
} while (false);
$t146 = f1127($l1);
$t147 = ($t146 === 0);
if ($t147) { break 10; }
f952(($l3 + 184) & 0xFFFFFFFF, $l1, $l2);
$l2 = 32;
$t148 = $l3 + 228; $t149 = 32; if ($t148 + 1 > $__hbN) __oob($t148);
$__hbM[$t148] = chr($t149 & 255);
$t150 = $l3 + 188; if ($t150 + 4 > $__hbN) __oob($t150);
$l1 = unpack('V', $__hbM, $t150)[1];
break 9;
} while (false);
$t151 = $l1 + 552; if ($t151 + 1 > $__hbN) __oob($t151);
$t152 = ((ord($__hbM[$t151])) === 0);
if ($t152) { break 9; }
$t153 = f369($l1);
$t154 = ($t153 === 0);
if ($t154) { break 9; }
break 7;
} while (false);
$t155 = $l1 + 552; if ($t155 + 1 > $__hbN) __oob($t155);
$t156 = ((ord($__hbM[$t155])) === 0);
if ($t156) { break 8; }
$t157 = f369($l1);
$t158 = ($t157 === 0);
if ($t158) { break 8; }
break 6;
} while (false);
$t159 = (((int)((($l7 & 65536) === 0))) === 0);
if ($t159) { break 7; }
f969(($l3 + 192) & 0xFFFFFFFF, $l1, $l2);
$t160 = $l3 + 196; if ($t160 + 4 > $__hbN) __oob($t160);
$l1 = unpack('V', $__hbM, $t160)[1];
$t161 = $l3 + 232; $t162 = $l1; if ($t161 + 4 > $__hbN) __oob($t161);
$__hbM[$t161] = chr($t162 & 255); $__hbM[$t161 + 1] = chr(($t162 >> 8) & 255); $__hbM[$t161 + 2] = chr(($t162 >> 16) & 255); $__hbM[$t161 + 3] = chr(($t162 >> 24) & 255);
$t163 = $l3 + 192; if ($t163 + 1 > $__hbN) __oob($t163);
$l2 = ord($__hbM[$t163]);
$t164 = $l3 + 228; $t165 = $l2; if ($t164 + 1 > $__hbN) __oob($t164);
$__hbM[$t164] = chr($t165 & 255);
break 8;
} while (false);
$t166 = $l1 + 552; if ($t166 + 1 > $__hbN) __oob($t166);
$t167 = ((ord($__hbM[$t166])) === 0);
if ($t167) { break 6; }
$t168 = f369($l1);
$t169 = ($t168 === 0);
if ($t169) { break 6; }
break 4;
} while (false);
$t170 = $l1 + 552; if ($t170 + 1 > $__hbN) __oob($t170);
$t171 = ((ord($__hbM[$t170])) === 0);
if ($t171) { break 5; }
$t172 = f369($l1);
$t173 = ($t172 === 0);
if ($t173) { break 5; }
break 3;
} while (false);
$t174 = $l1 + 552; if ($t174 + 1 > $__hbN) __oob($t174);
$t175 = ((ord($__hbM[$t174])) === 0);
if ($t175) { break 4; }
$t176 = f369($l1);
$t177 = ($t176 === 0);
if ($t177) { break 4; }
break 2;
} while (false);
$t178 = $l1 + 552; if ($t178 + 1 > $__hbN) __oob($t178);
$t179 = ((ord($__hbM[$t178])) === 0);
if ($t179) { break 3; }
$t180 = f369($l1);
$t181 = ($t180 === 0);
if ($t181) { break 3; }
} while (false);
$t182 = $l1 + 288; if ($t182 + 4 > $__hbN) __oob($t182);
f1130(($l3 + 72) & 0xFFFFFFFF, $l1, unpack('V', $__hbM, $t182)[1]);
$t183 = $l3 + 76; if ($t183 + 4 > $__hbN) __oob($t183);
$l1 = unpack('V', $__hbM, $t183)[1];
$t184 = $l3 + 232; $t185 = $l1; if ($t184 + 4 > $__hbN) __oob($t184);
$__hbM[$t184] = chr($t185 & 255); $__hbM[$t184 + 1] = chr(($t185 >> 8) & 255); $__hbM[$t184 + 2] = chr(($t185 >> 16) & 255); $__hbM[$t184 + 3] = chr(($t185 >> 24) & 255);
$t186 = $l3 + 72; if ($t186 + 1 > $__hbN) __oob($t186);
$l2 = ord($__hbM[$t186]);
$t187 = $l3 + 228; $t188 = $l2; if ($t187 + 1 > $__hbN) __oob($t187);
$__hbM[$t187] = chr($t188 & 255);
break 3;
} while (false);
$t189 = $l3 + 232; $t190 = $l1; if ($t189 + 4 > $__hbN) __oob($t189);
$__hbM[$t189] = chr($t190 & 255); $__hbM[$t189 + 1] = chr(($t190 >> 8) & 255); $__hbM[$t189 + 2] = chr(($t190 >> 16) & 255); $__hbM[$t189 + 3] = chr(($t190 >> 24) & 255);
break 2;
} while (false);
f1132(($l3 + 8) & 0xFFFFFFFF, $l1);
$t191 = $l3 + 12; if ($t191 + 4 > $__hbN) __oob($t191);
$l1 = unpack('V', $__hbM, $t191)[1];
$t192 = $l3 + 232; $t193 = $l1; if ($t192 + 4 > $__hbN) __oob($t192);
$__hbM[$t192] = chr($t193 & 255); $__hbM[$t192 + 1] = chr(($t193 >> 8) & 255); $__hbM[$t192 + 2] = chr(($t193 >> 16) & 255); $__hbM[$t192 + 3] = chr(($t193 >> 24) & 255);
$t194 = $l3 + 8; if ($t194 + 1 > $__hbN) __oob($t194);
$l2 = ord($__hbM[$t194]);
$t195 = $l3 + 228; $t196 = $l2; if ($t195 + 1 > $__hbN) __oob($t195);
$__hbM[$t195] = chr($t196 & 255);
} while (false);
do {
$t197 = (($l4 & 1) === 0);
if ($t197) { break 1; }
f1149(($l3 + 228) & 0xFFFFFFFF);
} while (false);
$t198 = $l0 + 4; $t199 = $l1; if ($t198 + 4 > $__hbN) __oob($t198);
$__hbM[$t198] = chr($t199 & 255); $__hbM[$t198 + 1] = chr(($t199 >> 8) & 255); $__hbM[$t198 + 2] = chr(($t199 >> 16) & 255); $__hbM[$t198 + 3] = chr(($t199 >> 24) & 255);
$t200 = $l0; $t201 = $l2; if ($t200 + 1 > $__hbN) __oob($t200);
$__hbM[$t200] = chr($t201 & 255);
$__hbG0 = ($l3 + 272) & 0xFFFFFFFF;
}

function f286($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
do {
do {
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l3 !== (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$t3 = f292($l0, $l3, 1);
$t4 = (($t3 & 255) !== 2);
if ($t4) { break 2; }
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l3 = unpack('V', $__hbM, $t5)[1];
} while (false);
$t6 = $l0 + 4; $t7 = ($l3 + 1) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; if ($t8 + 4 > $__hbN) __oob($t8);
$l0 = ((unpack('V', $__hbM, $t8)[1]) + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t9 = $l0 + 4; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0; $t12 = $l1; if ($t11 + 1 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255);
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
}

function f287($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l8 = unpack('P', $__hbM, $t0)[1];
f283($l1, $l2);
$l2 = 0;
$t1 = $l4 + 20; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l4 + 12; $t4 = 4; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
$t5 = $l1 + 544; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l4 + 24; $t7 = unpack('V', $__hbM, $t5)[1]; if ($t6 + 4 > $__hbN) __oob($t6);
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
f288(($l4 + 28) & 0xFFFFFFFF, $l1);
do {
$t13 = $l4 + 20; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = ($l2 !== (unpack('V', $__hbM, $t13)[1]));
if ($t14) { break 1; }
$t15 = f289(($l4 + 12) & 0xFFFFFFFF, $l2, 1);
$t16 = (($t15 & 255) !== 2);
if ($t16) { break 4; }
$t17 = $l4 + 12; if ($t17 + 4 > $__hbN) __oob($t17);
$l5 = unpack('V', $__hbM, $t17)[1];
$t18 = $l4 + 16; if ($t18 + 4 > $__hbN) __oob($t18);
$l2 = unpack('V', $__hbM, $t18)[1];
} while (false);
__copy($__hbM, ($l5 + (__mul32($l2, 36))) & 0xFFFFFFFF, ($l4 + 28) & 0xFFFFFFFF, 36);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t19 = $l4 + 16; $t20 = $l2; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f284($l1, $l3, ($l8 & 0xFFFFFFFF), ((__shru64($l8, 32)) & 0xFFFFFFFF));
$t21 = $l4 + 20; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l0 + 8; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l4 + 12; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l0; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
$__hbG0 = ($l4 + 64) & 0xFFFFFFFF;
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
}

function f288($l0, $l1) {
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
$l3 = ($l9 & 0xFFFFFFFF);
do {
do {
do {
do {
$t1 = $l1 + 296; if ($t1 + 8 > $__hbN) __oob($t1);
$l4 = (((unpack('P', $__hbM, $t1)[1]) & 0xFFFFFFFF)) & 255;
$t2 = ($l4 === 7);
if ($t2) { break 1; }
$t3 = ($l4 === 13);
if ($t3) { break 2; }
$t4 = f1115($l3, ((__shru64($l9, 32)) & 0xFFFFFFFF));
f272($l0, $l1, $t4);
break 4;
} while (false);
f337($l1);
f830(($l2 + 16) & 0xFFFFFFFF, $l1);
$t5 = $l2 + 20; if ($t5 + 4 > $__hbN) __oob($t5);
$l5 = unpack('V', $__hbM, $t5)[1];
$t6 = $l2 + 16; if ($t6 + 1 > $__hbN) __oob($t6);
$l6 = ord($__hbM[$t6]);
break 2;
} while (false);
f337($l1);
$l6 = 255;
$l5 = 0;
} while (false);
f283($l1, 99);
$t7 = $l2 + 40; $t8 = 0; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 32; $t10 = 4; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$t11 = $l1 + 544; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = $l2 + 44; $t13 = unpack('V', $__hbM, $t11)[1]; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$l7 = ($l1 + 320) & 0xFFFFFFFF;
while (true) {
do {
do {
do {
$t14 = $l1 + 296; if ($t14 + 1 > $__hbN) __oob($t14);
$l4 = ord($__hbM[$t14]);
$t15 = ($l4 > 13);
if ($t15) { break 1; }
$t16 = ((1 << ($l4 & 31)) & 0xFFFFFFFF) & 8323;
if ($t16) { break 2; }
} while (false);
$t17 = ($l4 === 132);
if ($t17) { break 1; }
$t18 = $l1 + 312; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = ((unpack('V', $__hbM, $t18)[1]) === 0);
if ($t19) { break 2; }
} while (false);
$t20 = $l0 + 12; $t21 = $l5; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0 + 8; $t23 = $l6; if ($t22 + 1 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255);
$t24 = $l0; $t25 = $l3; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l2 + 32; if ($t26 + 8 > $__hbN) __oob($t26);
$t27 = $l0 + 16; $t28 = unpack('P', $__hbM, $t26)[1]; if ($t27 + 8 > $__hbN) __oob($t27);
__st64($__hbM, $t27, $t28);
$t29 = $l2 + 40; if ($t29 + 8 > $__hbN) __oob($t29);
$t30 = $l0 + 24; $t31 = unpack('P', $__hbM, $t29)[1]; if ($t30 + 8 > $__hbN) __oob($t30);
__st64($__hbM, $t30, $t31);
$t32 = $l0 + 32; $t33 = 4294967295; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l1 + 548; if ($t34 + 4 > $__hbN) __oob($t34);
$t35 = $l0 + 4; $t36 = unpack('V', $__hbM, $t34)[1]; if ($t35 + 4 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255); $__hbM[$t35 + 1] = chr(($t36 >> 8) & 255); $__hbM[$t35 + 2] = chr(($t36 >> 16) & 255); $__hbM[$t35 + 3] = chr(($t36 >> 24) & 255);
break 3;
} while (false);
f285(($l2 + 8) & 0xFFFFFFFF, $l1, 0);
$t37 = $l2 + 12; if ($t37 + 4 > $__hbN) __oob($t37);
$l8 = unpack('V', $__hbM, $t37)[1];
$t38 = $l2 + 28; $t39 = $l8; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l2 + 8; if ($t40 + 1 > $__hbN) __oob($t40);
$l4 = ord($__hbM[$t40]);
$t41 = $l2 + 24; $t42 = $l4; if ($t41 + 1 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255);
do {
$t43 = ($l4 !== 32);
if ($t43) { break 1; }
$t44 = $l8 + 28; if ($t44 + 1 > $__hbN) __oob($t44);
$t45 = f2564(ord($__hbM[$t44]));
$t46 = ($t45 === 0);
if ($t46) { break 1; }
f2577($l2, ($l2 + 24) & 0xFFFFFFFF);
$t47 = $l2; if ($t47 + 4 > $__hbN) __oob($t47);
$t48 = $l2 + 4; if ($t48 + 4 > $__hbN) __oob($t48);
$t49 = f1116(unpack('V', $__hbM, $t47)[1], unpack('V', $__hbM, $t48)[1]);
f306($l7, $t49);
} while (false);
f286(($l2 + 32) & 0xFFFFFFFF, $l4, $l8);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f289($l0, $l1, $l2) {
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
$t2 = ($l2 > 59652323);
if ($t2) { break 1; }
$l3 = __mul32($l2, 36);
do {
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = f2664(unpack('V', $__hbM, $t4)[1], unpack('V', $__hbM, $t5)[1], 4, __mul32($l4, 36), 4, $l3);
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

function f290($l0, $l1, $l2, $l3) {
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
f291(($l4 + 8) & 0xFFFFFFFF, $l1);
$t13 = $l4 + 12; if ($t13 + 4 > $__hbN) __oob($t13);
$l7 = unpack('V', $__hbM, $t13)[1];
$t14 = $l4 + 8; if ($t14 + 1 > $__hbN) __oob($t14);
$l8 = ord($__hbM[$t14]);
do {
$t15 = $l4 + 24; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = ($l2 !== (unpack('V', $__hbM, $t15)[1]));
if ($t16) { break 1; }
$t17 = f292(($l4 + 16) & 0xFFFFFFFF, $l2, 1);
$t18 = (($t17 & 255) !== 2);
if ($t18) { break 4; }
$t19 = $l4 + 16; if ($t19 + 4 > $__hbN) __oob($t19);
$l5 = unpack('V', $__hbM, $t19)[1];
$t20 = $l4 + 20; if ($t20 + 4 > $__hbN) __oob($t20);
$l2 = unpack('V', $__hbM, $t20)[1];
} while (false);
$l9 = ($l5 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t21 = $l9 + 4; $t22 = $l7; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l9; $t24 = $l8; if ($t23 + 1 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t25 = $l4 + 20; $t26 = $l2; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f284($l1, $l3, ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF));
$t27 = $l4 + 24; if ($t27 + 8 > $__hbN) __oob($t27);
$t28 = $l0 + 8; $t29 = unpack('P', $__hbM, $t27)[1]; if ($t28 + 8 > $__hbN) __oob($t28);
__st64($__hbM, $t28, $t29);
$t30 = $l4 + 16; if ($t30 + 8 > $__hbN) __oob($t30);
$t31 = $l0; $t32 = unpack('P', $__hbM, $t30)[1]; if ($t31 + 8 > $__hbN) __oob($t31);
__st64($__hbM, $t31, $t32);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
}

function f291($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 80) & 0xFFFFFFFF;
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
$t1 = $l1 + 296; if ($t1 + 1 > $__hbN) __oob($t1);
$l4 = ord($__hbM[$t1]);
$t2 = ($l4 + 4294967189) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 4; } elseif ($t2 === 2) { break 4; } elseif ($t2 === 3) { break 2; } else { break 1; }
} while (false);
$t3 = ($l4 === 27);
if ($t3) { break 2; }
break 3;
} while (false);
f1198(($l2 + 32) & 0xFFFFFFFF, $l1, 0);
$t4 = $l2 + 36; if ($t4 + 4 > $__hbN) __oob($t4);
$l1 = unpack('V', $__hbM, $t4)[1];
$t5 = $l2 + 32; if ($t5 + 1 > $__hbN) __oob($t5);
$l4 = ord($__hbM[$t5]);
break 5;
} while (false);
f764(($l2 + 48) & 0xFFFFFFFF, $l1);
$t6 = $l2 + 56; if ($t6 + 1 > $__hbN) __oob($t6);
$t7 = ((ord($__hbM[$t6])) + 4294967189) & 0xFFFFFFFF;
if ($t7 === 0) { break 2; } elseif ($t7 === 1) { break 1; } elseif ($t7 === 2) { break 1; } elseif ($t7 === 3) { break 2; } else { break 1; }
} while (false);
$l4 = 0;
f914(($l2 + 48) & 0xFFFFFFFF, $l1, 1, 0);
do {
$t8 = f1020($l1);
$t9 = $t8;
if ($t9) { break 1; }
do {
$t10 = $l2 + 64; if ($t10 + 2 > $__hbN) __oob($t10);
$t11 = ((((ord($__hbM[$t10]) | (ord($__hbM[$t10 + 1]) << 8))) & 61407) === 0);
if ($t11) { break 1; }
f660($l1, ($l2 + 48) & 0xFFFFFFFF, 32, 1);
} while (false);
$t12 = f1018($l1, 41);
$t13 = $t12;
if ($t13) { break 3; }
do {
$t14 = f1018($l1, 44);
$t15 = $t14;
if ($t15) { break 1; }
f1215(($l2 + 24) & 0xFFFFFFFF, $l1, $l3, ($l2 + 48) & 0xFFFFFFFF);
$t16 = $l2 + 28; if ($t16 + 4 > $__hbN) __oob($t16);
$l1 = unpack('V', $__hbM, $t16)[1];
$t17 = $l2 + 24; if ($t17 + 1 > $__hbN) __oob($t17);
$l4 = ord($__hbM[$t17]);
break 5;
} while (false);
f1216(($l2 + 16) & 0xFFFFFFFF, $l1, $l3, 2);
$l4 = 4;
$t18 = $l2 + 20; if ($t18 + 4 > $__hbN) __oob($t18);
$l1 = unpack('V', $__hbM, $t18)[1];
break 4;
} while (false);
f485($l1, ($l2 + 48) & 0xFFFFFFFF, 32);
$t19 = f1022($l1, $l3, ($l2 + 48) & 0xFFFFFFFF);
$l1 = $t19;
break 3;
} while (false);
f1198(($l2 + 40) & 0xFFFFFFFF, $l1, 1);
$t20 = $l2 + 44; if ($t20 + 4 > $__hbN) __oob($t20);
$l1 = unpack('V', $__hbM, $t20)[1];
$t21 = $l2 + 40; if ($t21 + 1 > $__hbN) __oob($t21);
$l4 = ord($__hbM[$t21]);
break 2;
} while (false);
f1216(($l2 + 8) & 0xFFFFFFFF, $l1, $l3, 1);
$l4 = 4;
$t22 = $l2 + 12; if ($t22 + 4 > $__hbN) __oob($t22);
$l1 = unpack('V', $__hbM, $t22)[1];
} while (false);
$t23 = $l0; $t24 = $l4; if ($t23 + 1 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255);
$t25 = $l0 + 4; $t26 = $l1; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$__hbG0 = ($l2 + 80) & 0xFFFFFFFF;
}

function f292($l0, $l1, $l2) {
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
$t2 = ($l2 > 268435455);
if ($t2) { break 1; }
$l3 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
do {
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = f2664(unpack('V', $__hbM, $t4)[1], unpack('V', $__hbM, $t5)[1], 4, ($l4 << (3 & 31)) & 0xFFFFFFFF, 4, $l3);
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

