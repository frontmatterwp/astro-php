<?php
namespace AstroValidation;
function f1352($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$l3 = 0;
do {
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l4 !== (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l0 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l1 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ((unpack('V', $__hbM, $t3)[1]) !== (unpack('V', $__hbM, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l2 + 4; $t7 = $l4; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l2; $t10 = unpack('V', $__hbM, $t8)[1]; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 12; $t12 = $l4; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l2 + 8; $t15 = unpack('V', $__hbM, $t13)[1]; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = f693($l2, ($l2 + 8) & 0xFFFFFFFF);
$l3 = $t16;
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
}

function f1353($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
while (true) {
$l2 = 0;
$t0 = f1363(($l0 + 24) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t1 = $t0;
if ($t1) { break 2; }
$t2 = $l1 + 8; if ($t2 + 1 > $__hbN) __oob($t2);
$l3 = ord($__hbM[$t2]);
do {
do {
do {
$t3 = $l0 + 8; if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = ord($__hbM[$t3]);
if ($t4 === 0) { break 2; } elseif ($t4 === 1) { break 3; } elseif ($t4 === 2) { break 1; } else { break 2; }
} while (false);
$s0 = (int)((($l3 & 255) === 2));
return $s0;
} while (false);
$t5 = $l3 & 255;
if ($t5) { break 3; }
$t6 = $l0 + 12; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l1 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = f1352(((unpack('V', $__hbM, $t6)[1]) + 8) & 0xFFFFFFFF, ((unpack('V', $__hbM, $t7)[1]) + 8) & 0xFFFFFFFF);
$l2 = $t8;
break 3;
} while (false);
$t9 = (($l3 & 255) !== 1);
if ($t9) { break 2; }
$t10 = $l1 + 12; if ($t10 + 4 > $__hbN) __oob($t10);
$l1 = unpack('V', $__hbM, $t10)[1];
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$l0 = unpack('V', $__hbM, $t11)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l2;
}

function f1354($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l6 = unpack('P', $__hbM, $t0)[1];
f1355(($l1 + 8) & 0xFFFFFFFF, $l0);
$t1 = $l1 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = $l1 + 8; if ($t2 + 1 > $__hbN) __oob($t2);
$l3 = ord($__hbM[$t2]);
do {
do {
$t3 = $l0 + 296; if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = ((ord($__hbM[$t3])) === 103);
if ($t4) { break 1; }
$l4 = 255;
$l5 = 0;
break 2;
} while (false);
f798($l0, 103);
f1356($l1, $l0);
$t5 = $l1 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l5 = unpack('V', $__hbM, $t5)[1];
$t6 = $l1; if ($t6 + 1 > $__hbN) __oob($t6);
$l4 = ord($__hbM[$t6]);
} while (false);
$t7 = $l0 + 544; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l0 + 548; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = f814(unpack('V', $__hbM, $t7)[1], ($l6 & 0xFFFFFFFF), unpack('V', $__hbM, $t8)[1], $l3 & 1, $l2, $l4, $l5);
$l0 = $t9;
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
}

function f1355($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l4 = unpack('P', $__hbM, $t0)[1];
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
$t4 = $l1 + 544; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l1 + 548; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = f823(unpack('V', $__hbM, $t4)[1], ($l4 & 0xFFFFFFFF), unpack('V', $__hbM, $t5)[1], ($l2 + 8) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF);
$l1 = $t6;
} while (false);
$t7 = $l0 + 4; $t8 = $l1; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0; $t10 = $l3; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f1356($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l2;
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
$l3 = (((unpack('P', $__hbM, $t0)[1]) & 0xFFFFFFFF)) & 255;
$t1 = ($l3 + 4294967189) & 0xFFFFFFFF;
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 4; } else { break 1; }
} while (false);
$t2 = ($l3 === 160);
if ($t2) { break 4; }
} while (false);
f262(($l2 + 8) & 0xFFFFFFFF, $l1);
$t3 = $l2 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = unpack('V', $__hbM, $t3)[1];
$t4 = $l2 + 8; if ($t4 + 1 > $__hbN) __oob($t4);
$l4 = ord($__hbM[$t4]);
break 7;
} while (false);
f890(($l2 + 24) & 0xFFFFFFFF, $l1);
$t5 = $l2 + 28; if ($t5 + 4 > $__hbN) __oob($t5);
$l3 = unpack('V', $__hbM, $t5)[1];
$t6 = $l2 + 24; if ($t6 + 1 > $__hbN) __oob($t6);
$t7 = ((ord($__hbM[$t6])) + 4294967264) & 0xFFFFFFFF;
if ($t7 === 0) { break 4; } elseif ($t7 === 1) { break 5; } else { break 3; }
} while (false);
$t8 = $l1 + 288; if ($t8 + 8 > $__hbN) __oob($t8);
$l5 = unpack('P', $__hbM, $t8)[1];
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
$t11 = $l2 + 20; if ($t11 + 4 > $__hbN) __oob($t11);
$l3 = unpack('V', $__hbM, $t11)[1];
$t12 = $l2 + 16; if ($t12 + 1 > $__hbN) __oob($t12);
$l4 = ord($__hbM[$t12]);
break 3;
} while (false);
$l4 = 2;
break 2;
} while (false);
$l4 = 3;
} while (false);
$t13 = $l0; $t14 = $l4; if ($t13 + 1 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255);
$t15 = $l0 + 4; $t16 = $l3; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$__hbG0 = ($l2 + 64) & 0xFFFFFFFF;
}

