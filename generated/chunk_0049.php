<?php
namespace AstroValidation;
function f1645($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
do {
$t8 = $l1 + 8; if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = ((ord($__hbM[$t8])) !== 64);
if ($t9) { break 1; }
f1615($l0, ($l1 + 12) & 0xFFFFFFFF);
break 2;
} while (false);
f1617($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t10 = $l1 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l2 === 0);
if ($t11) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t12 = $l0 + 8; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = ($l2 - (unpack('V', $__hbM, $t12)[1])) & 0xFFFFFFFF;
$t13 = $l0 + 12; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = ($l2 < (unpack('V', $__hbM, $t13)[1]));
if ($t14) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t15 = $l0 + 16; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l1; $t17 = ((unpack('V', $__hbM, $t15)[1]) + $l2) & 0xFFFFFFFF; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
} while (false);
}

function f1646($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1617($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1647($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1705($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1648($l0, $l1) {
global $__hbM, $__hbN;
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
$t0 = $l1; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ord($__hbM[$t0]);
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 4; } elseif ($t1 === 3) { break 5; } elseif ($t1 === 4) { break 6; } elseif ($t1 === 5) { break 7; } elseif ($t1 === 6) { break 8; } elseif ($t1 === 7) { break 9; } elseif ($t1 === 8) { break 10; } elseif ($t1 === 9) { break 11; } elseif ($t1 === 10) { break 12; } elseif ($t1 === 11) { break 13; } elseif ($t1 === 12) { break 14; } elseif ($t1 === 13) { break 15; } elseif ($t1 === 14) { break 16; } elseif ($t1 === 15) { break 17; } elseif ($t1 === 16) { break 18; } elseif ($t1 === 17) { break 19; } elseif ($t1 === 18) { break 1; } elseif ($t1 === 19) { break 1; } elseif ($t1 === 20) { break 1; } elseif ($t1 === 21) { break 1; } elseif ($t1 === 22) { break 1; } elseif ($t1 === 23) { break 1; } elseif ($t1 === 24) { break 1; } elseif ($t1 === 25) { break 1; } elseif ($t1 === 26) { break 1; } elseif ($t1 === 27) { break 1; } elseif ($t1 === 28) { break 1; } elseif ($t1 === 29) { break 1; } elseif ($t1 === 30) { break 1; } elseif ($t1 === 31) { break 1; } elseif ($t1 === 32) { break 20; } elseif ($t1 === 33) { break 20; } elseif ($t1 === 34) { break 20; } elseif ($t1 === 35) { break 20; } elseif ($t1 === 36) { break 20; } elseif ($t1 === 37) { break 20; } elseif ($t1 === 38) { break 20; } elseif ($t1 === 39) { break 20; } elseif ($t1 === 40) { break 20; } elseif ($t1 === 41) { break 1; } elseif ($t1 === 42) { break 1; } elseif ($t1 === 43) { break 1; } elseif ($t1 === 44) { break 1; } elseif ($t1 === 45) { break 1; } elseif ($t1 === 46) { break 1; } elseif ($t1 === 47) { break 1; } elseif ($t1 === 48) { break 1; } elseif ($t1 === 49) { break 1; } elseif ($t1 === 50) { break 1; } elseif ($t1 === 51) { break 1; } elseif ($t1 === 52) { break 1; } elseif ($t1 === 53) { break 1; } elseif ($t1 === 54) { break 1; } elseif ($t1 === 55) { break 1; } elseif ($t1 === 56) { break 1; } elseif ($t1 === 57) { break 1; } elseif ($t1 === 58) { break 1; } elseif ($t1 === 59) { break 1; } elseif ($t1 === 60) { break 1; } elseif ($t1 === 61) { break 1; } elseif ($t1 === 62) { break 1; } elseif ($t1 === 63) { break 1; } elseif ($t1 === 64) { break 21; } elseif ($t1 === 65) { break 21; } elseif ($t1 === 66) { break 21; } elseif ($t1 === 67) { break 21; } elseif ($t1 === 68) { break 21; } elseif ($t1 === 69) { break 21; } else { break 2; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l1 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
f1649($l0, unpack('V', $__hbM, $t2)[1]);
return;
} while (false);
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
f1650($l0, unpack('V', $__hbM, $t3)[1]);
return;
} while (false);
$t4 = $l1 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
f1650($l0, unpack('V', $__hbM, $t4)[1]);
return;
} while (false);
$t5 = $l1 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
f1615($l0, unpack('V', $__hbM, $t5)[1]);
return;
} while (false);
$t6 = $l1 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
f1651($l0, unpack('V', $__hbM, $t6)[1]);
return;
} while (false);
$t7 = $l1 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
f1615($l0, unpack('V', $__hbM, $t7)[1]);
return;
} while (false);
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
f1646($l0, unpack('V', $__hbM, $t8)[1]);
return;
} while (false);
$t9 = $l1 + 4; if ($t9 + 4 > $__hbN) __oob($t9);
f1652($l0, unpack('V', $__hbM, $t9)[1]);
return;
} while (false);
$t10 = $l1 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
f1652($l0, unpack('V', $__hbM, $t10)[1]);
return;
} while (false);
$t11 = $l1 + 4; if ($t11 + 4 > $__hbN) __oob($t11);
f1653($l0, unpack('V', $__hbM, $t11)[1]);
return;
} while (false);
$t12 = $l1 + 4; if ($t12 + 4 > $__hbN) __oob($t12);
f1654($l0, unpack('V', $__hbM, $t12)[1]);
return;
} while (false);
$t13 = $l1 + 4; if ($t13 + 4 > $__hbN) __oob($t13);
f1655($l0, unpack('V', $__hbM, $t13)[1]);
return;
} while (false);
$t14 = $l1 + 4; if ($t14 + 4 > $__hbN) __oob($t14);
f1656($l0, unpack('V', $__hbM, $t14)[1]);
return;
} while (false);
$t15 = $l1 + 4; if ($t15 + 4 > $__hbN) __oob($t15);
f1657($l0, unpack('V', $__hbM, $t15)[1]);
return;
} while (false);
$t16 = $l1 + 4; if ($t16 + 4 > $__hbN) __oob($t16);
f1646($l0, unpack('V', $__hbM, $t16)[1]);
return;
} while (false);
$t17 = $l1 + 4; if ($t17 + 4 > $__hbN) __oob($t17);
f1658($l0, unpack('V', $__hbM, $t17)[1]);
return;
} while (false);
$t18 = $l1 + 4; if ($t18 + 4 > $__hbN) __oob($t18);
f1659($l0, unpack('V', $__hbM, $t18)[1]);
return;
} while (false);
$t19 = $l1 + 4; if ($t19 + 4 > $__hbN) __oob($t19);
f1659($l0, unpack('V', $__hbM, $t19)[1]);
return;
} while (false);
f1660($l0, $l1);
return;
} while (false);
f1661($l0, $l1);
}