function f1357($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l2 + 8; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2; $t3 = 4; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l1 + 544; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l2 + 12; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
while (true) {
$t7 = $l1 + 296; if ($t7 + 1 > $__hbN) __oob($t7);
$l3 = ord($__hbM[$t7]);
$t8 = ($l3 === 0);
if ($t8) { break 2; }
$t9 = ($l3 === 107);
if ($t9) { break 2; }
$t10 = ($l3 === 130);
if ($t10) { break 2; }
$t11 = ($l3 === 141);
if ($t11) { break 2; }
$t12 = $l1 + 312; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = unpack('V', $__hbM, $t12)[1];
if ($t13) { break 2; }
do {
do {
$t14 = ($l3 !== 109);
if ($t14) { break 1; }
f764(($l2 + 16) & 0xFFFFFFFF, $l1);
do {
$t15 = $l2 + 24; if ($t15 + 1 > $__hbN) __oob($t15);
$t16 = ((ord($__hbM[$t15])) === 132);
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
$t19 = $l2 + 8; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l0 + 8; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = $l2; if ($t22 + 8 > $__hbN) __oob($t22);
$t23 = $l0; $t24 = unpack('P', $__hbM, $t22)[1]; if ($t23 + 8 > $__hbN) __oob($t23);
__st64($__hbM, $t23, $t24);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f1358($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0 + 288; if ($t0 + 8 > $__hbN) __oob($t0);
$l7 = unpack('P', $__hbM, $t0)[1];
f337($l0);
f283($l0, 102);
f830(($l1 + 8) & 0xFFFFFFFF, $l0);
$t1 = $l1 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = $l1 + 8; if ($t2 + 1 > $__hbN) __oob($t2);
$l3 = ord($__hbM[$t2]);
f283($l0, 132);
$t3 = $l0 + 548; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
do {
do {
$t4 = $l0 + 544; if ($t4 + 4 > $__hbN) __oob($t4);
$l5 = unpack('V', $__hbM, $t4)[1];
$t5 = $l5 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$l6 = unpack('V', $__hbM, $t5)[1];
$t6 = $l6 + 16; if ($t6 + 4 > $__hbN) __oob($t6);
$l0 = unpack('V', $__hbM, $t6)[1];
$t7 = ($l0 < 20);
if ($t7) { break 1; }
$l0 = (($l0 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t8 = $l6; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = ($l0 < (unpack('V', $__hbM, $t8)[1]));
if ($t9) { break 1; }
$t10 = $l6 + 16; $t11 = $l0; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
break 2;
} while (false);
$t12 = f2853($l5, 4, 20);
$l0 = $t12;
$t13 = $l0;
if ($t13) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t14 = $l0 + 16; $t15 = 4294967295; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0 + 8; $t17 = $l3; if ($t16 + 1 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255);
$t18 = $l0 + 4; $t19 = $l4; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l0; $t21 = $l7; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0 + 12; $t23 = $l2; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
}

function f1359($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
f337($l1);
do {
do {
$t1 = $l1 + 296; if ($t1 + 8 > $__hbN) __oob($t1);
$l4 = ((unpack('P', $__hbM, $t1)[1]) & 0xFFFFFFFF);
$l5 = $l4 & 255;
$t2 = ($l5 === 130);
if ($t2) { break 1; }
$t3 = $l1 + 288; if ($t3 + 8 > $__hbN) __oob($t3);
$l6 = unpack('P', $__hbM, $t3)[1];
do {
$t4 = ($l5 === 166);
if ($t4) { break 1; }
$t5 = (((($l4 + 107) & 0xFFFFFFFF) & 255) < 12);
if ($t5) { break 1; }
$t6 = (((($l4 + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t6) { break 1; }
f250(($l2 + 16) & 0xFFFFFFFF, $l1);
$t7 = $l2 + 20; if ($t7 + 4 > $__hbN) __oob($t7);
$l1 = unpack('V', $__hbM, $t7)[1];
$t8 = $l2 + 16; if ($t8 + 1 > $__hbN) __oob($t8);
$l5 = ord($__hbM[$t8]);
break 3;
} while (false);
$t9 = $l1 + 304; if ($t9 + 4 > $__hbN) __oob($t9);
$l5 = ($l6 & 0xFFFFFFFF);
$t10 = $l2 + 24; $t11 = ((unpack('V', $__hbM, $t9)[1]) + $l5) & 0xFFFFFFFF; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l2 + 28; $t13 = ((((__shru64($l6, 32)) & 0xFFFFFFFF)) - $l5) & 0xFFFFFFFF; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
do {
$t14 = f693(($l2 + 24) & 0xFFFFFFFF, 1071508);
$t15 = $t14;
if ($t15) { break 1; }
$l5 = 32;
$t16 = f755($l1, $l3, 0);
$l1 = $t16;
break 3;
} while (false);
f1393(($l2 + 8) & 0xFFFFFFFF, $l1, $l3, 0);
$l5 = 32;
$t17 = $l2 + 12; if ($t17 + 4 > $__hbN) __oob($t17);
$l1 = unpack('V', $__hbM, $t17)[1];
break 2;
} while (false);
$l5 = 33;
$t18 = f751($l1, $l3, 0);
$l1 = $t18;
} while (false);
$t19 = $l0; $t20 = $l5; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
$t21 = $l0 + 4; $t22 = $l1; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f1360($l0, $l1) {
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
$t0 = $l1 + 296; if ($t0 + 8 > $__hbN) __oob($t0);
$t1 = (((((((unpack('P', $__hbM, $t0)[1]) & 0xFFFFFFFF)) + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t1) { break 1; }
$t2 = $l1 + 288; if ($t2 + 8 > $__hbN) __oob($t2);
$l5 = unpack('P', $__hbM, $t2)[1];
f799($l1);
f337($l1);
$l3 = ($l5 & 0xFFFFFFFF);
$t3 = $l1 + 548; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
$t4 = $l1 + 304; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l1 + 308; if ($t5 + 4 > $__hbN) __oob($t5);
f2784(($l2 + 8) & 0xFFFFFFFF, $l3, $l4, unpack('V', $__hbM, $t4)[1], unpack('V', $__hbM, $t5)[1]);
$t6 = $l2 + 8; if ($t6 + 8 > $__hbN) __oob($t6);
$l5 = unpack('P', $__hbM, $t6)[1];
$t7 = $l0 + 16; $t8 = 4294967295; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 8; $t10 = $l5; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$t11 = $l0 + 4; $t12 = $l4; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l3; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
break 2;
} while (false);
f261($l0, $l1);
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1361($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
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
$t3 = $l1 + 296; if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = ((ord($__hbM[$t3])) === 101);
if ($t4) { break 2; }
$t5 = $l1 + 312; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = unpack('V', $__hbM, $t5)[1];
if ($t6) { break 3; }
$t7 = $l2 + 40; if ($t7 + 4 > $__hbN) __oob($t7);
$l3 = unpack('V', $__hbM, $t7)[1];
$t8 = $l2 + 12; $t9 = $l3; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 36; if ($t10 + 4 > $__hbN) __oob($t10);
$l4 = unpack('V', $__hbM, $t10)[1];
$t11 = $l2 + 8; $t12 = $l4; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = ($l3 === 0);
if ($t13) { break 4; }
do {
$t14 = $l4; if ($t14 + 1 > $__hbN) __oob($t14);
$t15 = (((((ord($__hbM[$t14])) + 4294967199) & 0xFFFFFFFF) & 255) < 26);
if ($t15) { break 1; }
$t16 = f400($l4, $l3, 45);
$t17 = ($t16 === 0);
if ($t17) { break 6; }
} while (false);
do {
$t18 = f693(($l2 + 8) & 0xFFFFFFFF, 1071292);
$t19 = $t18;
if ($t19) { break 1; }
$l5 = 0;
$t20 = f425($l1, ($l2 + 28) & 0xFFFFFFFF);
$l1 = $t20;
break 7;
} while (false);
$l5 = 4;
$t21 = $l1 + 544; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = $l2 + 28; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = $l2 + 32; if ($t23 + 4 > $__hbN) __oob($t23);
$t24 = f819(unpack('V', $__hbM, $t21)[1], unpack('V', $__hbM, $t22)[1], unpack('V', $__hbM, $t23)[1]);
$l1 = $t24;
break 6;
} while (false);
f1360(($l2 + 8) & 0xFFFFFFFF, $l1);
$t25 = $l1 + 544; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = $l1 + 548; if ($t26 + 4 > $__hbN) __oob($t26);
$t27 = f823(unpack('V', $__hbM, $t25)[1], $l3, unpack('V', $__hbM, $t26)[1], ($l2 + 28) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF);
$l1 = $t27;
$l5 = 2;
break 5;
} while (false);
$l5 = 3;
$t28 = f1362($l1, $l3, ($l2 + 28) & 0xFFFFFFFF);
$l1 = $t28;
break 4;
} while (false);
$t29 = $l1 + 544; if ($t29 + 4 > $__hbN) __oob($t29);
f2596($l2, unpack('V', $__hbM, $t29)[1]);
$t30 = $l2 + 4; if ($t30 + 4 > $__hbN) __oob($t30);
$l1 = unpack('V', $__hbM, $t30)[1];
$t31 = $l2; if ($t31 + 1 > $__hbN) __oob($t31);
$l5 = ord($__hbM[$t31]);
break 3;
} while (false);
f2967(0, 0, 1071276);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 1;
$t32 = $l1 + 544; if ($t32 + 4 > $__hbN) __oob($t32);
$t33 = $l2 + 28; if ($t33 + 4 > $__hbN) __oob($t33);
$t34 = $l2 + 32; if ($t34 + 4 > $__hbN) __oob($t34);
$t35 = f412(unpack('V', $__hbM, $t32)[1], unpack('V', $__hbM, $t33)[1], unpack('V', $__hbM, $t34)[1], $l4, $l3);
$l1 = $t35;
} while (false);
$t36 = $l0; $t37 = $l5; if ($t36 + 1 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255);
$t38 = $l0 + 4; $t39 = $l1; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f1362($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l2 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
$t2 = $l0 + 544; if ($t2 + 4 > $__hbN) __oob($t2);
$l6 = unpack('V', $__hbM, $t2)[1];
do {
do {
$t3 = f381(($l2 + 8) & 0xFFFFFFFF, 1071292);
$t4 = $t3;
if ($t4) { break 1; }
$l7 = 0;
$t5 = $l2 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l2 + 12; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = f412($l6, $l5, $l4, unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1]);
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
do {
do {
$t9 = f334($l0, 101);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = $l0 + 312; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ((unpack('V', $__hbM, $t11)[1]) === 0);
if ($t12) { break 2; }
} while (false);
$t13 = ($l2 === 0);
if ($t13) { break 3; }
$t14 = $l3 + 20; $t15 = $l8; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l3 + 16; $t17 = $l2; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l3 + 8; $t19 = $l9; if ($t18 + 8 > $__hbN) __oob($t18);
__st64($__hbM, $t18, $t19);
$t20 = $l0 + 544; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = $l0 + 548; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = f825(unpack('V', $__hbM, $t20)[1], $l1, unpack('V', $__hbM, $t21)[1], $l7, $l5, ($l3 + 8) & 0xFFFFFFFF);
$l0 = $t22;
break 5;
} while (false);
do {
$t23 = ($l2 === 0);
if ($t23) { break 1; }
$t24 = $l3 + 20; $t25 = $l8; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
$t26 = $l3 + 16; $t27 = $l2; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l3 + 8; $t29 = $l9; if ($t28 + 8 > $__hbN) __oob($t28);
__st64($__hbM, $t28, $t29);
$t30 = $l0 + 544; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = f825(unpack('V', $__hbM, $t30)[1], $l1, $l4, $l7, $l5, ($l3 + 8) & 0xFFFFFFFF);
$l5 = $t31;
$l7 = 1;
} while (false);
f1360(($l3 + 8) & 0xFFFFFFFF, $l0);
$t32 = $l3 + 16; if ($t32 + 4 > $__hbN) __oob($t32);
$l2 = unpack('V', $__hbM, $t32)[1];
$t33 = $l3 + 20; if ($t33 + 4 > $__hbN) __oob($t33);
$t34 = f400($l2, unpack('V', $__hbM, $t33)[1], 45);
$t35 = $t34;
if ($t35) { break 3; }
$t36 = $l0 + 548; if ($t36 + 4 > $__hbN) __oob($t36);
$l4 = unpack('V', $__hbM, $t36)[1];
$t37 = $l3 + 20; if ($t37 + 8 > $__hbN) __oob($t37);
$l8 = unpack('P', $__hbM, $t37)[1];
$t38 = $l3 + 8; if ($t38 + 8 > $__hbN) __oob($t38);
$l9 = unpack('P', $__hbM, $t38)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t39 = f246($l0);
$l0 = $t39;
break 2;
} while (false);
$t40 = $l3 + 8; if ($t40 + 4 > $__hbN) __oob($t40);
$t41 = $l3 + 12; if ($t41 + 4 > $__hbN) __oob($t41);
$t42 = f1366(unpack('V', $__hbM, $t40)[1], unpack('V', $__hbM, $t41)[1]);
$t43 = f270($l0, $t42);
$l0 = $t43;
} while (false);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
return $l0;
}

function f1363($l0, $l1) {
$t0 = f381($l0, $l1);
return $t0 ^ 1;
}

function f1364($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
do {
do {
$t0 = $l1 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) === 130);
if ($t1) { break 1; }
f1361(($l4 + 8) & 0xFFFFFFFF, $l1);
$t2 = $l4 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
$t3 = $l4 + 8; if ($t3 + 1 > $__hbN) __oob($t3);
$l6 = ord($__hbM[$t3]);
do {
do {
$t4 = $l3;
if ($t4) { break 1; }
f283($l1, 130);
break 2;
} while (false);
f780($l1, 130);
} while (false);
$t5 = $l1 + 544; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1 + 548; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = f756(unpack('V', $__hbM, $t5)[1], $l2, unpack('V', $__hbM, $t6)[1], $l6, $l5);
$t8 = $l0 + 4; $t9 = $t7; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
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
$t11 = $l0 + 12; $t12 = 4294967295; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 4; $t14 = $l2; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l1 + 548; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l0 + 8; $t17 = unpack('V', $__hbM, $t15)[1]; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$l1 = 1;
} while (false);
$t18 = $l0; $t19 = $l1; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$__hbG0 = ($l4 + 16) & 0xFFFFFFFF;
}

function f1365($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
$t0 = $l0 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) === 132);
if ($t1) { break 1; }
f830(($l3 + 8) & 0xFFFFFFFF, $l0);
$t2 = $l3 + 8; if ($t2 + 1 > $__hbN) __oob($t2);
$t3 = $l3 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
f1367(($l3 + 16) & 0xFFFFFFFF, ord($__hbM[$t2]), unpack('V', $__hbM, $t3)[1]);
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
$t6 = $l0 + 548; if ($t6 + 4 > $__hbN) __oob($t6);
$l2 = unpack('V', $__hbM, $t6)[1];
$t7 = f1368($l1, $l2);
f306(($l0 + 320) & 0xFFFFFFFF, $t7);
break 2;
} while (false);
f780($l0, 132);
$t8 = $l0 + 548; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
} while (false);
$t9 = $l3 + 16; $t10 = 64; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
$t11 = $l3 + 20; $t12 = ($l1 + 1) & 0xFFFFFFFF; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l3 + 28; $t14 = 4294967295; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3 + 24; $t16 = ($l2 + 4294967295) & 0xFFFFFFFF; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
} while (false);
$t17 = $l0 + 544; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l0 + 548; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = f821(unpack('V', $__hbM, $t17)[1], $l1, unpack('V', $__hbM, $t18)[1], ($l3 + 16) & 0xFFFFFFFF);
$l0 = $t19;
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
return $l0;
}

function f1366($l0, $l1) {
$t0 = f447(1080214, 41);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1080255, 37);
return $t2;
}

function f1367($l0, $l1, $l2) {
global $__hbM, $__hbN;
$t0 = $l0; $t1 = $l1; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l0 + 4; $t3 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
}

function f1368($l0, $l1) {
$t0 = f509(1081194, 5, 1081199, 62);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1369($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
f1321($l0, $l2);
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$l4 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
$t2 = ($l4 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
__copy($__hbM, ((unpack('V', $__hbM, $t3)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l1, $l4);
} while (false);
$t4 = $l0 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$l3 = unpack('V', $__hbM, $t4)[1];
} while (false);
$t5 = $l0 + 8; $t6 = ($l3 + $l2) & 0xFFFFFFFF; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
}

function f1370() {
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
}

function f1371() {
$t0 = f1307(88);
return $t0;
}

function f1372($l0, $l1, $l2) {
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
$t2 = ($l2 > 44739242);
if ($t2) { break 1; }
$l3 = __mul32($l2, 48);
do {
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = f2664(unpack('V', $__hbM, $t4)[1], unpack('V', $__hbM, $t5)[1], 4, __mul32($l4, 48), 4, $l3);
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

function f1373($l0, $l1) {
$t0 = f447(1074553, 22);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1074575, 27);
return $t2;
}

function f1374($l0, $l1) {
$t0 = f447(1074602, 22);
$t1 = f2633($t0, 1074624, 65);
$t2 = f2628($t1, $l0, $l1);
return $t2;
}

function f1375($l0, $l1) {
$t0 = f447(1073220, 57);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1073277, 97);
return $t2;
}

function f1376($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__hbG0 - 128) & 0xFFFFFFFF;
$__hbG0 = $l5;
$l6 = 0;
$t0 = $l5 + 40; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 32; $t3 = 4; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l1 + 544; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l5 + 44; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$l7 = ($l1 + 320) & 0xFFFFFFFF;
$l8 = 4;
$l9 = 0;
$l10 = 1;
$l11 = 0;
while (true) {
do {
do {
$t7 = $l1 + 296; if ($t7 + 8 > $__hbN) __oob($t7);
$l12 = ((unpack('P', $__hbM, $t7)[1]) & 0xFFFFFFFF);
$l13 = $l12 & 255;
$t8 = ($l13 < 2);
if ($t8) { break 1; }
$t9 = ($l13 === 133);
if ($t9) { break 1; }
$t10 = $l1 + 312; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = unpack('V', $__hbM, $t10)[1];
if ($t11) { break 1; }
$t12 = $l1 + 288; if ($t12 + 8 > $__hbN) __oob($t12);
$l15 = unpack('P', $__hbM, $t12)[1];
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
$t15 = $l1 + 296; if ($t15 + 1 > $__hbN) __oob($t15);
$t16 = ((ord($__hbM[$t15])) === 133);
if ($t16) { break 2; }
$t17 = $l1 + 288; if ($t17 + 4 > $__hbN) __oob($t17);
$l10 = unpack('V', $__hbM, $t17)[1];
break 3;
} while (false);
f295(($l5 + 24) & 0xFFFFFFFF, $l12);
$t18 = $l5 + 24; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l5 + 28; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = f296(1070248, 1, 1070196, 1, unpack('V', $__hbM, $t18)[1], unpack('V', $__hbM, $t19)[1], ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF), $l3, $l4);
f267($l1, $t20);
break 3;
} while (false);
$t21 = ($l6 === 0);
if ($t21) { break 2; }
$t22 = $l1 + 553; if ($t22 + 1 > $__hbN) __oob($t22);
$t23 = (ord($__hbM[$t22])) & 64;
if ($t23) { break 2; }
$t24 = f338(($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
f306($l7, $t24);
break 2;
} while (false);
$t25 = ($l11 === 0);
if ($t25) { break 2; }
$t26 = $l6 + 28; if ($t26 + 4 > $__hbN) __oob($t26);
$l13 = unpack('V', $__hbM, $t26)[1];
$t27 = $l6 + 24; if ($t27 + 4 > $__hbN) __oob($t27);
$l9 = unpack('V', $__hbM, $t27)[1];
do {
$t28 = $l6 + 44; if ($t28 + 4 > $__hbN) __oob($t28);
$l6 = unpack('V', $__hbM, $t28)[1];
$t29 = ($l6 === 0);
if ($t29) { break 1; }
$t30 = $l6; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = $l6 + 4; if ($t31 + 4 > $__hbN) __oob($t31);
f2787(($l5 + 16) & 0xFFFFFFFF, $l9, $l13, unpack('V', $__hbM, $t30)[1], unpack('V', $__hbM, $t31)[1]);
$t32 = $l5 + 20; if ($t32 + 4 > $__hbN) __oob($t32);
$l13 = unpack('V', $__hbM, $t32)[1];
$t33 = $l5 + 16; if ($t33 + 4 > $__hbN) __oob($t33);
$l9 = unpack('V', $__hbM, $t33)[1];
} while (false);
$t34 = f1379($l9, $l13);
f267($l1, $t34);
} while (false);
$t35 = $l5 + 40; if ($t35 + 8 > $__hbN) __oob($t35);
$t36 = $l0 + 8; $t37 = unpack('P', $__hbM, $t35)[1]; if ($t36 + 8 > $__hbN) __oob($t36);
__st64($__hbM, $t36, $t37);
$t38 = $l5 + 32; if ($t38 + 8 > $__hbN) __oob($t38);
$t39 = $l0; $t40 = unpack('P', $__hbM, $t38)[1]; if ($t39 + 8 > $__hbN) __oob($t39);
__st64($__hbM, $t39, $t40);
$t41 = $l0 + 16; $t42 = $l11; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
$__hbG0 = ($l5 + 128) & 0xFFFFFFFF;
return;
} while (false);
f838(($l5 + 48) & 0xFFFFFFFF, $l1);
do {
do {
do {
do {
$t43 = $l1 + 296; if ($t43 + 1 > $__hbN) __oob($t43);
$t44 = ((ord($__hbM[$t43])) === 102);
if ($t44) { break 1; }
$t45 = $l5 + 56; if ($t45 + 8 > $__hbN) __oob($t45);
$t46 = $l5 + 120; $t47 = unpack('P', $__hbM, $t45)[1]; if ($t46 + 8 > $__hbN) __oob($t46);
__st64($__hbM, $t46, $t47);
$t48 = $l5 + 48; if ($t48 + 8 > $__hbN) __oob($t48);
$t49 = $l5 + 112; $t50 = unpack('P', $__hbM, $t48)[1]; if ($t49 + 8 > $__hbN) __oob($t49);
__st64($__hbM, $t49, $t50);
f1380(($l5 + 64) & 0xFFFFFFFF, $l1, $l2, $l10, ($l5 + 112) & 0xFFFFFFFF);
do {
$t51 = $l5 + 40; if ($t51 + 4 > $__hbN) __oob($t51);
$t52 = ($l9 !== (unpack('V', $__hbM, $t51)[1]));
if ($t52) { break 1; }
$t53 = f1372(($l5 + 32) & 0xFFFFFFFF, $l9, 1);
$t54 = (($t53 & 255) !== 2);
if ($t54) { break 3; }
$t55 = $l5 + 32; if ($t55 + 4 > $__hbN) __oob($t55);
$l8 = unpack('V', $__hbM, $t55)[1];
$t56 = $l5 + 36; if ($t56 + 4 > $__hbN) __oob($t56);
$l9 = unpack('V', $__hbM, $t56)[1];
} while (false);
__copy($__hbM, ($l8 + (__mul32($l9, 48))) & 0xFFFFFFFF, ($l5 + 64) & 0xFFFFFFFF, 48);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$t57 = $l5 + 36; $t58 = $l9; if ($t57 + 4 > $__hbN) __oob($t57);
$__hbM[$t57] = chr($t58 & 255); $__hbM[$t57 + 1] = chr(($t58 >> 8) & 255); $__hbM[$t57 + 2] = chr(($t58 >> 16) & 255); $__hbM[$t57 + 3] = chr(($t58 >> 24) & 255);
$l11 = 0;
break 4;
} while (false);
f1108(($l5 + 64) & 0xFFFFFFFF, $l1);
$l11 = 0;
do {
$t59 = $l1 + 552; if ($t59 + 1 > $__hbN) __oob($t59);
$t60 = ((ord($__hbM[$t59])) === 0);
if ($t60) { break 1; }
$t61 = f963($l1);
$l11 = $t61;
$t62 = (($l2 & 255) > 1);
if ($t62) { break 1; }
$t63 = $l1 + 552; if ($t63 + 1 > $__hbN) __oob($t63);
$t64 = (ord($__hbM[$t63])) & 1;
if ($t64) { break 3; }
} while (false);
f2604(($l5 + 8) & 0xFFFFFFFF, ($l5 + 48) & 0xFFFFFFFF);
$t65 = $l5 + 12; if ($t65 + 4 > $__hbN) __oob($t65);
$l13 = __mul32((unpack('V', $__hbM, $t65)[1]), 20);
$t66 = $l5 + 8; if ($t66 + 4 > $__hbN) __oob($t66);
$l6 = unpack('V', $__hbM, $t66)[1];
while (true) {
$t67 = ($l13 === 0);
if ($t67) { break 3; }
$t68 = $l6; if ($t68 + 4 > $__hbN) __oob($t68);
$t69 = $l6 + 4; if ($t69 + 4 > $__hbN) __oob($t69);
$t70 = f1023(unpack('V', $__hbM, $t68)[1], unpack('V', $__hbM, $t69)[1]);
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
$t71 = $l1 + 548; if ($t71 + 4 > $__hbN) __oob($t71);
$l14 = unpack('V', $__hbM, $t71)[1];
$t72 = $l1 + 544; if ($t72 + 4 > $__hbN) __oob($t72);
$l12 = unpack('V', $__hbM, $t72)[1];
$t73 = $l5 + 56; if ($t73 + 8 > $__hbN) __oob($t73);
$t74 = $l5 + 120; $t75 = unpack('P', $__hbM, $t73)[1]; if ($t74 + 8 > $__hbN) __oob($t74);
__st64($__hbM, $t74, $t75);
$t76 = $l5 + 48; if ($t76 + 8 > $__hbN) __oob($t76);
$t77 = $l5 + 112; $t78 = unpack('P', $__hbM, $t76)[1]; if ($t77 + 8 > $__hbN) __oob($t77);
__st64($__hbM, $t77, $t78);
do {
do {
do {
$t79 = $l12 + 8; if ($t79 + 4 > $__hbN) __oob($t79);
$l13 = unpack('V', $__hbM, $t79)[1];
$t80 = $l13 + 16; if ($t80 + 4 > $__hbN) __oob($t80);
$l6 = unpack('V', $__hbM, $t80)[1];
$t81 = ($l6 < 52);
if ($t81) { break 1; }
$l6 = (($l6 + 4294967244) & 0xFFFFFFFF) & 4294967292;
$t82 = $l13; if ($t82 + 4 > $__hbN) __oob($t82);
$t83 = ($l6 < (unpack('V', $__hbM, $t82)[1]));
if ($t83) { break 1; }
$t84 = $l13 + 16; $t85 = $l6; if ($t84 + 4 > $__hbN) __oob($t84);
$__hbM[$t84] = chr($t85 & 255); $__hbM[$t84 + 1] = chr(($t85 >> 8) & 255); $__hbM[$t84 + 2] = chr(($t85 >> 16) & 255); $__hbM[$t84 + 3] = chr(($t85 >> 24) & 255);
break 2;
} while (false);
$t86 = f2853($l12, 4, 52);
$l6 = $t86;
$t87 = ($l6 === 0);
if ($t87) { break 2; }
} while (false);
$t88 = $l6 + 4; $t89 = $l14; if ($t88 + 4 > $__hbN) __oob($t88);
$__hbM[$t88] = chr($t89 & 255); $__hbM[$t88 + 1] = chr(($t89 >> 8) & 255); $__hbM[$t88 + 2] = chr(($t89 >> 16) & 255); $__hbM[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l6; $t91 = $l10; if ($t90 + 4 > $__hbN) __oob($t90);
$__hbM[$t90] = chr($t91 & 255); $__hbM[$t90 + 1] = chr(($t91 >> 8) & 255); $__hbM[$t90 + 2] = chr(($t91 >> 16) & 255); $__hbM[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l5 + 112; if ($t92 + 8 > $__hbN) __oob($t92);
$t93 = $l6 + 8; $t94 = unpack('P', $__hbM, $t92)[1]; if ($t93 + 8 > $__hbN) __oob($t93);
__st64($__hbM, $t93, $t94);
$t95 = $l5 + 120; if ($t95 + 8 > $__hbN) __oob($t95);
$t96 = $l6 + 16; $t97 = unpack('P', $__hbM, $t95)[1]; if ($t96 + 8 > $__hbN) __oob($t96);
__st64($__hbM, $t96, $t97);
$t98 = $l5 + 64; if ($t98 + 8 > $__hbN) __oob($t98);
$t99 = $l6 + 24; $t100 = unpack('P', $__hbM, $t98)[1]; if ($t99 + 8 > $__hbN) __oob($t99);
__st64($__hbM, $t99, $t100);
$t101 = $l5 + 72; if ($t101 + 8 > $__hbN) __oob($t101);
$t102 = $l6 + 32; $t103 = unpack('P', $__hbM, $t101)[1]; if ($t102 + 8 > $__hbN) __oob($t102);
__st64($__hbM, $t102, $t103);
$t104 = $l5 + 80; if ($t104 + 4 > $__hbN) __oob($t104);
$t105 = $l6 + 40; $t106 = unpack('V', $__hbM, $t104)[1]; if ($t105 + 4 > $__hbN) __oob($t105);
$__hbM[$t105] = chr($t106 & 255); $__hbM[$t105 + 1] = chr(($t106 >> 8) & 255); $__hbM[$t105 + 2] = chr(($t106 >> 16) & 255); $__hbM[$t105 + 3] = chr(($t106 >> 24) & 255);
$t107 = $l6 + 48; $t108 = 4294967295; if ($t107 + 4 > $__hbN) __oob($t107);
$__hbM[$t107] = chr($t108 & 255); $__hbM[$t107 + 1] = chr(($t108 >> 8) & 255); $__hbM[$t107 + 2] = chr(($t108 >> 16) & 255); $__hbM[$t107 + 3] = chr(($t108 >> 24) & 255);
$t109 = $l6 + 44; $t110 = $l11; if ($t109 + 4 > $__hbN) __oob($t109);
$__hbM[$t109] = chr($t110 & 255); $__hbM[$t109 + 1] = chr(($t110 >> 8) & 255); $__hbM[$t109 + 2] = chr(($t110 >> 16) & 255); $__hbM[$t109 + 3] = chr(($t110 >> 24) & 255);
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
}

function f1377($l0, $l1) {
$t0 = f447(1077506, 71);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1378($l0, $l1) {
$t0 = f447(1079314, 66);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1379($l0, $l1) {
$t0 = f447(1074321, 49);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1380($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l5;
f914(($l5 + 52) & 0xFFFFFFFF, $l1, 0, 0);
do {
do {
$t0 = $l1 + 552; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ord($__hbM[$t0]);
if ($t1) { break 1; }
$t2 = $l5 + 68; if ($t2 + 2 > $__hbN) __oob($t2);
$t3 = ((((ord($__hbM[$t2]) | (ord($__hbM[$t2 + 1]) << 8))) & 61439) === 0);
if ($t3) { break 2; }
f653($l1, ($l5 + 52) & 0xFFFFFFFF, 0, 1);
break 2;
} while (false);
$t4 = $l5 + 68; if ($t4 + 2 > $__hbN) __oob($t4);
$l6 = ($l2 & 255) ? 0 : 174;
$t5 = (((((ord($__hbM[$t4]) | (ord($__hbM[$t4 + 1]) << 8))) & ($l6 ^ 4294967295)) & 61439) === 0);
if ($t5) { break 1; }
f655($l1, ($l5 + 52) & 0xFFFFFFFF, $l6, 1);
} while (false);
f961(($l5 + 40) & 0xFFFFFFFF, $l1);
$t6 = $l5 + 44; if ($t6 + 4 > $__hbN) __oob($t6);
$l7 = unpack('V', $__hbM, $t6)[1];
$t7 = $l5 + 76; $t8 = $l7; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l5 + 40; if ($t9 + 1 > $__hbN) __oob($t9);
$l8 = ord($__hbM[$t9]);
$t10 = $l5 + 72; $t11 = $l8; if ($t10 + 1 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255);
do {
do {
do {
do {
do {
$t12 = $l1 + 552; if ($t12 + 1 > $__hbN) __oob($t12);
$t13 = ord($__hbM[$t12]);
if ($t13) { break 1; }
$t14 = f963($l1);
$l9 = $t14;
$t15 = f334($l1, 103);
$t16 = $t15;
if ($t16) { break 2; }
$l10 = 0;
$l11 = 255;
break 4;
} while (false);
$t17 = f334($l1, 126);
$l12 = $t17;
$t18 = f963($l1);
$l9 = $t18;
$t19 = f334($l1, 103);
$t20 = $t19;
if ($t20) { break 2; }
$l11 = 255;
$l10 = 0;
break 4;
} while (false);
$t21 = $l1 + 553; if ($t21 + 1 > $__hbN) __oob($t21);
$l6 = ord($__hbM[$t21]);
$t22 = $l1 + 553; $t23 = $l6 | 1; if ($t22 + 1 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255);
f316(($l5 + 32) & 0xFFFFFFFF, $l1);
$t24 = $l5 + 36; if ($t24 + 4 > $__hbN) __oob($t24);
$l10 = unpack('V', $__hbM, $t24)[1];
$t25 = $l5 + 32; if ($t25 + 1 > $__hbN) __oob($t25);
$l11 = ord($__hbM[$t25]);
$t26 = $l1 + 553; $t27 = $l6; if ($t26 + 1 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255);
break 2;
} while (false);
$t28 = $l1 + 553; if ($t28 + 1 > $__hbN) __oob($t28);
$l6 = ord($__hbM[$t28]);
$t29 = $l1 + 553; $t30 = $l6 | 1; if ($t29 + 1 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255);
f316(($l5 + 24) & 0xFFFFFFFF, $l1);
$t31 = $l5 + 28; if ($t31 + 4 > $__hbN) __oob($t31);
$l10 = unpack('V', $__hbM, $t31)[1];
$t32 = $l5 + 24; if ($t32 + 1 > $__hbN) __oob($t32);
$l11 = ord($__hbM[$t32]);
$t33 = $l1 + 553; $t34 = $l6; if ($t33 + 1 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255);
$t35 = ($l12 === 0);
if ($t35) { break 1; }
f2577(($l5 + 16) & 0xFFFFFFFF, ($l5 + 72) & 0xFFFFFFFF);
$t36 = $l5 + 16; if ($t36 + 4 > $__hbN) __oob($t36);
$t37 = $l5 + 20; if ($t37 + 4 > $__hbN) __oob($t37);
$t38 = f1381(unpack('V', $__hbM, $t36)[1], unpack('V', $__hbM, $t37)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t38);
$l12 = 1;
break 2;
} while (false);
$l12 = 0;
} while (false);
do {
do {
do {
$t39 = f1032(($l5 + 52) & 0xFFFFFFFF);
$t40 = (($t39 & 255) !== 255);
if ($t40) { break 1; }
$t41 = $l5 + 68; if ($t41 + 1 > $__hbN) __oob($t41);
$t42 = (((ord($__hbM[$t41])) & 160) === 0);
if ($t42) { break 3; }
$t43 = $l8 & 255;
if ($t43) { break 2; }
break 3;
} while (false);
$t44 = (($l8 & 255) === 0);
if ($t44) { break 2; }
} while (false);
$t45 = $l1 + 548; if ($t45 + 4 > $__hbN) __oob($t45);
$t46 = f1382($l3, unpack('V', $__hbM, $t45)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t46);
} while (false);
do {
do {
$t47 = (($l2 & 255) > 1);
if ($t47) { break 1; }
$t48 = $l1 + 552; if ($t48 + 1 > $__hbN) __oob($t48);
$t49 = (ord($__hbM[$t48])) & 1;
if ($t49) { break 2; }
} while (false);
f2604(($l5 + 8) & 0xFFFFFFFF, $l4);
$l13 = ($l1 + 320) & 0xFFFFFFFF;
$t50 = $l5 + 12; if ($t50 + 4 > $__hbN) __oob($t50);
$l6 = __mul32((unpack('V', $__hbM, $t50)[1]), 20);
$t51 = $l5 + 8; if ($t51 + 4 > $__hbN) __oob($t51);
$l2 = unpack('V', $__hbM, $t51)[1];
while (true) {
$t52 = ($l6 === 0);
if ($t52) { break 2; }
$t53 = $l2; if ($t53 + 4 > $__hbN) __oob($t53);
$t54 = $l2 + 4; if ($t54 + 4 > $__hbN) __oob($t54);
$t55 = f1023(unpack('V', $__hbM, $t53)[1], unpack('V', $__hbM, $t54)[1]);
f306($l13, $t55);
$l6 = ($l6 + 4294967276) & 0xFFFFFFFF;
$l2 = ($l2 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t56 = $l1 + 548; if ($t56 + 4 > $__hbN) __oob($t56);
$l6 = unpack('V', $__hbM, $t56)[1];
$t57 = $l1 + 544; if ($t57 + 4 > $__hbN) __oob($t57);
$l14 = unpack('V', $__hbM, $t57)[1];
$t58 = f1032(($l5 + 52) & 0xFFFFFFFF);
$l13 = $t58;
$t59 = $l5 + 68; if ($t59 + 2 > $__hbN) __oob($t59);
$l2 = (ord($__hbM[$t59]) | (ord($__hbM[$t59 + 1]) << 8));
do {
do {
do {
$t60 = (($l11 & 255) !== 255);
if ($t60) { break 1; }
$l1 = 0;
break 2;
} while (false);
do {
do {
$t61 = $l14 + 8; if ($t61 + 4 > $__hbN) __oob($t61);
$l15 = unpack('V', $__hbM, $t61)[1];
$t62 = $l15 + 16; if ($t62 + 4 > $__hbN) __oob($t62);
$l1 = unpack('V', $__hbM, $t62)[1];
$t63 = ($l1 < 8);
if ($t63) { break 1; }
$l1 = (($l1 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t64 = $l15; if ($t64 + 4 > $__hbN) __oob($t64);
$t65 = ($l1 < (unpack('V', $__hbM, $t64)[1]));
if ($t65) { break 1; }
$t66 = $l15 + 16; $t67 = $l1; if ($t66 + 4 > $__hbN) __oob($t66);
$__hbM[$t66] = chr($t67 & 255); $__hbM[$t66 + 1] = chr(($t67 >> 8) & 255); $__hbM[$t66 + 2] = chr(($t67 >> 16) & 255); $__hbM[$t66 + 3] = chr(($t67 >> 24) & 255);
break 2;
} while (false);
$t68 = f2853($l14, 4, 8);
$l1 = $t68;
$t69 = ($l1 === 0);
if ($t69) { break 3; }
} while (false);
$t70 = $l1 + 4; $t71 = $l10; if ($t70 + 4 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255); $__hbM[$t70 + 1] = chr(($t71 >> 8) & 255); $__hbM[$t70 + 2] = chr(($t71 >> 16) & 255); $__hbM[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l1; $t73 = $l11; if ($t72 + 1 > $__hbN) __oob($t72);
$__hbM[$t72] = chr($t73 & 255);
} while (false);
$t74 = $l0 + 4; $t75 = $l6; if ($t74 + 4 > $__hbN) __oob($t74);
$__hbM[$t74] = chr($t75 & 255); $__hbM[$t74 + 1] = chr(($t75 >> 8) & 255); $__hbM[$t74 + 2] = chr(($t75 >> 16) & 255); $__hbM[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l0; $t77 = $l3; if ($t76 + 4 > $__hbN) __oob($t76);
$__hbM[$t76] = chr($t77 & 255); $__hbM[$t76 + 1] = chr(($t77 >> 8) & 255); $__hbM[$t76 + 2] = chr(($t77 >> 16) & 255); $__hbM[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l0 + 45; $t79 = $l13; if ($t78 + 1 > $__hbN) __oob($t78);
$__hbM[$t78] = chr($t79 & 255);
$t80 = $l0 + 44; $t81 = $l12; if ($t80 + 1 > $__hbN) __oob($t80);
$__hbM[$t80] = chr($t81 & 255);
$t82 = $l0 + 40; $t83 = 4294967295; if ($t82 + 4 > $__hbN) __oob($t82);
$__hbM[$t82] = chr($t83 & 255); $__hbM[$t82 + 1] = chr(($t83 >> 8) & 255); $__hbM[$t82 + 2] = chr(($t83 >> 16) & 255); $__hbM[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l0 + 36; $t85 = $l1; if ($t84 + 4 > $__hbN) __oob($t84);
$__hbM[$t84] = chr($t85 & 255); $__hbM[$t84 + 1] = chr(($t85 >> 8) & 255); $__hbM[$t84 + 2] = chr(($t85 >> 16) & 255); $__hbM[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l0 + 32; $t87 = $l9; if ($t86 + 4 > $__hbN) __oob($t86);
$__hbM[$t86] = chr($t87 & 255); $__hbM[$t86 + 1] = chr(($t87 >> 8) & 255); $__hbM[$t86 + 2] = chr(($t87 >> 16) & 255); $__hbM[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l0 + 28; $t89 = $l7; if ($t88 + 4 > $__hbN) __oob($t88);
$__hbM[$t88] = chr($t89 & 255); $__hbM[$t88 + 1] = chr(($t89 >> 8) & 255); $__hbM[$t88 + 2] = chr(($t89 >> 16) & 255); $__hbM[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l0 + 24; $t91 = $l8; if ($t90 + 1 > $__hbN) __oob($t90);
$__hbM[$t90] = chr($t91 & 255);
$t92 = $l4; if ($t92 + 8 > $__hbN) __oob($t92);
$t93 = $l0 + 8; $t94 = unpack('P', $__hbM, $t92)[1]; if ($t93 + 8 > $__hbN) __oob($t93);
__st64($__hbM, $t93, $t94);
$t95 = $l4 + 8; if ($t95 + 8 > $__hbN) __oob($t95);
$t96 = $l0 + 16; $t97 = unpack('P', $__hbM, $t95)[1]; if ($t96 + 8 > $__hbN) __oob($t96);
__st64($__hbM, $t96, $t97);
$t98 = $l0 + 47; $t99 = ($l2 & 128) >> (7 & 31); if ($t98 + 1 > $__hbN) __oob($t98);
$__hbM[$t98] = chr($t99 & 255);
$t100 = $l0 + 46; $t101 = ($l2 >> (5 & 31)) & 1; if ($t100 + 1 > $__hbN) __oob($t100);
$__hbM[$t100] = chr($t101 & 255);
$__hbG0 = ($l5 + 80) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f1381($l0, $l1) {
$t0 = f509(1083243, 4, 1083247, 59);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1382($l0, $l1) {
$t0 = f509(1082444, 4, 1082448, 65);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f1383($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
while (true) {
do {
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$t1 = $l0; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ord($__hbM[$t1]);
if ($t2) { break 2; }
do {
$t3 = (($l0 + 4) & 0xFFFFFFFF); if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = unpack('V', $__hbM, $t3)[1];
$t4 = $l3 + 8; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = ((ord($__hbM[$t4])) !== 1);
if ($t5) { break 1; }
$t6 = $l3 + 12; if ($t6 + 4 > $__hbN) __oob($t6);
$l3 = unpack('V', $__hbM, $t6)[1];
$t7 = $l3 + 16; if ($t7 + 8 > $__hbN) __oob($t7);
$t8 = $l2 + 8; $t9 = unpack('P', $__hbM, $t7)[1]; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$t10 = f693(($l2 + 8) & 0xFFFFFFFF, 1068392);
$t11 = ($t10 === 0);
if ($t11) { break 3; }
$t12 = $l3 + 36; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l2 + 8; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = f693(($l2 + 8) & 0xFFFFFFFF, 1068404);
$t16 = $t15;
if ($t16) { break 2; }
break 3;
} while (false);
$t17 = $l3 + 12; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = (unpack('V', $__hbM, $t17)[1]) + 8; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l2 + 8; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = f693(($l2 + 8) & 0xFFFFFFFF, 1068380);
$t22 = ($t21 === 0);
if ($t22) { break 2; }
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
$s0 = (int)(($l1 !== 0));
return $s0;
} while (false);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f1384($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0 + 548; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 304; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0 + 308; if ($t2 + 4 > $__hbN) __oob($t2);
f746(($l1 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t0)[1], unpack('V', $__hbM, $t1)[1], unpack('V', $__hbM, $t2)[1]);
$l0 = 0;
do {
$t3 = $l1 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l2 = unpack('V', $__hbM, $t3)[1];
$t4 = ($l2 === 0);
if ($t4) { break 1; }
$t5 = $l1 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
$l3 = unpack('V', $__hbM, $t5)[1];
$t6 = f2825($l2, $l3, 1068412, 3);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
f522($l1, $l2, $l3, 3, 1068416);
$t8 = $l1; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l1 + 4; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = f399(unpack('V', $__hbM, $t8)[1], unpack('V', $__hbM, $t9)[1], 1068432, 3);
$l0 = $t10;
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
}

function f1385($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l1 = 0;
do {
$t0 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ord($__hbM[$t0]);
if ($t1) { break 1; }
$l1 = 1;
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$l0 = unpack('V', $__hbM, $t2)[1];
$t3 = $l0 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l2 = unpack('V', $__hbM, $t3)[1];
$t4 = $l0 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$l0 = unpack('V', $__hbM, $t4)[1];
$t5 = f586($l2, $l0, 1071398, 4);
$t6 = $t5;
if ($t6) { break 1; }
$t7 = f586($l2, $l0, 1071402, 4);
$t8 = $t7;
if ($t8) { break 1; }
$t9 = f586($l2, $l0, 1071406, 2);
$t10 = $t9;
if ($t10) { break 1; }
$t11 = f586($l2, $l0, 1071408, 3);
$t12 = $t11;
if ($t12) { break 1; }
$t13 = f586($l2, $l0, 1071411, 5);
$t14 = $t13;
if ($t14) { break 1; }
$t15 = f586($l2, $l0, 1071416, 2);
$t16 = $t15;
if ($t16) { break 1; }
$t17 = f586($l2, $l0, 1071418, 3);
$t18 = $t17;
if ($t18) { break 1; }
$t19 = f586($l2, $l0, 1071421, 5);
$t20 = $t19;
if ($t20) { break 1; }
$t21 = f586($l2, $l0, 1071426, 4);
$t22 = $t21;
if ($t22) { break 1; }
$t23 = f586($l2, $l0, 1069729, 4);
$t24 = $t23;
if ($t24) { break 1; }
$t25 = f586($l2, $l0, 1071430, 5);
$t26 = $t25;
if ($t26) { break 1; }
$t27 = f586($l2, $l0, 1069922, 6);
$t28 = $t27;
if ($t28) { break 1; }
$t29 = f586($l2, $l0, 1071435, 5);
$t30 = $t29;
if ($t30) { break 1; }
$t31 = f586($l2, $l0, 1071440, 3);
$l1 = $t31;
} while (false);
return $l1;
}

function f1386($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l1 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0 + 48; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 288; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = $l0 + 56; $t3 = ((unpack('V', $__hbM, $t0)[1]) + $l2) & 0xFFFFFFFF; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
f796($l0);
$t4 = $l0 + 288; if ($t4 + 8 > $__hbN) __oob($t4);
$l6 = unpack('P', $__hbM, $t4)[1];
$t5 = $l0 + 304; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 308; if ($t6 + 4 > $__hbN) __oob($t6);
f2784(($l1 + 16) & 0xFFFFFFFF, ($l6 & 0xFFFFFFFF), ((__shru64($l6, 32)) & 0xFFFFFFFF), unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1]);
$t7 = $l1 + 16; if ($t7 + 8 > $__hbN) __oob($t7);
$l7 = unpack('P', $__hbM, $t7)[1];
f337($l0);
$t8 = $l1 + 40; $t9 = 4294967295; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l1 + 32; $t11 = $l7; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
$t12 = $l1 + 24; $t13 = $l6; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$t14 = f425($l0, ($l1 + 24) & 0xFFFFFFFF);
$l3 = $t14;
$l4 = 255;
$l5 = 0;
do {
$t15 = $l0 + 296; if ($t15 + 1 > $__hbN) __oob($t15);
$t16 = ((ord($__hbM[$t15])) !== 103);
if ($t16) { break 1; }
f1387(($l1 + 8) & 0xFFFFFFFF, $l0);
$t17 = $l1 + 12; if ($t17 + 4 > $__hbN) __oob($t17);
$l5 = unpack('V', $__hbM, $t17)[1];
$t18 = $l1 + 8; if ($t18 + 1 > $__hbN) __oob($t18);
$l4 = ord($__hbM[$t18]);
} while (false);
$t19 = $l0 + 544; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = $l0 + 548; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = f814(unpack('V', $__hbM, $t19)[1], $l2, unpack('V', $__hbM, $t20)[1], 0, $l3, $l4, $l5);
$l0 = $t21;
$__hbG0 = ($l1 + 48) & 0xFFFFFFFF;
return $l0;
}

function f1387($l0, $l1) {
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
$l2 = ($__hbG0 - 96) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 308; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 292; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$l5 = (($l3 > $l4)) ? $l3 : $l4;
$t2 = $l1 + 304; if ($t2 + 4 > $__hbN) __oob($t2);
$l6 = unpack('V', $__hbM, $t2)[1];
$l3 = $l4;
while (true) {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t3 = ($l5 === $l3);
if ($t3) { break 1; }
$t4 = (($l6 + $l3) & 0xFFFFFFFF); if ($t4 + 1 > $__hbN) __oob($t4);
$l7 = ord($__hbM[$t4]);
$t5 = ((($l7 + 4294967287) & 0xFFFFFFFF) < 2);
if ($t5) { break 9; }
do {
$t6 = ($l7 + 4294967264) & 0xFFFFFFFF;
if ($t6 === 0) { break 10; } elseif ($t6 === 1) { break 3; } elseif ($t6 === 2) { break 2; } else { break 1; }
} while (false);
$t7 = ($l7 === 13);
if ($t7) { break 9; }
do {
$t8 = ($l7 + 4294967236) & 0xFFFFFFFF;
if ($t8 === 0) { break 2; } elseif ($t8 === 1) { break 3; } elseif ($t8 === 2) { break 2; } else { break 1; }
} while (false);
do {
$t9 = ($l7 + 4294967173) & 0xFFFFFFFF;
if ($t9 === 0) { break 2; } elseif ($t9 === 1) { break 3; } elseif ($t9 === 2) { break 2; } else { break 1; }
} while (false);
$t10 = ($l7 === 39);
if ($t10) { break 1; }
$t11 = ($l7 !== 96);
if ($t11) { break 2; }
} while (false);
f798($l1, 103);
$t12 = $l1 + 288; if ($t12 + 8 > $__hbN) __oob($t12);
$l8 = unpack('P', $__hbM, $t12)[1];
do {
$t13 = $l1 + 296; if ($t13 + 8 > $__hbN) __oob($t13);
$l3 = (((unpack('P', $__hbM, $t13)[1]) & 0xFFFFFFFF)) & 255;
$t14 = ($l3 + 4294967136) & 0xFFFFFFFF;
if ($t14 === 0) { break 4; } elseif ($t14 === 1) { break 3; } elseif ($t14 === 2) { break 6; } elseif ($t14 === 3) { break 6; } else { break 1; }
} while (false);
$t15 = ($l3 + 4294967189) & 0xFFFFFFFF;
if ($t15 === 0) { break 3; } elseif ($t15 === 1) { break 2; } elseif ($t15 === 2) { break 4; } else { break 2; }
} while (false);
$t16 = $l1 + 548; $t17 = $l4; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 48; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l1 + 56; $t20 = ((unpack('V', $__hbM, $t18)[1]) + $l3) & 0xFFFFFFFF; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
f805($l1);
$t21 = $l1 + 288; if ($t21 + 8 > $__hbN) __oob($t21);
$l8 = unpack('P', $__hbM, $t21)[1];
$t22 = $l1 + 304; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = $l1 + 308; if ($t23 + 4 > $__hbN) __oob($t23);
f2784(($l2 + 24) & 0xFFFFFFFF, ($l8 & 0xFFFFFFFF), ((__shru64($l8, 32)) & 0xFFFFFFFF), unpack('V', $__hbM, $t22)[1], unpack('V', $__hbM, $t23)[1]);
$t24 = $l2 + 24; if ($t24 + 8 > $__hbN) __oob($t24);
$l9 = unpack('P', $__hbM, $t24)[1];
f337($l1);
$l3 = 0;
$t25 = $l2 + 60; $t26 = 0; if ($t25 + 1 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255);
$t27 = $l2 + 56; $t28 = 4294967295; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l2 + 48; $t30 = 0; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l2 + 40; $t32 = $l9; if ($t31 + 8 > $__hbN) __oob($t31);
__st64($__hbM, $t31, $t32);
$t33 = $l2 + 32; $t34 = $l8; if ($t33 + 8 > $__hbN) __oob($t33);
__st64($__hbM, $t33, $t34);
$t35 = f382($l1, ($l2 + 32) & 0xFFFFFFFF);
$l7 = $t35;
break 6;
} while (false);
$t36 = $l1 + 308; if ($t36 + 4 > $__hbN) __oob($t36);
$l3 = ($l8 & 0xFFFFFFFF);
$t37 = ((unpack('V', $__hbM, $t36)[1]) <= $l3);
if ($t37) { break 4; }
do {
do {
$t38 = $l1 + 304; if ($t38 + 4 > $__hbN) __oob($t38);
$t39 = (((unpack('V', $__hbM, $t38)[1]) + $l3) & 0xFFFFFFFF); if ($t39 + 1 > $__hbN) __oob($t39);
$l7 = ord($__hbM[$t39]);
$t40 = ($l7 + 4294967236) & 0xFFFFFFFF;
if ($t40 === 0) { break 6; } elseif ($t40 === 1) { break 2; } elseif ($t40 === 2) { break 6; } else { break 1; }
} while (false);
$t41 = ($l7 === 47);
if ($t41) { break 5; }
$t42 = ($l7 === 125);
if ($t42) { break 5; }
} while (false);
$t43 = $l1 + 48; if ($t43 + 4 > $__hbN) __oob($t43);
$t44 = $l1 + 56; $t45 = ((unpack('V', $__hbM, $t43)[1]) + $l3) & 0xFFFFFFFF; if ($t44 + 4 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255); $__hbM[$t44 + 1] = chr(($t45 >> 8) & 255); $__hbM[$t44 + 2] = chr(($t45 >> 16) & 255); $__hbM[$t44 + 3] = chr(($t45 >> 24) & 255);
f805($l1);
$t46 = $l1 + 288; if ($t46 + 8 > $__hbN) __oob($t46);
$l8 = unpack('P', $__hbM, $t46)[1];
$t47 = $l1 + 304; if ($t47 + 4 > $__hbN) __oob($t47);
$t48 = $l1 + 308; if ($t48 + 4 > $__hbN) __oob($t48);
f2784($l2, ($l8 & 0xFFFFFFFF), ((__shru64($l8, 32)) & 0xFFFFFFFF), unpack('V', $__hbM, $t47)[1], unpack('V', $__hbM, $t48)[1]);
$t49 = $l2; if ($t49 + 8 > $__hbN) __oob($t49);
$l9 = unpack('P', $__hbM, $t49)[1];
f337($l1);
$l3 = 0;
$t50 = $l2 + 60; $t51 = 0; if ($t50 + 1 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255);
$t52 = $l2 + 56; $t53 = 4294967295; if ($t52 + 4 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255); $__hbM[$t52 + 1] = chr(($t53 >> 8) & 255); $__hbM[$t52 + 2] = chr(($t53 >> 16) & 255); $__hbM[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l2 + 48; $t55 = 0; if ($t54 + 4 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255); $__hbM[$t54 + 1] = chr(($t55 >> 8) & 255); $__hbM[$t54 + 2] = chr(($t55 >> 16) & 255); $__hbM[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l2 + 40; $t57 = $l9; if ($t56 + 8 > $__hbN) __oob($t56);
__st64($__hbM, $t56, $t57);
$t58 = $l2 + 32; $t59 = $l8; if ($t58 + 8 > $__hbN) __oob($t58);
__st64($__hbM, $t58, $t59);
$t60 = f382($l1, ($l2 + 32) & 0xFFFFFFFF);
$l7 = $t60;
break 5;
} while (false);
f1356(($l2 + 16) & 0xFFFFFFFF, $l1);
$t61 = $l2 + 20; if ($t61 + 4 > $__hbN) __oob($t61);
$l7 = unpack('V', $__hbM, $t61)[1];
$t62 = $l2 + 16; if ($t62 + 1 > $__hbN) __oob($t62);
$l3 = ord($__hbM[$t62]);
break 4;
} while (false);
f337($l1);
$l3 = 1;
$t63 = f749($l1, ($l8 & 0xFFFFFFFF), 0);
$l7 = $t63;
break 3;
} while (false);
f867(($l2 + 32) & 0xFFFFFFFF, $l1, 0);
$t64 = f424($l1, ($l2 + 32) & 0xFFFFFFFF);
$l3 = $t64;
$t65 = $l1 + 548; if ($t65 + 4 > $__hbN) __oob($t65);
$l7 = unpack('V', $__hbM, $t65)[1];
$t66 = $l1 + 544; if ($t66 + 4 > $__hbN) __oob($t66);
$l5 = unpack('V', $__hbM, $t66)[1];
$t67 = $l2 + 80; $t68 = 6; if ($t67 + 1 > $__hbN) __oob($t67);
$__hbM[$t67] = chr($t68 & 255);
$t69 = $l2 + 84; $t70 = $l3; if ($t69 + 4 > $__hbN) __oob($t69);
$__hbM[$t69] = chr($t70 & 255); $__hbM[$t69 + 1] = chr(($t70 >> 8) & 255); $__hbM[$t69 + 2] = chr(($t70 >> 16) & 255); $__hbM[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = f821($l5, ($l8 & 0xFFFFFFFF), $l7, ($l2 + 80) & 0xFFFFFFFF);
$l7 = $t71;
$l3 = 1;
break 2;
} while (false);
f262(($l2 + 8) & 0xFFFFFFFF, $l1);
$t72 = $l2 + 12; if ($t72 + 4 > $__hbN) __oob($t72);
$l7 = unpack('V', $__hbM, $t72)[1];
$t73 = $l2 + 8; if ($t73 + 1 > $__hbN) __oob($t73);
$l3 = ord($__hbM[$t73]);
} while (false);
$t74 = $l0; $t75 = $l3; if ($t74 + 1 > $__hbN) __oob($t74);
$__hbM[$t74] = chr($t75 & 255);
$t76 = $l0 + 4; $t77 = $l7; if ($t76 + 4 > $__hbN) __oob($t76);
$__hbM[$t76] = chr($t77 & 255); $__hbM[$t76 + 1] = chr(($t77 >> 8) & 255); $__hbM[$t76 + 2] = chr(($t77 >> 16) & 255); $__hbM[$t76 + 3] = chr(($t77 >> 24) & 255);
$__hbG0 = ($l2 + 96) & 0xFFFFFFFF;
return;
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