function f1649($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1719($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1650($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
$t8 = $l1 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = ((unpack('V', $__hbM, $t8)[1]) === 0);
if ($t9) { break 1; }
f1615($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t10 = $l1 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l2 === 0);
if ($t11) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t12 = $l0 + 8; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = ($l2 - (unpack('V', $__hbM, $t12)[1])) & 0xFFFFFFFF;
$t13 = $l0 + 12; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = ($l2 < (unpack('V', $__hbM, $t13)[1]));
if ($t14) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t15 = $l0 + 16; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l1; $t17 = ((unpack('V', $__hbM, $t15)[1]) + $l2) & 0xFFFFFFFF; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
} while (false);
}

function f1651($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1648($l0, ($l1 + 8) & 0xFFFFFFFF);
f1617($l0, ($l1 + 16) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1652($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1747($l0, ($l1 + 8) & 0xFFFFFFFF);
f1617($l0, ($l1 + 16) & 0xFFFFFFFF);
f1648($l0, ($l1 + 24) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1653($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
$t8 = $l1 + 8; if ($t8 + 1 > $__hbN) __oob($t8);
$l2 = ord($__hbM[$t8]);
$t9 = ($l2 === 255);
if ($t9) { break 1; }
do {
$t10 = ($l2 !== 64);
if ($t10) { break 1; }
$t11 = $l1 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
f1685($l0, unpack('V', $__hbM, $t11)[1]);
break 2;
} while (false);
f1617($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t12 = $l1 + 16; if ($t12 + 1 > $__hbN) __oob($t12);
$t13 = ((ord($__hbM[$t12])) === 255);
if ($t13) { break 1; }
f1617($l0, ($l1 + 16) & 0xFFFFFFFF);
} while (false);
do {
$t14 = $l1 + 24; if ($t14 + 1 > $__hbN) __oob($t14);
$t15 = ((ord($__hbM[$t14])) === 255);
if ($t15) { break 1; }
f1617($l0, ($l1 + 24) & 0xFFFFFFFF);
} while (false);
f1648($l0, ($l1 + 32) & 0xFFFFFFFF);
do {
$t16 = $l1 + 4; if ($t16 + 4 > $__hbN) __oob($t16);
$l2 = unpack('V', $__hbM, $t16)[1];
$t17 = ($l2 === 0);
if ($t17) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t18 = $l0 + 8; if ($t18 + 4 > $__hbN) __oob($t18);
$l2 = ($l2 - (unpack('V', $__hbM, $t18)[1])) & 0xFFFFFFFF;
$t19 = $l0 + 12; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = ($l2 < (unpack('V', $__hbM, $t19)[1]));
if ($t20) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t21 = $l0 + 16; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = $l1; $t23 = ((unpack('V', $__hbM, $t21)[1]) + $l2) & 0xFFFFFFFF; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
} while (false);
}

function f1654($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1617($l0, ($l1 + 8) & 0xFFFFFFFF);
f1648($l0, ($l1 + 16) & 0xFFFFFFFF);
do {
$t8 = $l1 + 24; if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = ((ord($__hbM[$t8])) === 255);
if ($t9) { break 1; }
f1648($l0, ($l1 + 24) & 0xFFFFFFFF);
} while (false);
do {
$t10 = $l1 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l2 === 0);
if ($t11) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t12 = $l0 + 8; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = ($l2 - (unpack('V', $__hbM, $t12)[1])) & 0xFFFFFFFF;
$t13 = $l0 + 12; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = ($l2 < (unpack('V', $__hbM, $t13)[1]));
if ($t14) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t15 = $l0 + 16; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l1; $t17 = ((unpack('V', $__hbM, $t15)[1]) + $l2) & 0xFFFFFFFF; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
} while (false);
}

function f1655($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1615($l0, ($l1 + 8) & 0xFFFFFFFF);
f1648($l0, ($l1 + 32) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1656($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
$t8 = $l1 + 8; if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = ((ord($__hbM[$t8])) === 255);
if ($t9) { break 1; }
f1617($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t10 = $l1 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l2 === 0);
if ($t11) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t12 = $l0 + 8; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = ($l2 - (unpack('V', $__hbM, $t12)[1])) & 0xFFFFFFFF;
$t13 = $l0 + 12; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = ($l2 < (unpack('V', $__hbM, $t13)[1]));
if ($t14) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t15 = $l0 + 16; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l1; $t17 = ((unpack('V', $__hbM, $t15)[1]) + $l2) & 0xFFFFFFFF; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
} while (false);
}

function f1657($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1617($l0, ($l1 + 8) & 0xFFFFFFFF);
$t8 = $l1 + 20; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = __mul32((unpack('V', $__hbM, $t8)[1]), 36);
$t9 = $l1 + 16; if ($t9 + 4 > $__hbN) __oob($t9);
$l3 = unpack('V', $__hbM, $t9)[1];
do {
while (true) {
$t10 = ($l2 === 0);
if ($t10) { break 2; }
f1728($l0, $l3);
$l2 = ($l2 + 4294967260) & 0xFFFFFFFF;
$l3 = ($l3 + 36) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t11 = $l1 + 4; if ($t11 + 4 > $__hbN) __oob($t11);
$l2 = unpack('V', $__hbM, $t11)[1];
$t12 = ($l2 === 0);
if ($t12) { break 1; }
$l3 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t13 = $l0 + 8; if ($t13 + 4 > $__hbN) __oob($t13);
$l2 = ($l2 - (unpack('V', $__hbM, $t13)[1])) & 0xFFFFFFFF;
$t14 = $l0 + 12; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = ($l2 < (unpack('V', $__hbM, $t14)[1]));
if ($t15) { break 1; }
f1711($l0, $l3);
return;
} while (false);
$t16 = $l0 + 16; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = $l3; $t18 = ((unpack('V', $__hbM, $t16)[1]) + $l2) & 0xFFFFFFFF; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
}

function f1658($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
f1649($l0, unpack('V', $__hbM, $t8)[1]);
do {
$t9 = $l1 + 12; if ($t9 + 4 > $__hbN) __oob($t9);
$l2 = unpack('V', $__hbM, $t9)[1];
$t10 = ($l2 === 0);
if ($t10) { break 1; }
f1730($l0, $l2);
} while (false);
do {
$t11 = $l1 + 16; if ($t11 + 4 > $__hbN) __oob($t11);
$l2 = unpack('V', $__hbM, $t11)[1];
$t12 = ($l2 === 0);
if ($t12) { break 1; }
f1649($l0, $l2);
} while (false);
do {
$t13 = $l1 + 4; if ($t13 + 4 > $__hbN) __oob($t13);
$l2 = unpack('V', $__hbM, $t13)[1];
$t14 = ($l2 === 0);
if ($t14) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t15 = $l0 + 8; if ($t15 + 4 > $__hbN) __oob($t15);
$l2 = ($l2 - (unpack('V', $__hbM, $t15)[1])) & 0xFFFFFFFF;
$t16 = $l0 + 12; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = ($l2 < (unpack('V', $__hbM, $t16)[1]));
if ($t17) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t18 = $l0 + 16; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l1; $t20 = ((unpack('V', $__hbM, $t18)[1]) + $l2) & 0xFFFFFFFF; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
}

function f1659($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1617($l0, ($l1 + 8) & 0xFFFFFFFF);
f1648($l0, ($l1 + 16) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1660($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t1 = $l1; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) + 4294967264) & 0xFFFFFFFF;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 5; } elseif ($t2 === 5) { break 6; } elseif ($t2 === 6) { break 7; } elseif ($t2 === 7) { break 8; } elseif ($t2 === 8) { break 9; } else { break 1; }
} while (false);
f1685($l0, $l2);
return;
} while (false);
f1672($l0, $l2, $l1);
return;
} while (false);
f1670($l0, $l2);
return;
} while (false);
f1686($l0, $l2);
return;
} while (false);
f1687($l0, $l2);
return;
} while (false);
f1688($l0, $l2);
return;
} while (false);
f1689($l0, $l2);
return;
} while (false);
f1690($l0, $l2);
return;
} while (false);
f1691($l0, $l2);
}

function f1661($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
do {
do {
do {
do {
do {
$t1 = $l1; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) + 4294967232) & 0xFFFFFFFF;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 5; } elseif ($t2 === 5) { break 6; } else { break 1; }
} while (false);
f1696($l0, $l2);
return;
} while (false);
f1697($l0, $l2);
return;
} while (false);
f1698($l0, $l2);
return;
} while (false);
f1699($l0, $l2);
return;
} while (false);
f1646($l0, $l2);
return;
} while (false);
f1700($l0, $l2);
}

function f1662($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l3 = unpack('V', $__hbM, $t8)[1];
$t9 = $l1 + 28; if ($t9 + 4 > $__hbN) __oob($t9);
$l2 = unpack('V', $__hbM, $t9)[1];
$l2 = (($l3 < $l2)) ? $l3 : $l2;
$t10 = $l1 + 24; if ($t10 + 4 > $__hbN) __oob($t10);
$l4 = unpack('V', $__hbM, $t10)[1];
$t11 = $l1 + 8; if ($t11 + 4 > $__hbN) __oob($t11);
$l5 = unpack('V', $__hbM, $t11)[1];
$l6 = $l5;
do {
while (true) {
$t12 = ($l2 === 0);
if ($t12) { break 2; }
f1615($l0, $l6);
f1617($l0, $l4);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l6 = ($l6 + 32) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t13 = ($l3 === 0);
if ($t13) { break 1; }
$l2 = ((($l5 + (($l3 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF;
$t14 = ($l2 === 0);
if ($t14) { break 1; }
f1615($l0, $l2);
do {
$t15 = $l1 + 4; if ($t15 + 4 > $__hbN) __oob($t15);
$l2 = unpack('V', $__hbM, $t15)[1];
$t16 = ($l2 === 0);
if ($t16) { break 1; }
$l4 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t17 = $l0 + 8; if ($t17 + 4 > $__hbN) __oob($t17);
$l2 = ($l2 - (unpack('V', $__hbM, $t17)[1])) & 0xFFFFFFFF;
$t18 = $l0 + 12; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = ($l2 < (unpack('V', $__hbM, $t18)[1]));
if ($t19) { break 1; }
f1711($l0, $l4);
return;
} while (false);
$t20 = $l0 + 16; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = $l4; $t22 = ((unpack('V', $__hbM, $t20)[1]) + $l2) & 0xFFFFFFFF; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
} while (false);
return;
} while (false);
f2988(1100052);
throw new \RuntimeException('wasm trap: unreachable');
}

function f1663($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1615($l0, ($l1 + 8) & 0xFFFFFFFF);
f1615($l0, ($l1 + 32) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1664($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l3 = ((unpack('V', $__hbM, $t8)[1]) << (4 & 31)) & 0xFFFFFFFF;
$t9 = $l1 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$l2 = unpack('V', $__hbM, $t9)[1];
while (true) {
do {
do {
$t10 = ($l3 === 0);
if ($t10) { break 1; }
do {
do {
do {
do {
$t11 = $l2; if ($t11 + 1 > $__hbN) __oob($t11);
$l4 = ord($__hbM[$t11]);
$t12 = $l4;
if ($t12 === 0) { break 4; } elseif ($t12 === 1) { break 4; } elseif ($t12 === 2) { break 4; } elseif ($t12 === 3) { break 4; } elseif ($t12 === 4) { break 4; } elseif ($t12 === 5) { break 4; } elseif ($t12 === 6) { break 4; } elseif ($t12 === 7) { break 4; } elseif ($t12 === 8) { break 4; } elseif ($t12 === 9) { break 4; } elseif ($t12 === 10) { break 4; } elseif ($t12 === 11) { break 4; } elseif ($t12 === 12) { break 4; } elseif ($t12 === 13) { break 4; } elseif ($t12 === 14) { break 4; } elseif ($t12 === 15) { break 4; } elseif ($t12 === 16) { break 4; } elseif ($t12 === 17) { break 4; } elseif ($t12 === 18) { break 4; } elseif ($t12 === 19) { break 4; } elseif ($t12 === 20) { break 4; } elseif ($t12 === 21) { break 4; } elseif ($t12 === 22) { break 4; } elseif ($t12 === 23) { break 4; } elseif ($t12 === 24) { break 4; } elseif ($t12 === 25) { break 4; } elseif ($t12 === 26) { break 4; } elseif ($t12 === 27) { break 4; } elseif ($t12 === 28) { break 4; } elseif ($t12 === 29) { break 4; } elseif ($t12 === 30) { break 4; } elseif ($t12 === 31) { break 4; } elseif ($t12 === 32) { break 4; } elseif ($t12 === 33) { break 4; } elseif ($t12 === 34) { break 4; } elseif ($t12 === 35) { break 4; } elseif ($t12 === 36) { break 4; } elseif ($t12 === 37) { break 4; } elseif ($t12 === 38) { break 4; } elseif ($t12 === 39) { break 4; } elseif ($t12 === 40) { break 1; } elseif ($t12 === 41) { break 1; } elseif ($t12 === 42) { break 1; } elseif ($t12 === 43) { break 1; } elseif ($t12 === 44) { break 1; } elseif ($t12 === 45) { break 1; } elseif ($t12 === 46) { break 1; } elseif ($t12 === 47) { break 1; } elseif ($t12 === 48) { break 4; } elseif ($t12 === 49) { break 4; } elseif ($t12 === 50) { break 4; } elseif ($t12 === 51) { break 1; } elseif ($t12 === 52) { break 1; } elseif ($t12 === 53) { break 1; } elseif ($t12 === 54) { break 1; } elseif ($t12 === 55) { break 1; } elseif ($t12 === 56) { break 1; } elseif ($t12 === 57) { break 1; } elseif ($t12 === 58) { break 1; } elseif ($t12 === 59) { break 1; } elseif ($t12 === 60) { break 1; } elseif ($t12 === 61) { break 1; } elseif ($t12 === 62) { break 1; } elseif ($t12 === 63) { break 1; } elseif ($t12 === 64) { break 2; } elseif ($t12 === 65) { break 3; } else { break 4; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = (($l2 + 4) & 0xFFFFFFFF); if ($t13 + 4 > $__hbN) __oob($t13);
f1646($l0, unpack('V', $__hbM, $t13)[1]);
break 4;
} while (false);
f1615($l0, ($l2 + 4) & 0xFFFFFFFF);
break 3;
} while (false);
do {
do {
$t14 = $l4;
if ($t14 === 0) { break 2; } elseif ($t14 === 1) { break 2; } elseif ($t14 === 2) { break 2; } elseif ($t14 === 3) { break 2; } elseif ($t14 === 4) { break 2; } elseif ($t14 === 5) { break 2; } elseif ($t14 === 6) { break 2; } elseif ($t14 === 7) { break 2; } elseif ($t14 === 8) { break 2; } elseif ($t14 === 9) { break 2; } elseif ($t14 === 10) { break 2; } elseif ($t14 === 11) { break 2; } elseif ($t14 === 12) { break 2; } elseif ($t14 === 13) { break 2; } elseif ($t14 === 14) { break 2; } elseif ($t14 === 15) { break 2; } elseif ($t14 === 16) { break 2; } elseif ($t14 === 17) { break 2; } elseif ($t14 === 18) { break 2; } elseif ($t14 === 19) { break 2; } elseif ($t14 === 20) { break 2; } elseif ($t14 === 21) { break 2; } elseif ($t14 === 22) { break 2; } elseif ($t14 === 23) { break 2; } elseif ($t14 === 24) { break 2; } elseif ($t14 === 25) { break 2; } elseif ($t14 === 26) { break 2; } elseif ($t14 === 27) { break 2; } elseif ($t14 === 28) { break 2; } elseif ($t14 === 29) { break 2; } elseif ($t14 === 30) { break 2; } elseif ($t14 === 31) { break 2; } elseif ($t14 === 32) { break 2; } elseif ($t14 === 33) { break 2; } elseif ($t14 === 34) { break 2; } elseif ($t14 === 35) { break 2; } elseif ($t14 === 36) { break 2; } elseif ($t14 === 37) { break 2; } elseif ($t14 === 38) { break 2; } elseif ($t14 === 39) { break 2; } elseif ($t14 === 40) { break 1; } elseif ($t14 === 41) { break 1; } elseif ($t14 === 42) { break 1; } elseif ($t14 === 43) { break 1; } elseif ($t14 === 44) { break 1; } elseif ($t14 === 45) { break 1; } elseif ($t14 === 46) { break 1; } elseif ($t14 === 47) { break 1; } elseif ($t14 === 48) { break 2; } elseif ($t14 === 49) { break 2; } elseif ($t14 === 50) { break 2; } else { break 1; }
} while (false);
f2988(1100116);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1617($l0, $l2);
break 2;
} while (false);
do {
$t15 = $l1 + 4; if ($t15 + 4 > $__hbN) __oob($t15);
$l2 = unpack('V', $__hbM, $t15)[1];
$t16 = ($l2 === 0);
if ($t16) { break 1; }
$l3 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t17 = $l0 + 8; if ($t17 + 4 > $__hbN) __oob($t17);
$l2 = ($l2 - (unpack('V', $__hbM, $t17)[1])) & 0xFFFFFFFF;
$t18 = $l0 + 12; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = ($l2 < (unpack('V', $__hbM, $t18)[1]));
if ($t19) { break 1; }
f1711($l0, $l3);
return;
} while (false);
$t20 = $l0 + 16; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = $l3; $t22 = ((unpack('V', $__hbM, $t20)[1]) + $l2) & 0xFFFFFFFF; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
} while (false);
return;
} while (false);
$l2 = ($l2 + 16) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967280) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f1665($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = f2552($l1);
do {
$t9 = $l1 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$l2 = unpack('V', $__hbM, $t9)[1];
$t10 = ($l2 === 0);
if ($t10) { break 1; }
f1616($l0, $l2);
} while (false);
$t11 = $l1 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
f1640($l0, unpack('V', $__hbM, $t11)[1]);
do {
$t12 = $l1 + 16; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = unpack('V', $__hbM, $t12)[1];
$t13 = ($l2 === 0);
if ($t13) { break 1; }
f1637($l0, $l2);
} while (false);
$t14 = $l1 + 20; if ($t14 + 4 > $__hbN) __oob($t14);
f1641($l0, unpack('V', $__hbM, $t14)[1]);
do {
$t15 = $l1 + 4; if ($t15 + 4 > $__hbN) __oob($t15);
$l2 = unpack('V', $__hbM, $t15)[1];
$t16 = ($l2 === 0);
if ($t16) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t17 = $l0 + 8; if ($t17 + 4 > $__hbN) __oob($t17);
$l2 = ($l2 - (unpack('V', $__hbM, $t17)[1])) & 0xFFFFFFFF;
$t18 = $l0 + 12; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = ($l2 < (unpack('V', $__hbM, $t18)[1]));
if ($t19) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t20 = $l0 + 16; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = $l1; $t22 = ((unpack('V', $__hbM, $t20)[1]) + $l2) & 0xFFFFFFFF; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
} while (false);
}

function f1666($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1755($l0, ($l1 + 8) & 0xFFFFFFFF);
f1617($l0, ($l1 + 16) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1667($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1617($l0, ($l1 + 8) & 0xFFFFFFFF);
f1617($l0, ($l1 + 16) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1668($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1617($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
f1618($l0, $l2);
} while (false);
f1741($l0, ($l1 + 20) & 0xFFFFFFFF);
do {
$t10 = $l1 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l2 === 0);
if ($t11) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t12 = $l0 + 8; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = ($l2 - (unpack('V', $__hbM, $t12)[1])) & 0xFFFFFFFF;
$t13 = $l0 + 12; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = ($l2 < (unpack('V', $__hbM, $t13)[1]));
if ($t14) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t15 = $l0 + 16; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l1; $t17 = ((unpack('V', $__hbM, $t15)[1]) + $l2) & 0xFFFFFFFF; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
} while (false);
}

function f1669($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
do {
$t8 = $l1 + 8; if ($t8 + 1 > $__hbN) __oob($t8);
$l2 = ord($__hbM[$t8]);
$t9 = ((($l2 + 4294967248) & 0xFFFFFFFF) < 3);
if ($t9) { break 1; }
do {
do {
$t10 = $l2;
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 2; } else { break 1; }
} while (false);
$t11 = $l1 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
f1668($l0, unpack('V', $__hbM, $t11)[1]);
break 3;
} while (false);
$t12 = $l1 + 12; if ($t12 + 4 > $__hbN) __oob($t12);
f1646($l0, unpack('V', $__hbM, $t12)[1]);
break 2;
} while (false);
f1683($l0, ($l1 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t13 = $l1 + 4; if ($t13 + 4 > $__hbN) __oob($t13);
$l2 = unpack('V', $__hbM, $t13)[1];
$t14 = ($l2 === 0);
if ($t14) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t15 = $l0 + 8; if ($t15 + 4 > $__hbN) __oob($t15);
$l2 = ($l2 - (unpack('V', $__hbM, $t15)[1])) & 0xFFFFFFFF;
$t16 = $l0 + 12; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = ($l2 < (unpack('V', $__hbM, $t16)[1]));
if ($t17) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t18 = $l0 + 16; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l1; $t20 = ((unpack('V', $__hbM, $t18)[1]) + $l2) & 0xFFFFFFFF; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
}

function f1670($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1613($l0, $l1);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1671($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1617($l0, ($l1 + 8) & 0xFFFFFFFF);
f1617($l0, ($l1 + 16) & 0xFFFFFFFF);
f1617($l0, ($l1 + 24) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1672($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = ($l3 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l3 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l3) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1638($l0, $l1, $l0);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l3 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l3 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l3 = ($l3 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l3 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l3) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1673($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1617($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 16; if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = ((ord($__hbM[$t8])) === 255);
if ($t9) { break 1; }
f1617($l0, ($l1 + 16) & 0xFFFFFFFF);
} while (false);
do {
$t10 = $l1 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l2 === 0);
if ($t11) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t12 = $l0 + 8; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = ($l2 - (unpack('V', $__hbM, $t12)[1])) & 0xFFFFFFFF;
$t13 = $l0 + 12; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = ($l2 < (unpack('V', $__hbM, $t13)[1]));
if ($t14) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t15 = $l0 + 16; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l1; $t17 = ((unpack('V', $__hbM, $t15)[1]) + $l2) & 0xFFFFFFFF; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
} while (false);
}

function f1674($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l3 = ((unpack('V', $__hbM, $t8)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t9 = $l1 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$l2 = unpack('V', $__hbM, $t9)[1];
while (true) {
do {
do {
$t10 = ($l3 === 0);
if ($t10) { break 1; }
$t11 = $l2 + 4; if ($t11 + 4 > $__hbN) __oob($t11);
$l4 = unpack('V', $__hbM, $t11)[1];
do {
$t12 = $l2; if ($t12 + 1 > $__hbN) __oob($t12);
$t13 = ((ord($__hbM[$t12])) !== 1);
if ($t13) { break 1; }
f1646($l0, $l4);
break 3;
} while (false);
f1744($l0, $l4);
break 2;
} while (false);
do {
$t14 = $l1 + 4; if ($t14 + 4 > $__hbN) __oob($t14);
$l2 = unpack('V', $__hbM, $t14)[1];
$t15 = ($l2 === 0);
if ($t15) { break 1; }
$l3 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t16 = $l0 + 8; if ($t16 + 4 > $__hbN) __oob($t16);
$l2 = ($l2 - (unpack('V', $__hbM, $t16)[1])) & 0xFFFFFFFF;
$t17 = $l0 + 12; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = ($l2 < (unpack('V', $__hbM, $t17)[1]));
if ($t18) { break 1; }
f1711($l0, $l3);
return;
} while (false);
$t19 = $l0 + 16; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = $l3; $t21 = ((unpack('V', $__hbM, $t19)[1]) + $l2) & 0xFFFFFFFF; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
} while (false);
return;
} while (false);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f1675($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = ((unpack('V', $__hbM, $t8)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t9 = $l1 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$l3 = unpack('V', $__hbM, $t9)[1];
do {
while (true) {
$t10 = ($l2 === 0);
if ($t10) { break 2; }
f1617($l0, $l3);
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t11 = $l1 + 4; if ($t11 + 4 > $__hbN) __oob($t11);
$l2 = unpack('V', $__hbM, $t11)[1];
$t12 = ($l2 === 0);
if ($t12) { break 1; }
$l3 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t13 = $l0 + 8; if ($t13 + 4 > $__hbN) __oob($t13);
$l2 = ($l2 - (unpack('V', $__hbM, $t13)[1])) & 0xFFFFFFFF;
$t14 = $l0 + 12; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = ($l2 < (unpack('V', $__hbM, $t14)[1]));
if ($t15) { break 1; }
f1711($l0, $l3);
return;
} while (false);
$t16 = $l0 + 16; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = $l3; $t18 = ((unpack('V', $__hbM, $t16)[1]) + $l2) & 0xFFFFFFFF; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
}

function f1676($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1617($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
f1618($l0, $l2);
} while (false);
f1662($l0, ($l1 + 20) & 0xFFFFFFFF);
do {
$t10 = $l1 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l2 === 0);
if ($t11) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t12 = $l0 + 8; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = ($l2 - (unpack('V', $__hbM, $t12)[1])) & 0xFFFFFFFF;
$t13 = $l0 + 12; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = ($l2 < (unpack('V', $__hbM, $t13)[1]));
if ($t14) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t15 = $l0 + 16; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l1; $t17 = ((unpack('V', $__hbM, $t15)[1]) + $l2) & 0xFFFFFFFF; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
} while (false);
}

